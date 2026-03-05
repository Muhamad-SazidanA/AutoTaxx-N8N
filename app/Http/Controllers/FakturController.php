<?php

namespace App\Http\Controllers;

use App\Models\Faktur;
use App\Services\N8NService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FakturController extends Controller
{
    protected $n8nService;

    public function __construct(N8NService $n8nService)
    {
        $this->n8nService = $n8nService;
    }

    public function uploadForm()
    {
        return view('faktur_in.upload');
    }

    public function index(Request $request)
    {
        $query = Faktur::with(['user', 'uploader', 'actionBy']);

        if ($request->has('status') && $request->status != '') {
            if ($request->status === 'PENDING') {
                $query->whereIn('status_faktur', ['PENDING', 'INVALID']);
            } else {
                $query->where('status_faktur', $request->status);
            }
        }

        if ($request->has('validation') && $request->validation != '') {
            if ($request->validation == 'VALID') {
                $query->where('score', '>=', 7);
            } elseif ($request->validation == 'INVALID') {
                $query->where('score', '<', 7);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_faktur', 'like', "%{$search}%")
                    ->orWhere('npwp_penjual', 'like', "%{$search}%")
                    ->orWhere('npwp_pembeli', 'like', "%{$search}%")
                    ->orWhere('nama_penjual', 'like', "%{$search}%")
                    ->orWhere('nama_pembeli', 'like', "%{$search}%");
            });
        }

        if ($request->has('uploaded_by') && $request->uploaded_by != '') {
            $query->where('uploaded_by', $request->uploaded_by);
        }

        if ($request->has('action_by') && $request->action_by != '') {
            $query->where('action_by_user_id', $request->action_by);
        }

        $perPage = $request->get('per_page', '5');
        if ($perPage === 'all') {
            $fakturs = $query->orderBy('created_at', 'desc')->get();
            $fakturs = new \Illuminate\Pagination\LengthAwarePaginator(
                $fakturs,
                $fakturs->count(),
                $fakturs->count(),
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $fakturs = $query->orderBy('created_at', 'desc')->paginate((int)$perPage);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $fakturs
            ]);
        }

        // Count by status for tabs
        $creditedCount = Faktur::where('status_faktur', 'CREDITED')->count();
        $pendingCount = Faktur::whereIn('status_faktur', ['PENDING', 'INVALID'])->count();
        $uncreditedCount = Faktur::where('status_faktur', 'UNCREDITED')->count();
        $validCount = Faktur::where('score', '>=', 7)->count();
        $invalidCount = Faktur::where('score', '<', 7)->count();

        return view('faktur_in.index', compact('fakturs', 'creditedCount', 'pendingCount', 'uncreditedCount', 'validCount', 'invalidCount'));
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $result = $this->n8nService->uploadToNanonets($file);

            if (!$result['success']) {
                // Forward normalized error from N8NService (code/message/errors)
                $status = isset($result['code']) && is_numeric($result['code']) ? (int) $result['code'] : 400;
                $message = $result['message'] ?? 'Upload Gagal';
                $errors = isset($result['errors']) && is_array($result['errors']) ? $result['errors'] : [];

                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'errors' => $errors,
                ], $status);
            }

            $responseData = $result['data'];

            // Simpan file asli ke storage publik dan sertakan infonya ke response
            try {
                // Simpan ke disk "public" agar bisa diakses via URL /storage
                $storedPath = $file->store('fakturs', 'public');

                $responseData['uploadedFile'] = [
                    // Disimpan sebagai path relatif dari disk public, contoh: "fakturs/xxx.png"
                    'path' => $storedPath,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ];
            } catch (\Throwable $e) {
                Log::warning('Failed to store uploaded faktur file', [
                    'error' => $e->getMessage(),
                ]);
            }

            if (isset($responseData['code']) && $responseData['code'] >= 400) {
                return response()->json([
                    'success' => false,
                    'message' => $responseData['message'] ?? 'Proses OCR gagal',
                    'errors' => $responseData['errors'] ?? []
                ], $responseData['code']);
            }

            $isValid = isset($responseData['status']) && $responseData['status'] == 200;

            return response()->json([
                'success' => true,
                'message' => $isValid ? 'Faktur validated successfully' : 'Faktur validation failed',
                'data' => $responseData,
                'is_valid' => $isValid
            ]);
        } catch (\Exception $e) {
            Log::error('Upload Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during upload',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_faktur' => 'required|string',
            'tanggal_faktur' => 'required|date',
            'npwp_penjual' => 'required|string',
            'npwp_pembeli' => 'required|string',
            'nama_penjual' => 'nullable|string',
            'nama_pembeli' => 'nullable|string',
            'harga_jual' => 'required|numeric',
            'dpp' => 'required|numeric',
            'ppn' => 'required|numeric',
            'score' => 'nullable|string',
            'status_faktur' => 'required|in:PENDING,CREDITED,UNCREDITED,INVALID',
            'mismatched_fields' => 'nullable|array',
            'ocr_result' => 'nullable|array',
            'pjap_result' => 'nullable|array',
            'status_faktur_coretax' => 'nullable|string',
            'approval_sign' => 'nullable|string',
            'seller_name' => 'nullable|string',
            'file_path' => 'nullable|string',
            'file_name' => 'nullable|string',
            'file_mime' => 'nullable|string',
            'file_size' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $statusFaktur = $request->status_faktur_coretax
                ? strtoupper($request->status_faktur_coretax)
                : 'PENDING';

            $allowedStatuses = ['PENDING', 'CREDITED', 'UNCREDITED', 'INVALID'];
            if (!in_array($statusFaktur, $allowedStatuses)) {
                $statusFaktur = 'PENDING';
            }

            $existingFaktur = Faktur::where('nomor_faktur', $request->nomor_faktur)
                ->first();

            if ($existingFaktur) {
                DB::rollback();

                return response()->json([
                    'success' => false,
                    'message' => 'Nomor Faktur sudah ada di sistem (diupload oleh ' . ($existingFaktur->uploader->name ?? 'user lain') . ').',
                    'duplicate' => true,
                    'existing_faktur' => [
                        'nomor_faktur' => $existingFaktur->nomor_faktur,
                        'tanggal_faktur' => $existingFaktur->tanggal_faktur,
                        'status_faktur' => $existingFaktur->status_faktur,
                        'uploaded_by' => $existingFaktur->uploader->name ?? 'Unknown',
                        'created_at' => $existingFaktur->created_at->format('d M Y H:i')
                    ]
                ], 409);
            }

            $userId = Auth::check() ? Auth::id() : null;
            $userName = Auth::user() ? Auth::user()->name : 'guest';
            $faktur = Faktur::create([
                'user_id' => $userId,
                'nomor_faktur' => $request->nomor_faktur,
                'tanggal_faktur' => $request->tanggal_faktur,
                'npwp_penjual' => $request->npwp_penjual,
                'npwp_pembeli' => $request->npwp_pembeli,
                'nama_penjual' => $request->nama_penjual,
                'nama_pembeli' => $request->nama_pembeli,
                'harga_jual' => $request->harga_jual,
                'dpp' => $request->dpp,
                'ppn' => $request->ppn,
                'ppnbm' => $request->ppnbm ?? 0,
                'status_faktur' => $statusFaktur,
                'score' => $request->score,
                'ocr_source' => 'nanonets',
                'mismatched_fields' => $request->mismatched_fields,
                'ocr_result' => $request->ocr_result,
                'pjap_result' => $request->pjap_result,
                'status_faktur_coretax' => $request->status_faktur_coretax,
                'approval_sign' => $request->approval_sign,
                'file_path' => $request->file_path,
                'file_name' => $request->file_name,
                'file_mime' => $request->file_mime,
                'file_size' => $request->file_size,
                'uploaded_by' => $userId,
            ]);
            \App\Services\ActivityLogger::log('create_faktur', 'Membuat faktur', [
                'faktur_id' => $faktur->id,
                'nomor_faktur' => $faktur->nomor_faktur,
                'status_faktur' => $faktur->status_faktur,
                'created_by' => $userName
            ]);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Faktur berhasil disimpan',
                'data' => $faktur,
                'updated' => false
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Store Faktur Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan faktur',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 500);
        }
    }

    public function previewFile($id)
    {
        $faktur = Faktur::findOrFail($id);

        if (!$faktur->file_path) {
            abort(404);
        }

        if (!Storage::disk('public')->exists($faktur->file_path)) {
            abort(404);
        }

        $mimeType = $faktur->file_mime ?: 'application/octet-stream';
        $fileName = $faktur->file_name ?: basename($faktur->file_path);

        $stream = Storage::disk('public')->readStream($faktur->file_path);

        if ($stream === false) {
            abort(404);
        }

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function changeStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:CREDITED,UNCREDITED,PENDING,INVALID'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 422);
        }

        try {
            $faktur = Faktur::findOrFail($id);

            $tanggalFaktur = \Carbon\Carbon::parse($faktur->tanggal_faktur);
            $masaPajak = $tanggalFaktur->format('m');
            $tahunPajak = $tanggalFaktur->format('Y');

            $statusAsli = $request->status;
            if ($request->status === 'PENDING') {
                if (!empty($faktur->status_faktur) && strtoupper($faktur->status_faktur) === 'INVALID') {
                    $statusAsli = 'INVALID';
                } elseif (!empty($faktur->status_faktur_coretax) && strtoupper($faktur->status_faktur_coretax) === 'INVALID') {
                    $statusAsli = 'INVALID';
                } else {
                    $statusAsli = 'INVALID';
                }
            }

            $webhookData = [
                'status' => $statusAsli,
                'nomorFaktur' => $faktur->nomor_faktur,
                'masaPajak' => $masaPajak,
                'tahunPajak' => $tahunPajak,
                'npwpPembeli' => $faktur->npwp_pembeli,
            ];

            Log::info('Sending webhook data to N8N', [
                'faktur_id' => $faktur->id,
                'request_status' => $request->status,
                'faktur_status_faktur' => $faktur->status_faktur,
                'faktur_status_faktur_coretax' => $faktur->status_faktur_coretax,
                'status_asli_yang_dikirim' => $statusAsli,
                'webhook_data' => $webhookData
            ]);

            $result = $this->n8nService->changeStatus($webhookData);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to change status',
                    'errors' => $result['errors'] ?? [[
                        'reason' => 'Kesalahan Jaringan',
                        'message' => 'Cobalah beberapa saat lagi'
                    ]]
                ], $result['code'] ?? 400);
            }

            DB::beginTransaction();

            $faktur->status_faktur = $statusAsli;

            $userId = Auth::check() ? Auth::id() : null;
            $userName = Auth::user() ? Auth::user()->name : 'guest';
            $faktur->action_by_user_id = $userId;
            $faktur->save();

            \App\Services\ActivityLogger::log(
                'approval',
                'Approval status faktur',
                [
                    'faktur_id' => $faktur->id,
                    'nomor_faktur' => $faktur->nomor_faktur,
                    'status' => $statusAsli,
                    'approved_by' => $userName
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'data' => $faktur
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Change Status Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi'
                ]]
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $faktur = Faktur::with(['uploader', 'actionBy'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $faktur
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $faktur = Faktur::findOrFail($id);
            $userName = Auth::user() ? Auth::user()->name : 'guest';
            $faktur->delete();

            \App\Services\ActivityLogger::log(
                'delete_faktur',
                'Menghapus faktur',
                [
                    'faktur_id' => $faktur->id,
                    'nomor_faktur' => $faktur->nomor_faktur,
                    'deleted_by' => $userName
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Faktur berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Faktur tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Delete Faktur Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus faktur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function recompare(Request $request, $id)
    {
        $faktur = Faktur::findOrFail($id);

        // Validasi lebih fleksibel: field OCR boleh kosong, tetapi jika diisi harus sesuai format.
        // Ini supaya user bisa mengubah hanya beberapa field saja.
        $validator = Validator::make($request->all(), [
            'mode' => 'required|in:manual,pjap',
            'ocr_result.NomorFaktur' => 'nullable|string',
            'ocr_result.TanggalFaktur' => [
                'nullable',
                'regex:/^\d{2}\/\d{2}\/\d{4}$/',
            ],
            'ocr_result.NpwpPenjual' => [
                'nullable',
                'regex:/^\d+$/',
                'between:10,20',
            ],
            'ocr_result.NpwpPembeli' => [
                'nullable',
                'regex:/^\d+$/',
                'between:10,20',
            ],
            'ocr_result.HargaJual' => 'nullable|numeric',
            'ocr_result.DPP' => 'nullable|numeric',
            'ocr_result.PPN' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi input gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $pjapResult = $faktur->pjap_result;

        if (!is_array($pjapResult) || empty($pjapResult)) {
            return response()->json([
                'success' => false,
                'message' => 'Data PJAP tidak tersedia untuk faktur ini',
            ], 400);
        }

        $mode = $request->input('mode');

        // Jika mode manual dan semua field OCR kosong, kembalikan error ramah pengguna
        if ($mode === 'manual') {
            $inputOcr = $request->input('ocr_result', []);
            $allEmpty = true;
            foreach (['NomorFaktur', 'TanggalFaktur', 'NpwpPenjual', 'NpwpPembeli', 'HargaJual', 'DPP', 'PPN'] as $key) {
                if (isset($inputOcr[$key]) && trim((string)$inputOcr[$key]) !== '') {
                    $allEmpty = false;
                    break;
                }
            }

            if ($allEmpty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Isi minimal satu field OCR untuk diperbarui',
                ], 422);
            }
        }

        if ($mode === 'pjap') {
            $ocrResult = $pjapResult;
        } else {
            $inputOcrRaw = $request->input('ocr_result', []);

            // Trim semua nilai string
            $inputOcr = [];
            foreach ($inputOcrRaw as $key => $value) {
                if (is_string($value)) {
                    $inputOcr[$key] = trim($value);
                } else {
                    $inputOcr[$key] = $value;
                }
            }

            // Nomor Faktur
            $nomorFaktur = $inputOcr['NomorFaktur'] ?? null;
            if ($nomorFaktur === null || $nomorFaktur === '') {
                $nomorFaktur = $faktur->nomor_faktur;
            }

            // Tanggal Faktur - selalu kirim ke n8n dalam format DD/MM/YYYY
            $tanggalFaktur = $inputOcr['TanggalFaktur'] ?? null;
            if ($tanggalFaktur === null || $tanggalFaktur === '') {
                try {
                    $tanggalCarbon = \Carbon\Carbon::parse($faktur->tanggal_faktur);
                    $tanggalFaktur = $tanggalCarbon->format('d/m/Y');
                } catch (\Throwable $e) {
                    // Jika parsing gagal, kirim apa adanya dari DB
                    $tanggalFaktur = (string)$faktur->tanggal_faktur;
                }
            }

            // NPWP Penjual / Pembeli
            $npwpPenjual = $inputOcr['NpwpPenjual'] ?? null;
            if ($npwpPenjual === null || $npwpPenjual === '') {
                $npwpPenjual = $faktur->npwp_penjual;
            }

            $npwpPembeli = $inputOcr['NpwpPembeli'] ?? null;
            if ($npwpPembeli === null || $npwpPembeli === '') {
                $npwpPembeli = $faktur->npwp_pembeli;
            }

            // Nilai nominal: gunakan input jika ada, selain itu pakai DB
            $hargaJual = array_key_exists('HargaJual', $inputOcr) && $inputOcr['HargaJual'] !== ''
                ? (int)$inputOcr['HargaJual']
                : (int)$faktur->harga_jual;

            $dpp = array_key_exists('DPP', $inputOcr) && $inputOcr['DPP'] !== ''
                ? (int)$inputOcr['DPP']
                : (int)$faktur->dpp;

            $ppn = array_key_exists('PPN', $inputOcr) && $inputOcr['PPN'] !== ''
                ? (int)$inputOcr['PPN']
                : (int)$faktur->ppn;

            $ocrResult = [
                'NomorFaktur' => $nomorFaktur,
                'TanggalFaktur' => $tanggalFaktur,
                'NpwpPenjual' => $npwpPenjual,
                'NpwpPembeli' => $npwpPembeli,
                'HargaJual' => $hargaJual,
                'DPP' => $dpp,
                'PPN' => $ppn,
            ];
        }

        $payload = [
            'ocr_result' => $ocrResult,
            'pjap_result' => $pjapResult,
        ];

        $result = $this->n8nService->recompareFaktur($payload);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Gagal melakukan re-compare ke N8N',
                'error' => $result['error'] ?? null,
            ], 500);
        }

        $compareResult = $result['data'] ?? [];
        $score = $compareResult['score'] ?? null;
        $mismatched = $compareResult['mismatchedFields'] ?? [];

        $normalizedMismatched = $this->normalizeMismatchedFields($mismatched);

        try {
            DB::beginTransaction();

            // Update nilai utama faktur berdasarkan OCR terbaru (atau PJAP jika mode pjap)
            $tanggalFakturForDb = $ocrResult['TanggalFaktur'] ?? null;
            if ($tanggalFakturForDb && strpos($tanggalFakturForDb, '/') !== false) {
                try {
                    $parts = explode('/', $tanggalFakturForDb);
                    $tanggalFakturForDb = sprintf('%s-%s-%s', $parts[2], $parts[1], $parts[0]);
                } catch (\Throwable $e) {
                    // Jika parsing gagal, biarkan nilai lama
                    $tanggalFakturForDb = $faktur->tanggal_faktur;
                }
            }

            $faktur->nomor_faktur = $ocrResult['NomorFaktur'];
            if ($tanggalFakturForDb) {
                $faktur->tanggal_faktur = $tanggalFakturForDb;
            }
            $faktur->npwp_penjual = $ocrResult['NpwpPenjual'];
            $faktur->npwp_pembeli = $ocrResult['NpwpPembeli'];
            $faktur->harga_jual = $ocrResult['HargaJual'];
            $faktur->dpp = $ocrResult['DPP'];
            $faktur->ppn = $ocrResult['PPN'];

            $faktur->ocr_result = $ocrResult;
            $faktur->pjap_result = $pjapResult;
            if ($score !== null) {
                $faktur->score = $score;
            }
            $faktur->mismatched_fields = $normalizedMismatched;

            $userName = Auth::user() ? Auth::user()->name : 'guest';

            \App\Services\ActivityLogger::log(
                'recompare_faktur',
                'Re-compare data faktur (edit OCR)',
                [
                    'faktur_id' => $faktur->id,
                    'nomor_faktur' => $faktur->nomor_faktur,
                    'mode' => $mode,
                    'score' => $score,
                    'mismatched_fields' => $normalizedMismatched,
                    'updated_by' => $userName,
                ]
            );

            $faktur->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Faktur berhasil diperbarui dan dibandingkan ulang',
                'data' => $faktur,
                'compare_result' => $compareResult,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Recompare Faktur Error', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui faktur setelah re-compare',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function normalizeMismatchedFields(array $fields): array
    {
        $mapping = [
            'nomorfaktur' => 'NomorFaktur',
            'nomor_faktur' => 'NomorFaktur',
            'tanggalfaktur' => 'TanggalFaktur',
            'tanggal_faktur' => 'TanggalFaktur',
            'npwppenjual' => 'NpwpPenjual',
            'npwp_penjual' => 'NpwpPenjual',
            'npwppembeli' => 'NpwpPembeli',
            'npwp_pembeli' => 'NpwpPembeli',
            'hargajual' => 'HargaJual',
            'harga_jual' => 'HargaJual',
            'dpp' => 'DPP',
            'ppn' => 'PPN',
        ];

        $normalized = [];
        foreach ($fields as $field) {
            $key = strtolower((string)$field);
            if (isset($mapping[$key])) {
                $normalized[] = $mapping[$key];
            }
        }

        // Hapus duplikat
        return array_values(array_unique($normalized));
    }
}
