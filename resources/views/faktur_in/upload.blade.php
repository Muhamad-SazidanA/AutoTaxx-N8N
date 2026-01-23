@extends('layouts.app')
@section('title', 'Upload Faktur Pajak - AutoTax')

@push('styles')
    <style>
        /* Enhanced Upload Page Styling */
        .page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
            text-align: center;
        }

        .page-title {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-description {
            font-weight: 500;
            color: #6b7280;
        }

        .upload-container {
            background: linear-gradient(135deg, #ffffff 0%, #fafafa 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.06), 0 2px 4px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
            max-width: 900px;
            margin: 0 auto;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 1rem;
            display: block;
            letter-spacing: -0.2px;
        }

        .ocr-provider-selection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .radio-card {
            position: relative;
            cursor: pointer;
        }

        .radio-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .radio-card-content {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .radio-card input[type="radio"]:checked~.radio-card-content {
            border-color: #6366f1;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.2), 0 0 0 3px rgba(99, 102, 241, 0.1);
            transform: translateY(-2px);
        }

        .radio-card:hover .radio-card-content {
            border-color: #6366f1;
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        .radio-card-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef2ff 0%, #dbeafe 100%);
            border-radius: 12px;
            flex-shrink: 0;
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.15);
        }

        .radio-card input[type="radio"]:checked~.radio-card-content .radio-card-icon {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }

        .radio-card-icon svg {
            width: 32px;
            height: 32px;
            color: #6366f1;
        }

        .radio-card input[type="radio"]:checked~.radio-card-content .radio-card-icon svg {
            color: #ffffff;
        }

        .radio-card-title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.375rem;
            letter-spacing: -0.3px;
        }

        .radio-card-description {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .file-drop-zone {
            border: 3px dashed #d1d5db;
            border-radius: 16px;
            padding: 3.5rem 2.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #fafafa 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .file-drop-zone::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .file-drop-zone:hover {
            border-color: #6366f1;
            transform: scale(1.01);
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.1);
        }

        .file-drop-zone:hover::before {
            opacity: 1;
        }

        .file-drop-zone.drag-over {
            border-color: #6366f1;
            border-style: solid;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            animation: dragPulse 0.6s ease-in-out infinite;
        }

        @keyframes dragPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }
        }

        .file-upload-icon {
            width: 64px;
            height: 64px;
            color: #9ca3af;
            margin: 0 auto 1.25rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .file-upload-text {
            font-size: 1.0625rem;
            color: #374151;
            margin-bottom: 0.625rem;
            font-weight: 600;
        }

        .file-upload-link {
            color: #6366f1;
            font-weight: 700;
            text-decoration: underline;
            cursor: pointer;
        }

        .file-upload-hint {
            font-size: 0.875rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .file-preview {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2px solid #86efac;
            border-radius: 14px;
            padding: 1.5rem;
            box-shadow: 0 4px 8px rgba(34, 197, 94, 0.15);
        }

        .file-preview-content {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .file-preview-icon {
            width: 48px;
            height: 48px;
            color: #16a34a;
            flex-shrink: 0;
        }

        .file-preview-name {
            font-size: 1rem;
            font-weight: 700;
            color: #166534;
            margin-bottom: 0.25rem;
        }

        .file-preview-size {
            font-size: 0.875rem;
            color: #15803d;
            font-weight: 600;
        }

        .file-preview-remove {
            width: 36px;
            height: 36px;
            border: none;
            background: rgba(220, 38, 38, 0.1);
            color: #dc2626;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
        }

        .file-preview-remove:hover {
            background: #dc2626;
            color: #ffffff;
            transform: scale(1.1);
        }

        .file-preview-remove svg {
            width: 20px;
            height: 20px;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .form-actions .btn {
            min-width: 240px;
            padding: 0.875rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.25);
        }

        .form-actions .btn:disabled {
            background: linear-gradient(135deg, #d1d5db 0%, #9ca3af 100%);
            box-shadow: none;
        }

        /* Loading Overlay - Enhanced */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(17, 24, 39, 0.75);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .loading-content {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            padding: 3rem 4rem;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 2px solid #e5e7eb;
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loader {
            width: 80px;
            height: 80px;
            border: 6px solid #e5e7eb;
            border-top-color: #6366f1;
            border-right-color: #8b5cf6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .loading-subtext {
            font-size: 0.9375rem;
            color: #6b7280;
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <d class="page-header">

            <div style="text-align: left;">
                <h1 class="page-title" style="margin-bottom: 0.25rem;">Upload Faktur Pajak</h1>
                <p class="page-description" style="margin-bottom: 0;">Upload file faktur pajak Anda untuk proses OCR dan
                    validasi</p>
            </div>
            <a href="{{ route('faktur_in.index') }}" class="btn btn-primary">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" width="24"
                    height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Data Faktur Pajak</span>
            </a>
    </div>
    <div class="upload-container">
        <form id="uploadForm" class="upload-form">
            @csrf

            <!-- OCR Provider Selection (hidden, always nanonets) -->
            <input type="hidden" name="ocr_source" value="nanonets">

            <!-- File Upload -->
            <div class="form-section">
                <label class="form-label">Upload File</label>
                <div class="file-upload-wrapper">
                    <input type="file" id="fileInput" name="file" accept=".jpg,.jpeg,.png,.pdf" hidden>
                    <div id="fileDropZone" class="file-drop-zone">
                        <svg class="file-upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="file-upload-text">Tarik dan lepas file di sini atau <span class="file-upload-link">pilih
                                file</span>
                        </p>
                        <p class="file-upload-hint">Mendukung: JPG, JPEG, PNG, PDF (Maks 10MB)</p>
                    </div>
                    <div id="filePreview" class="file-preview hidden">
                        <div class="file-preview-content">
                            <svg class="file-preview-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <div class="file-preview-info">
                                <p class="file-preview-name"></p>
                                <p class="file-preview-size"></p>
                            </div>
                            <button type="button" id="removeFile" class="file-preview-remove">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-actions">
                <button type="submit" id="submitBtn" class="btn btn-primary" disabled>
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <span>Upload & Validasi</span>
                </button>
            </div>
        </form>

        <!-- Loading Overlay -->
        <div id="loadingOverlay" class="loading-overlay hidden">
            <div class="loading-content">
                <div class="loader"></div>
                <p class="loading-text">Memproses faktur pajak Anda...</p>
                <p class="loading-subtext">Mohon tunggu beberapa saat</p>
            </div>
        </div>

        <!-- Result Modal -->
        <div id="resultModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Hasil Validasi</h2>
                    <button type="button" id="closeModal" class="modal-close">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="resultContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveFakturBtn" class="btn btn-success hidden">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan ke Database</span>
                    </button>
                    <button type="button" id="uploadAnotherBtn" class="btn btn-secondary">
                        <span>Upload Lagi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/upload.js') }}"></script>
@endpush
