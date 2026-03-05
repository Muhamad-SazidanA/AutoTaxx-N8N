<?php

namespace App\Http\Controllers;

use App\Services\N8NService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VendorController extends Controller
{
    protected $n8nService;

    public function __construct(N8NService $n8nService)
    {
        $this->n8nService = $n8nService;
    }

    /**
     * Display vendor management page
     */
    public function index()
    {
        // Fetch vendor list from N8N
        $result = $this->n8nService->getVendors();

        $vendors = [];
        $activeCount = 0;
        $inactiveCount = 0;

        if ($result['success'] && isset($result['data']['vendorList'])) {
            $vendors = $result['data']['vendorList'];

            // Generate vendor_key for each vendor (same logic as N8N)
            foreach ($vendors as &$vendor) {
                $vendor['vendor_key'] = $this->generateVendorKey($vendor['vendor_name'] ?? '');
            }
            unset($vendor);

            // Count active/inactive
            foreach ($vendors as $vendor) {
                $raw = $vendor['is_active'] ?? false;
                $isActive = $raw === true || $raw === 1 ||
                    strtolower(trim((string) $raw)) === 'true' ||
                    (string) $raw === '1' ||
                    strtolower(trim((string) $raw)) === 'active';
                if ($isActive) {
                    $activeCount++;
                } else {
                    $inactiveCount++;
                }
            }
        }

        $error = null;
        if (!$result['success']) {
            $error = $result['message'] ?? 'Gagal mengambil data vendor';
        }

        return view('admin.vendors', compact('vendors', 'activeCount', 'inactiveCount', 'error'));
    }

    /**
     * Store a new vendor
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_name' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'tku' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'kd_negara' => 'nullable|string|max:10',
            'is_active' => 'nullable|string',
        ]);

        $data = [
            'vendor_name' => $request->input('vendor_name'),
            'npwp' => $request->input('npwp', ''),
            'alamat' => $request->input('alamat', ''),
            'tku' => $request->input('tku', ''),
            'email' => $request->input('email', ''),
            'kd_negara' => $request->input('kd_negara', 'IDN'),
            'is_active' => $request->input('is_active', 'true'),
        ];

        $result = $this->n8nService->addVendor($data);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['data']['message'] ?? 'Vendor berhasil ditambahkan',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'Gagal menambahkan vendor',
            'errors' => $result['errors'] ?? [],
        ], $result['code'] ?? 500);
    }

    /**
     * Update an existing vendor
     */
    public function update(Request $request)
    {
        $request->validate([
            'vendor_name' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'tku' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'kd_negara' => 'nullable|string|max:10',
            'is_active' => 'nullable|string',
        ]);

        $data = [
            'vendor_name' => $request->input('vendor_name'),
            'npwp' => $request->input('npwp', ''),
            'alamat' => $request->input('alamat', ''),
            'tku' => $request->input('tku', ''),
            'email' => $request->input('email', ''),
            'kd_negara' => $request->input('kd_negara', 'IDN'),
            'is_active' => $request->input('is_active', 'true'),
        ];

        $result = $this->n8nService->editVendor($data);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['data']['message'] ?? 'Vendor berhasil diperbarui',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'Gagal memperbarui vendor',
            'errors' => $result['errors'] ?? [],
        ], $result['code'] ?? 500);
    }

    /**
     * Delete a vendor
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'vendor_name' => 'required|string|max:255',
        ]);

        $data = [
            'vendor_name' => $request->input('vendor_name'),
        ];

        $result = $this->n8nService->deleteVendor($data);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['data']['message'] ?? 'Vendor berhasil dihapus',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'Gagal menghapus vendor',
            'errors' => $result['errors'] ?? [],
        ], $result['code'] ?? 500);
    }

    /**
     * Toggle vendor active status (uses PUT/edit endpoint)
     */
    public function changeStatus(Request $request)
    {
        $request->validate([
            'vendor_name' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'tku' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'kd_negara' => 'nullable|string|max:10',
            'is_active' => 'required|string',
        ]);

        $data = [
            'vendor_name' => $request->input('vendor_name'),
            'npwp' => $request->input('npwp', ''),
            'alamat' => $request->input('alamat', ''),
            'tku' => $request->input('tku', ''),
            'email' => $request->input('email', ''),
            'kd_negara' => $request->input('kd_negara', 'IDN'),
            'is_active' => $request->input('is_active'),
        ];

        $result = $this->n8nService->editVendor($data);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Status vendor berhasil diubah',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'Gagal mengubah status vendor',
            'errors' => $result['errors'] ?? [],
        ], $result['code'] ?? 500);
    }

    /**
     * Generate vendor_key from vendor_name (mirrors N8N logic)
     */
    private function generateVendorKey(string $vendorName): string
    {
        $key = strtolower(trim($vendorName));
        $key = preg_replace('/[^a-z0-9\s]/', '', $key);
        $key = preg_replace('/\s+/', '_', $key);
        $key = trim($key, '_');
        return $key;
    }
}
