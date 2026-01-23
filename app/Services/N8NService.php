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

    public function __construct()
    {
        $this->nanonetsWebhook = config('services.n8n.webhook_nanonets');
        $this->snapintWebhook = config('services.n8n.webhook_snapint');
        $this->changeStatusWebhook = config('services.n8n.webhook_change_status');
        $this->recompareWebhook = config('services.n8n.webhook_recompare');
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
                'message' => 'Failed to upload to Snapint',
                'error' => $response->body()
            ];
        } catch (\Exception $e) {
            Log::error('Snapint Upload Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => $e->getMessage()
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
                'message' => 'Failed to change status',
                'error' => $response->body()
            ];
        } catch (\Exception $e) {
            Log::error('Change Status Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => $e->getMessage()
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
                'message' => 'Failed to re-compare faktur data',
                'error' => $response->body(),
            ];
        } catch (\Exception $e) {
            Log::error('Re-Compare Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
