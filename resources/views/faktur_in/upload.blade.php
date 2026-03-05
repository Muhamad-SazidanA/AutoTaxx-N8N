@extends('layouts.app')
@section('title', 'Upload Faktur Pajak - AutoTax')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faktur_in/upload.css') }}">
    <style>
        /* Enhanced Upload Page Styling */
        .page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
        }

        .page-title {
            color: #000000;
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
            border-color: #002276;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.2), 0 0 0 3px rgba(99, 102, 241, 0.1);
            transform: translateY(-2px);
        }

        .radio-card:hover .radio-card-content {
            border-color: #002276;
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
            background: linear-gradient(135deg, #002276 0%, #8b5cf6 100%);
        }

        .radio-card-icon svg {
            width: 32px;
            height: 32px;
            color: #002276;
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
            border: 3px dashed #002276;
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
            border-color: #002276;
            transform: scale(1.01);
            box-shadow: 0 8px 16px rgba(16, 185, 129, 0.1);
        }

        .file-drop-zone:hover::before {
            opacity: 1;
        }

        .file-drop-zone.drag-over {
            border-color: #002276;
            border-style: solid;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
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
            color: #002276;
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

        /* Loading Modal Styles (Matching Admin/Users) */
        .loading-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .loading-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .loading-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            /* Semi-transparent dark background */
            backdrop-filter: blur(2px);
        }

        .loading-card {
            position: relative;
            background: #ffffff;
            padding: 2.5rem 3rem;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            text-align: center;
            max-width: 560px;
            width: 90%;
            transform: scale(0.95);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 10001;
        }

        .loading-modal.active .loading-card {
            transform: scale(1);
        }

        .loading-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
        }

        .loading-subtitle {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        /* SVG Loader - 4 Rings Animation */
        .pl {
            width: 6em;
            height: 6em;
        }

        .pl__ring {
            animation: ringA 2s linear infinite;
        }

        .pl__ring--a {
            stroke: #062477;
        }

        .pl__ring--b {
            animation-name: ringB;
            stroke: #41e5c9;
        }

        .pl__ring--c {
            animation-name: ringC;
            stroke: #062477;
        }

        .pl__ring--d {
            animation-name: ringD;
            stroke: #41e5c9;
        }

        /* Ring Animations */
        @keyframes ringA {

            from,
            4% {
                stroke-dasharray: 0 660;
                stroke-width: 20;
                stroke-dashoffset: -330;
            }

            12% {
                stroke-dasharray: 60 600;
                stroke-width: 30;
                stroke-dashoffset: -335;
            }

            32% {
                stroke-dasharray: 60 600;
                stroke-width: 30;
                stroke-dashoffset: -595;
            }

            40%,
            54% {
                stroke-dasharray: 0 660;
                stroke-width: 20;
                stroke-dashoffset: -660;
            }

            62% {
                stroke-dasharray: 60 600;
                stroke-width: 30;
                stroke-dashoffset: -665;
            }

            82% {
                stroke-dasharray: 60 600;
                stroke-width: 30;
                stroke-dashoffset: -925;
            }

            90%,
            to {
                stroke-dasharray: 0 660;
                stroke-width: 20;
                stroke-dashoffset: -990;
            }
        }

        @keyframes ringB {

            from,
            12% {
                stroke-dasharray: 0 220;
                stroke-width: 20;
                stroke-dashoffset: -110;
            }

            20% {
                stroke-dasharray: 20 200;
                stroke-width: 30;
                stroke-dashoffset: -115;
            }

            40% {
                stroke-dasharray: 20 200;
                stroke-width: 30;
                stroke-dashoffset: -195;
            }

            48%,
            62% {
                stroke-dasharray: 0 220;
                stroke-width: 20;
                stroke-dashoffset: -220;
            }

            70% {
                stroke-dasharray: 20 200;
                stroke-width: 30;
                stroke-dashoffset: -225;
            }

            90% {
                stroke-dasharray: 20 200;
                stroke-width: 30;
                stroke-dashoffset: -305;
            }

            98%,
            to {
                stroke-dasharray: 0 220;
                stroke-width: 20;
                stroke-dashoffset: -330;
            }
        }

        @keyframes ringC {
            from {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: 0;
            }

            8% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -5;
            }

            28% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -175;
            }

            36%,
            58% {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: -220;
            }

            66% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -225;
            }

            86% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -395;
            }

            94%,
            to {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: -440;
            }
        }

        @keyframes ringD {

            from,
            8% {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: 0;
            }

            16% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -5;
            }

            36% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -175;
            }

            44%,
            50% {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: -220;
            }

            58% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -225;
            }

            78% {
                stroke-dasharray: 40 400;
                stroke-width: 30;
                stroke-dashoffset: -395;
            }

            86%,
            to {
                stroke-dasharray: 0 440;
                stroke-width: 20;
                stroke-dashoffset: -440;
            }
        }

        .custom-loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .btn-grey {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
            color: #ffffff;
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-grey:hover {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">

            <div style="text-align: left;">
                <h1 class="page-title" style="margin-bottom: 0.25rem;">Upload Faktur Pajak</h1>
                <p class="page-description" style="margin-bottom: 0;">Upload file faktur pajak Anda untuk proses OCR dan
                    validasi</p>
            </div>
            <a href="{{ route('faktur_in.index') }}" class="btn btn-grey">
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
                            <p class="file-upload-text">Tarik dan lepas file di sini atau <span
                                    class="file-upload-link">pilih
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
            <!-- Loading Modal (Updated Structure) -->
            <div id="loadingOverlay" class="loading-modal">
                <div class="loading-backdrop"></div>
                <div class="loading-card">
                    <h3 class="loading-title">Memproses File...</h3>
                    <p class="loading-subtitle">Sedang melakukan OCR dan validasi data</p>
                    <div class="custom-loader-container">
                        <svg class="pl" width="240" height="240" viewBox="0 0 240 240">
                            <circle class="pl__ring pl__ring--a" cx="120" cy="120" r="105" fill="none"
                                stroke="#000" stroke-width="20" stroke-dasharray="0 660" stroke-dashoffset="-330"
                                stroke-linecap="round"></circle>
                            <circle class="pl__ring pl__ring--b" cx="120" cy="120" r="35" fill="none"
                                stroke="#000" stroke-width="20" stroke-dasharray="0 220" stroke-dashoffset="-110"
                                stroke-linecap="round"></circle>
                            <circle class="pl__ring pl__ring--c" cx="85" cy="120" r="70" fill="none"
                                stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round">
                            </circle>
                            <circle class="pl__ring pl__ring--d" cx="155" cy="120" r="70" fill="none"
                                stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round">
                            </circle>
                        </svg>
                    </div>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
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
    <script src="{{ asset('js/faktur_in/upload.js') }}"></script>
@endpush
