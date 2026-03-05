<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8NService
{
    protected $nanonetsWebhook;
    protected $snapintWebhook;
    protected $changeStatusWebhook;
    protected $recompareWebhook;
    protected $createVatOutWebhook;
    protected $updateVatOutWebhook;
    protected $uploadFakturOutWebhook;
    protected $cancelFakturOutWebhook;
    protected $deleteVatOutWebhook;
    protected $vendorWebhook;

    public function __construct()
    {
        $this->nanonetsWebhook = config('services.n8n.webhook_nanonets');
        $this->snapintWebhook = config('services.n8n.webhook_snapint');
        $this->changeStatusWebhook = config('services.n8n.webhook_change_status');
        $this->recompareWebhook = config('services.n8n.webhook_recompare');
        $this->createVatOutWebhook = config('services.n8n.webhook_create_faktur_out');
        $this->updateVatOutWebhook = config('services.n8n.webhook_update_faktur_out');
        $this->uploadFakturOutWebhook = config('services.n8n.webhook_upload_faktur_out');
        $this->cancelFakturOutWebhook = config('services.n8n.webhook_cancel_faktur_out');
        $this->deleteVatOutWebhook = config('services.n8n.webhook_delete_faktur_out');
        $this->vendorWebhook = config('services.n8n.webhook_vendor');
    }

    /**
     * Upload file to Nanonets OCR via N8N
     */
    public function uploadToNanonets($file)
    {
        try {
            $response = Http::attach(
                'file0',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($this->nanonetsWebhook);

            Log::info('Nanonets Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            // Non-successful response: try to normalize error payload
            $code = $response->status();
            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            $message = 'Failed to upload to Nanonets';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Upload Gagal',
                    'message' => $response->body(),
                ]];
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Nanonets Upload Error', ['error' => $e->getMessage()]);

            // Map common network errors to friendly UI
            $rawMsg = $e->getMessage();
            $code = 500;
            // Timeout
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            // Connection failed
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to upload to Nanonets',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Upload file to Snapint OCR via N8N
     */
    public function uploadToSnapint($file)
    {
        try {
            $response = Http::attach(
                'file0',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($this->snapintWebhook);

            Log::info('Snapint Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'code' => $response->status(),
                'message' => 'Failed to upload to Snapint',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        } catch (\Exception $e) {
            Log::error('Snapint Upload Error', ['error' => $e->getMessage()]);

            // Map common network errors to friendly UI
            $rawMsg = $e->getMessage();
            $code = 500;
            // Timeout
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            // Connection failed
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to upload to Snapint',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Ubah status faktur via N8N
     */
    public function changeStatus($data)
    {
        try {
            $response = Http::post($this->changeStatusWebhook, $data);

            Log::info('Change Status Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'code' => $response->status(),
                'message' => 'Failed to change status',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        } catch (\Exception $e) {
            Log::error('Change Status Error', ['error' => $e->getMessage()]);

            // Map common network errors to friendly UI
            $rawMsg = $e->getMessage();
            $code = 500;
            // Timeout
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            // Connection failed
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to change status',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Re-compare OCR vs PJAP data via N8N
     */
    public function recompareFaktur(array $payload)
    {
        try {
            $response = Http::post($this->recompareWebhook, $payload);

            Log::info('Re-Compare Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'code' => $response->status(),
                'message' => 'Failed to re-compare faktur data',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        } catch (\Exception $e) {
            Log::error('Re-Compare Error', ['error' => $e->getMessage()]);

            // Map common network errors to friendly UI
            $rawMsg = $e->getMessage();
            $code = 500;
            // Timeout
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            // Connection failed
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to re-compare faktur data',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Create VAT Out via N8N (file + npwp → OCR → PJAP)
     */
    public function createVatOut($file, string $npwp)
    {
        try {
            $response = Http::timeout(120)->attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($this->createVatOutWebhook, [
                'npwp' => $npwp,
            ]);

            Log::info('Create VAT Out Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if ((string)$code === '201') {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            // Error response
            $code = $response->status();
            $message = 'Gagal membuat Faktur Keluaran';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Pembuatan Gagal',
                    'message' => $message,
                ]];
            }

            return [
                'success' => false,
                'code' => (int)$code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Create VAT Out Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal membuat Faktur Keluaran',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Upload faktur keluaran ke Coretax via N8N
     */
    public function uploadFakturOut($data)
    {
        try {
            $response = Http::post($this->uploadFakturOutWebhook, $data);

            Log::info('Upload Faktur Out Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            $code = $response->status();
            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            $message = 'Failed to upload faktur keluaran';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Upload Gagal',
                    'message' => $response->body(),
                ]];
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Upload Faktur Out Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to upload faktur keluaran',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Update VAT Out via N8N (PUT JSON → vendor lookup → PJAP update)
     */
    public function updateVatOut(array $data)
    {
        try {
            $response = Http::timeout(120)->put($this->updateVatOutWebhook, $data);

            Log::info('Update VAT Out Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if (in_array((int)$code, [200, 201])) {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            // Error response
            $code = $response->status();
            $message = 'Gagal mengupdate Faktur Keluaran';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Update Gagal',
                    'message' => $message,
                ]];
            }

            return [
                'success' => false,
                'code' => (int)$code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Update VAT Out Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal mengupdate Faktur Keluaran',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Delete VAT Out via N8N (DELETE → PJAP IF_TXR_006)
     */
    public function deleteVatOut(array $data)
    {
        try {
            $response = Http::timeout(120)->delete($this->deleteVatOutWebhook, $data);

            Log::info('Delete VAT Out Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if ((int)$code === 200) {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            // Error response
            $code = $response->status();
            $message = 'Gagal menghapus Faktur Keluaran';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Delete Gagal',
                    'message' => $message,
                ]];
            }

            return [
                'success' => false,
                'code' => (int)$code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Delete VAT Out Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal menghapus Faktur Keluaran',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Cancel faktur keluaran via N8N
     */
    public function cancelFakturOut($data)
    {
        try {
            $response = Http::post($this->cancelFakturOutWebhook, $data);

            Log::info('Cancel Faktur Out Response', ['response' => $response->json()]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            $code = $response->status();
            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            $message = 'Failed to cancel faktur keluaran';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                if (!empty($json['errors']) && is_array($json['errors'])) {
                    $errors = $json['errors'];
                }
            }

            if (empty($errors)) {
                $errors = [[
                    'reason' => 'Cancel Gagal',
                    'message' => $response->body(),
                ]];
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Cancel Faktur Out Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Failed to cancel faktur keluaran',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Get vendor list from Google Sheet via N8N
     */
    public function getVendors()
    {
        try {
            $response = Http::timeout(30)->get($this->vendorWebhook);

            Log::info('Get Vendors Response', ['status' => $response->status()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                // N8N may return response wrapped in an array: [{...}]
                $data = $json;
                if (isset($json[0]) && is_array($json[0])) {
                    $data = $json[0];
                }

                return [
                    'success' => true,
                    'data' => $data,
                ];
            }

            $code = $response->status();
            $message = 'Gagal mengambil data vendor';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
            }

            return [
                'success' => false,
                'code' => (int) $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Get Vendors Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal mengambil data vendor',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Add a new vendor via N8N
     */
    public function addVendor(array $data)
    {
        try {
            $response = Http::timeout(30)->post($this->vendorWebhook, $data);

            Log::info('Add Vendor Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if (in_array((int) $code, [200, 201])) {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            $code = $response->status();
            $message = 'Gagal menambahkan vendor';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
            }

            return [
                'success' => false,
                'code' => (int) $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Add Vendor Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal menambahkan vendor',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Edit an existing vendor via N8N
     */
    public function editVendor(array $data)
    {
        try {
            $response = Http::timeout(30)->put($this->vendorWebhook, $data);

            Log::info('Edit Vendor Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if (in_array((int) $code, [200, 201])) {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            $code = $response->status();
            $message = 'Gagal mengedit vendor';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
            }

            return [
                'success' => false,
                'code' => (int) $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Edit Vendor Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal mengedit vendor',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }

    /**
     * Delete a vendor via N8N
     */
    public function deleteVendor(array $data)
    {
        try {
            $response = Http::timeout(30)->delete($this->vendorWebhook, $data);

            Log::info('Delete Vendor Response', ['status' => $response->status(), 'response' => $response->json()]);

            $json = null;
            try {
                $json = $response->json();
            } catch (\Throwable $e) {
                $json = null;
            }

            if ($response->successful() && is_array($json)) {
                $code = $json['code'] ?? $response->status();
                if ((int) $code === 200) {
                    return [
                        'success' => true,
                        'data' => $json,
                    ];
                }
            }

            $code = $response->status();
            $message = 'Gagal menghapus vendor';
            $errors = [];
            if (is_array($json)) {
                $message = $json['message'] ?? $message;
                $code = $json['code'] ?? $code;
            }

            return [
                'success' => false,
                'code' => (int) $code,
                'message' => $message,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            Log::error('Delete Vendor Error', ['error' => $e->getMessage()]);

            $rawMsg = $e->getMessage();
            $code = 500;
            if (stripos($rawMsg, 'cURL error 28') !== false || stripos($rawMsg, 'timed out') !== false) {
                $code = 504;
            }
            if (stripos($rawMsg, 'failed to connect') !== false || stripos($rawMsg, 'could not connect') !== false) {
                $code = 503;
            }

            return [
                'success' => false,
                'code' => $code,
                'message' => 'Gagal menghapus vendor',
                'errors' => [[
                    'reason' => 'Kesalahan Jaringan',
                    'message' => 'Cobalah beberapa saat lagi',
                ]],
            ];
        }
    }
}
