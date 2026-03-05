<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Format activity action code to a human-friendly label
     */
    protected function formatActionLabel(string $action): string
    {
        $map = [
            'login' => 'Login',
            'create_faktur' => 'Create Faktur',
            'recompare_faktur' => 'Recompare Faktur',
            'approval' => 'Approval',
        ];

        if (isset($map[$action])) {
            return $map[$action];
        }

        // Default: replace underscores/hyphens with spaces and title-case
        $label = str_replace(['_', '-'], ' ', strtolower($action));
        return ucwords($label);
    }
    /**
     * Show users management page
     */
    public function users(Request $request)
    {
        $perPage = $request->input('per_page', 5);

        if ($perPage === 'all') {
            $users = User::orderBy('created_at', 'desc')->paginate(PHP_INT_MAX);
        } else {
            $users = User::orderBy('created_at', 'desc')->paginate((int) $perPage);
        }

        // Count users by role
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();

        return view('admin.users', compact('users', 'adminCount', 'userCount'));
    }

    /**
     * Get user data for modal (fakturs + activity logs)
     */
    public function getUserData($id)
    {
        try {
            $user = User::findOrFail($id);

            // Get user's fakturs
            $fakturs = \App\Models\Faktur::where('user_id', $id)
                ->orderBy('created_at', 'desc')
                ->limit(100)
                ->get()
                ->map(function ($faktur) {
                    return [
                        'id' => $faktur->id,
                        'nomor_faktur' => $faktur->nomor_faktur ?? '-',
                        'jenis_faktur' => $faktur->jenis_faktur ?? '-',
                        'nama_penjual' => $faktur->nama_penjual ?? '-',
                        'npwp_penjual' => $faktur->npwp_penjual ?? '-',
                        'tanggal_faktur' => $faktur->tanggal_faktur ?
                            (is_string($faktur->tanggal_faktur) ?
                                $faktur->tanggal_faktur :
                                $faktur->tanggal_faktur->format('d/m/Y')) : '-',
                        'harga_jual' => $faktur->harga_jual ?? 0,
                        'ppn' => $faktur->ppn ?? 0,
                        'score' => $faktur->score ?? '-',
                        'status_faktur' => $faktur->status_faktur ?? 'PENDING',
                        'compare_at' => $faktur->compare_at ?? null,
                        'created_at' => $faktur->created_at,
                        'updated_at' => $faktur->updated_at,
                        'approval_status' => $faktur->approval_status ?? '-',
                    ];
                });

            // Get user's activity logs
            $activities = ActivityLog::where('user_id', $id)
                ->orderBy('time', 'desc')
                ->limit(100)
                ->get()
                ->map(function ($log) {
                    return [
                        'action' => $this->formatActionLabel($log->action ?? 'Unknown'),
                        'description' => $log->description ?? '-',
                        'created_at' => $log->time ?? now(),
                        'ip_address' => $log->ip_address ?? '-',
                        'user_agent' => $log->user_agent ?? '-',
                    ];
                });

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'fakturs' => $fakturs,
                'activities' => $activities,
            ]);
        } catch (\Exception $e) {
            \Log::error('getUserData error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Shorten user agent string for display
     */
    protected function shortenUserAgent($userAgent)
    {
        if (empty($userAgent)) return '-';

        // Extract browser name
        if (stripos($userAgent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (stripos($userAgent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (stripos($userAgent, 'Safari') !== false) {
            return 'Safari';
        } elseif (stripos($userAgent, 'Edge') !== false) {
            return 'Edge';
        }

        return substr($userAgent, 0, 30) . '...';
    }

    /**
     * Create a new user
     */
    public function createUser(Request $request)
    {
        \Log::info('createUser called', ['data' => $request->all()]);
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'user',
        ]);
        
        \Log::info('User created successfully', ['user_id' => $user->id]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Delete a user
     */
    public function deleteUser(Request $request, $id)
    {
        \Log::info('deleteUser called with ID: ' . $id . ', User: ' . Auth::id());
        try {
            $user = User::findOrFail($id);

            // Prevent deleting admin account
            if ($user->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun admin'
                ], 403);
            }

            // Prevent deleting own account
            if ($user->id === Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus akun sendiri'
                ], 403);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            \Log::error('Delete user error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show edit user form
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ]
        ]);
    }

    /**
     * Update user data
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        // Only update password if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        \App\Services\ActivityLogger::log('update_user', 'Update user data', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'User berhasil diperbarui', 'user' => $user]);
        }
        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui');
    }

    /**
     * Get user's fakturs (on-demand, not stored)
     */
    public function getUserFakturs($id)
    {
        $user = User::findOrFail($id);

        $fakturs = \App\Models\Faktur::where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => $fakturs->count(),
            'credited' => $fakturs->where('status_faktur', 'CREDITED')->count(),
            'uncredited' => $fakturs->where('status_faktur', 'UNCREDITED')->count(),
            'pending' => $fakturs->whereIn('status_faktur', ['PENDING', 'INVALID'])->count(),
        ];

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'stats' => $stats,
            'fakturs' => $fakturs->map(function ($faktur) {
                return [
                    'id' => $faktur->id,
                    'nomor_faktur' => $faktur->nomor_faktur,
                    'jenis_faktur' => $faktur->jenis_faktur ?? 'Masukan',
                    'tanggal_faktur' => $faktur->tanggal_faktur->format('d/m/Y'),
                    'nama_penjual' => $faktur->nama_penjual,
                    'harga_jual' => number_format($faktur->harga_jual, 0, ',', '.'),
                    'ppn' => number_format($faktur->ppn, 0, ',', '.'),
                    'score' => $faktur->score,
                    'status_faktur' => $faktur->status_faktur,
                    'created_at' => $faktur->created_at->format('d/m/Y H:i'),
                ];
            })
        ]);
    }

    /**
     * Get user's activity logs with optional filters
     */
    public function getUserActivityLogs(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $query = ActivityLog::where('user_id', $id);

        $periodLabel = 'Semua waktu';
        $days = $request->input('days');
        $fromInput = $request->input('from');
        $toInput = $request->input('to');

        if ($days !== null && $days !== '' && is_numeric($days)) {
            $daysInt = (int) $days;
            if ($daysInt > 0) {
                $fromDate = Carbon::now()->subDays($daysInt);
                $query->where('time', '>=', $fromDate);
                $periodLabel = 'Terakhir ' . $daysInt . ' hari';
            }
        }

        $fromDate = null;
        $toDate = null;

        if ($fromInput) {
            try {
                $fromDate = Carbon::parse($fromInput)->startOfDay();
                $query->where('time', '>=', $fromDate);
            } catch (\Exception $e) {
                // ignore invalid date
            }
        }

        if ($toInput) {
            try {
                $toDate = Carbon::parse($toInput)->endOfDay();
                $query->where('time', '<=', $toDate);
            } catch (\Exception $e) {
                // ignore invalid date
            }
        }

        if ($fromDate && $toDate) {
            $periodLabel = $fromDate->format('d/m/Y') . ' - ' . $toDate->format('d/m/Y');
        } elseif ($fromDate) {
            $periodLabel = 'Sejak ' . $fromDate->format('d/m/Y');
        } elseif ($toDate) {
            $periodLabel = 'Sampai ' . $toDate->format('d/m/Y');
        }

        // Support multi-select actions via CSV or array
        $actionParam = $request->input('action');
        if (!empty($actionParam)) {
            $actions = [];
            if (is_array($actionParam)) {
                $actions = array_values(array_filter($actionParam));
            } elseif (is_string($actionParam)) {
                // Split comma-separated values and trim
                $parts = array_map('trim', explode(',', $actionParam));
                $actions = array_values(array_filter($parts, function ($v) {
                    return $v !== '' && $v !== null;
                }));
            }

            if (!empty($actions)) {
                $query->whereIn('action', $actions);
            }
        }

        $logs = $query->orderBy('time', 'desc')->limit(200)->get();

        $perAction = $logs->groupBy('action')->map(function ($group) {
            $code = $group->first()->action;
            return [
                'action' => $code,
                'label' => $this->formatActionLabel($code),
                'count' => $group->count(),
            ];
        })->values()->sortByDesc('count')->values();

        $availableActions = ActivityLog::where('user_id', $id)
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action')
            ->values()
            ->map(function ($code) {
                return [
                    'code' => $code,
                    'label' => $this->formatActionLabel($code),
                ];
            });

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'summary' => [
                'total' => $logs->count(),
                'distinct_actions' => $perAction->count(),
                'period_label' => $periodLabel,
                'per_action' => $perAction,
            ],
            'filters' => [
                'days' => $days,
                'from' => $fromDate ? $fromDate->format('Y-m-d') : null,
                'to' => $toDate ? $toDate->format('Y-m-d') : null,
                'available_actions' => $availableActions,
            ],
            'logs' => $logs->map(function ($log) {
                $metadataSummary = null;
                if (!empty($log->metadata)) {
                    $decoded = null;
                    try {
                        $decoded = json_decode($log->metadata, true);
                    } catch (\Exception $e) {
                        $decoded = null;
                    }

                    if (is_array($decoded)) {
                        $parts = [];
                        foreach ($decoded as $key => $value) {
                            if (is_scalar($value)) {
                                $parts[] = $key . ': ' . $value;
                            }
                        }
                        $metadataSummary = implode(', ', $parts);
                    }
                }

                return [
                    'id' => $log->id,
                    'time' => $log->time ? Carbon::parse($log->time)->format('d/m/Y H:i') : null,
                    'action' => $log->action,
                    'action_label' => $this->formatActionLabel($log->action),
                    'description' => $log->description,
                    'ip_address' => $log->ip_address,
                    'user_agent' => $log->user_agent,
                    'metadata_summary' => $metadataSummary,
                ];
            }),
        ]);
    }
}
