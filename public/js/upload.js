// upload.js - Upload form functionality

let currentFile = null;
let uploadedData = null;
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

// Modern gradient "X" icon for error popups
const CUSTOM_ERROR_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
        <defs>
            <linearGradient id="errorGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#ff6b6b"/>
                <stop offset="100%" style="stop-color:#ee5a52"/>
            </linearGradient>
            <filter id="modernShadow">
                <feDropShadow dx="0" dy="4" stdDeviation="8" flood-opacity="0.2" flood-color="#ff6b6b"/>
            </filter>
        </defs>
        <circle cx="40" cy="40" r="36" fill="url(#errorGradient)" filter="url(#modernShadow)" />
        <g transform="translate(40,40)">
            <line x1="-12" y1="-12" x2="12" y2="12" stroke="white" stroke-width="4" stroke-linecap="round" opacity="0.95" />
            <line x1="12" y1="-12" x2="-12" y2="12" stroke="white" stroke-width="4" stroke-linecap="round" opacity="0.95" />
        </g>
    </svg>
</div>`;

document.addEventListener("DOMContentLoaded", function () {
    initUploadForm();
});

function initUploadForm() {
    const fileInput = document.getElementById("fileInput");
    const fileDropZone = document.getElementById("fileDropZone");
    const filePreview = document.getElementById("filePreview");
    const removeFileBtn = document.getElementById("removeFile");
    const uploadForm = document.getElementById("uploadForm");

    // Click to browse
    if (fileDropZone) {
        fileDropZone.addEventListener("click", (e) => {
            e.preventDefault();
            if (fileInput) {
                fileInput.click();
            }
        });
    }

    // Also add listener to the link span
    const fileUploadLink = document.querySelector(".file-upload-link");
    if (fileUploadLink) {
        fileUploadLink.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (fileInput) {
                fileInput.click();
            }
        });
    }

    // Drag and drop
    if (fileDropZone) {
        fileDropZone.addEventListener("dragover", (e) => {
            e.preventDefault();
            fileDropZone.classList.add("drag-over");
        });

        fileDropZone.addEventListener("dragleave", () => {
            fileDropZone.classList.remove("drag-over");
        });

        fileDropZone.addEventListener("drop", (e) => {
            e.preventDefault();
            fileDropZone.classList.remove("drag-over");

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFileSelect(files[0]);
            }
        });
    }

    // File input change
    if (fileInput) {
        fileInput.addEventListener("change", (e) => {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });
    }

    // Remove file
    if (removeFileBtn) {
        removeFileBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            clearFile();
        });
    }

    // Form submit
    if (uploadForm) {
        uploadForm.addEventListener("submit", handleSubmit);
    }

    // Close modal buttons
    const closeModal = document.getElementById("closeModal");
    const uploadAnotherBtn = document.getElementById("uploadAnotherBtn");
    const saveFakturBtn = document.getElementById("saveFakturBtn");

    if (closeModal) {
        closeModal.addEventListener("click", closeResultModal);
    }

    if (uploadAnotherBtn) {
        uploadAnotherBtn.addEventListener("click", () => {
            closeResultModal();
            clearFile();
        });
    }

    if (saveFakturBtn) {
        saveFakturBtn.addEventListener("click", saveFaktur);
    }
}

function handleFileSelect(file) {
    // Validate file type
    const validTypes = [
        "image/jpeg",
        "image/jpg",
        "image/png",
        "application/pdf",
    ];
    if (!validTypes.includes(file.type)) {
        Swal.fire({
            icon: "error",
            title: "File Tidak Valid",
            text: "Hanya file JPG, PNG, dan PDF yang diperbolehkan",
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
            showClass: {
                popup: "swal2-show",
                backdrop: "swal2-backdrop-show",
            },
            hideClass: {
                popup: "swal2-hide",
                backdrop: "swal2-backdrop-hide",
            },
        });
        return;
    }

    // Validate file size (10MB)
    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({
            icon: "error",
            title: "File Terlalu Besar",
            text: "Ukuran file maksimal 10MB",
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
            showClass: {
                popup: "swal2-show",
                backdrop: "swal2-backdrop-show",
            },
            hideClass: {
                popup: "swal2-hide",
                backdrop: "swal2-backdrop-hide",
            },
        });
        return;
    }

    currentFile = file;

    // Show preview
    document.getElementById("fileDropZone").classList.add("hidden");
    const filePreview = document.getElementById("filePreview");
    filePreview.classList.remove("hidden");

    // Add animation
    setTimeout(() => {
        filePreview.classList.add("fade-in-up");
    }, 10);

    document.querySelector(".file-preview-name").textContent = file.name;
    document.querySelector(".file-preview-size").textContent = formatFileSize(
        file.size,
    );

    // Enable submit button
    document.getElementById("submitBtn").disabled = false;

    // Show success toast
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener("mouseenter", Swal.stopTimer);
            toast.addEventListener("mouseleave", Swal.resumeTimer);
        },
    });

    Toast.fire({
        icon: "success",
        title: "File berhasil dipilih",
    });
}

function clearFile() {
    currentFile = null;
    document.getElementById("fileInput").value = "";
    document.getElementById("filePreview").classList.add("hidden");
    document.getElementById("fileDropZone").classList.remove("hidden");
    document.getElementById("submitBtn").disabled = true;
}

async function handleSubmit(e) {
    e.preventDefault();

    if (!currentFile) {
        Swal.fire({
            icon: "warning",
            title: "File Belum Dipilih",
            text: "Silakan pilih file terlebih dahulu",
            confirmButtonText: "OK",
            confirmButtonColor: "#f59e0b",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
        });
        return;
    }

    const ocrSource = "nanonets";
    const formData = new FormData();
    formData.append("file", currentFile);
    formData.append("ocr_source", ocrSource);

    // Show loading (no countdown)
    Swal.fire({
        title: "Memproses File",
        html: "Sedang melakukan OCR dan validasi data",
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: {
            popup: "animated-popup",
        },
        didOpen: () => {
            Swal.showLoading();
        },
    });

    try {
        const response = await fetch("/faktur-in/upload", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            credentials: "same-origin",
            body: formData,
        });

        const contentType = response.headers.get("Content-Type") || "";
        let result;
        if (contentType.includes("application/json")) {
            result = await response.json();
        } else {
            const text = await response.text();
            result = { success: response.ok, message: text };
        }

        // Close loading
        Swal.close();

        if (result.success) {
            uploadedData = {
                ...result.data,
                ocr_source: ocrSource,
            };
            showResultModal(result.data, result.is_valid);
        } else {
            const firstError =
                Array.isArray(result.errors) && result.errors.length > 0
                    ? result.errors[0]
                    : null;
            const titleText =
                firstError && firstError.reason
                    ? firstError.reason
                    : result.message || "Upload Gagal";
            // Prefer detailed nested error message from N8N
            const bodyText =
                firstError && firstError.message
                    ? firstError.message
                    : result.message || "Terjadi kesalahan saat memproses file";

            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: titleText,
                text: bodyText,
                confirmButtonText: "OK",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                },
            });
        }
    } catch (error) {
        Swal.close();
        console.error("Upload error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan saat menghubungi server",
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
        });
    }
}

function showResultModal(data, isValid) {
    const modal = document.getElementById("resultModal");
    const resultContent = document.getElementById("resultContent");
    const modalFooter = document.querySelector(".modal-footer");
    const scoreValue = data.score ? parseInt(data.score.split("/")[0]) : 0;
    const isPerfectScore = scoreValue === 7;
    let html = "";

    if (isValid && isPerfectScore) {
        // Perfect score - all data match
        const ocrResult = data.ocrResult || {};
        const pjapResult = data.PJAPResult || {};
        html = `
            <div class="result-success">
                <div class="result-icon result-icon-success">
                    <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="26" cy="26" r="25" fill="#10b981"/>
                        <path fill="none" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                    </svg>
                </div>
                <h3 class="result-title">Faktur Valid</h3>
                <div class="result-score">
                    <span class="score-label">Skor Kecocokan:</span>
                    <span class="score-value score-perfect">${
                        data.score || "N/A"
                    }</span>
                </div>
                <div class="result-info" style="margin-top: 1rem; padding: 0.75rem; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="color: #374151; font-weight: 500;">Status Coretax:</span>
                        <span style="padding: 0.25rem 0.75rem; background: ${
                            data.statusFakturCoretax
                                ? data.statusFakturCoretax === "CREDITED"
                                    ? "#10b981"
                                    : data.statusFakturCoretax === "UNCREDITED"
                                      ? "#ef4444"
                                      : "#6b7280"
                                : "#6b7280"
                        }; color: white; border-radius: 6px; font-size: 0.875rem; font-weight: 600;">${
                            data.statusFakturCoretax || "PENDING"
                        }</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #374151; font-weight: 500;">Nama Penjual:</span>
                        <span style="color: #1f2937; font-weight: 600;">${
                            data.SellerName || "N/A"
                        }</span>
                    </div>
                </div>
            </div>

            <div class="result-comparison">
                <div class="comparison-column">
                    <h4 class="comparison-title">OCR Result</h4>
                    <div class="comparison-data">
                        ${generateDataRows(ocrResult, [], true)}
                    </div>
                </div>

                <div class="comparison-divider">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>

                <div class="comparison-column">
                    <h4 class="comparison-title">Coretax</h4>
                    <div class="comparison-data">
                        ${generateDataRows(pjapResult, [], true)}
                    </div>
                </div>
            </div>
        `;

        modalFooter.innerHTML = `
            <button type="button" class="btn btn-success" onclick="creditedAndSave()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Credited & Simpan</span>
            </button>
            <button type="button" class="btn btn-primary" onclick="saveFaktur()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>Simpan Data</span>
            </button>
            <button type="button" class="btn btn-outline" onclick="uploadAgain()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Upload Ulang</span>
            </button>
        `;
    } else {
        // Invalid or imperfect score
        const ocrResult = data.ocrResult || {};
        const pjapResult = data.PJAPResult || {};
        const mismatchedFields = data.mismatchedFields || [];

        html = `
            <div class="result-invalid">
                <div class="result-icon result-icon-warning">
                    <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#f59e0b" d="M26 0L0 48h52L26 0z"/>
                        <path fill="#ffffff" d="M26 18c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2s2-.9 2-2V20c0-1.1-.9-2-2-2zm0 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                    </svg>
                </div>
                <h3 class="result-title">Data Tidak Sepenuhnya Cocok</h3>
                <div class="result-score">
                    <span class="score-label">Skor Kecocokan:</span>
                    <span class="score-value score-partial">${
                        data.score || "N/A"
                    }</span>
                </div>
                <div class="result-info" style="margin-top: 1rem; padding: 0.75rem; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="color: #374151; font-weight: 500;">Status Coretax:</span>
                        <span style="padding: 0.25rem 0.75rem; background: ${
                            data.statusFakturCoretax
                                ? data.statusFakturCoretax === "CREDITED"
                                    ? "#10b981"
                                    : data.statusFakturCoretax === "UNCREDITED"
                                      ? "#ef4444"
                                      : "#6b7280"
                                : "#6b7280"
                        }; color: white; border-radius: 6px; font-size: 0.875rem; font-weight: 600;">${
                            data.statusFakturCoretax || "PENDING"
                        }</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #374151; font-weight: 500;">Nama Penjual:</span>
                        <span style="color: #1f2937; font-weight: 600;">${
                            data.SellerName || "N/A"
                        }</span>
                    </div>
                </div>
                ${
                    mismatchedFields.length > 0
                        ? `
                    <div class="mismatched-fields">
                        <h4>Field Tidak Cocok:</h4>
                        <ul>${mismatchedFields
                            .map((field) => `<li>${field}</li>`)
                            .join("")}</ul>
                    </div>
                `
                        : ""
                }
            </div>

            <div class="result-comparison">
                <div class="comparison-column">
                    <h4 class="comparison-title">OCR Result</h4>
                    <div class="comparison-data">
                        ${generateDataRows(ocrResult, mismatchedFields, false)}
                    </div>
                </div>

                <div class="comparison-divider">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>

                <div class="comparison-column">
                    <h4 class="comparison-title">Coretax</h4>
                    <div class="comparison-data">
                        ${generateDataRows(pjapResult, mismatchedFields, false)}
                    </div>
                </div>
            </div>
        `;

        modalFooter.innerHTML = `
            <button type="button" class="btn btn-primary" onclick="saveFaktur()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>Simpan Data</span>
            </button>
            <button type="button" class="btn btn-outline" onclick="uploadAgain()">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Upload Ulang</span>
            </button>
        `;
    }

    resultContent.innerHTML = html;
    modal.classList.remove("hidden");
    // Add global state to dim/disable sidebar while modal open
    document.body.classList.add("modal-open");

    // Add animation
    setTimeout(() => {
        modal
            .querySelector(".modal-content")
            .classList.add("modal-content-show");
    }, 10);

    // Show success notification with score
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });

    Toast.fire({
        icon: isPerfectScore ? "success" : "warning",
        title: isPerfectScore ? "Validasi Selesai!" : "Validasi Selesai",
        text: `Score: ${data.score || "N/A"}`,
    });
}

function generateDataRows(result, mismatchedFields, allMatch) {
    const fields = [
        { key: "NomorFaktur", label: "Nomor Faktur" },
        { key: "TanggalFaktur", label: "Date" },
        { key: "NpwpPenjual", label: "Seller NPWP" },
        { key: "NpwpPembeli", label: "Buyer NPWP" },
        { key: "HargaJual", label: "Total", isCurrency: true },
        { key: "DPP", label: "DPP", isCurrency: true },
        { key: "PPN", label: "PPN", isCurrency: true },
    ];

    return fields
        .map((field) => {
            const isMatch = allMatch || !mismatchedFields.includes(field.key);
            const cssClass = isMatch ? "data-match" : "data-mismatch";
            const value = field.isCurrency
                ? formatCurrency(result[field.key] || 0)
                : result[field.key] || "-";

            return `
            <div class="data-row ${cssClass}">
                <span class="data-label">${field.label}:</span>
                <span class="data-value">${value}</span>
            </div>
        `;
        })
        .join("");
}

function closeResultModal() {
    const modal = document.getElementById("resultModal");
    const modalContent = modal.querySelector(".modal-content");

    modalContent.classList.remove("modal-content-show");

    setTimeout(() => {
        modal.classList.add("hidden");
        document.body.classList.remove("modal-open");
    }, 300);
}

function uploadAgain() {
    closeResultModal();
    clearFile();
}

async function creditedAndSave() {
    Swal.fire({
        title: "Memproses...",
        html: "Menyimpan data dan mengubah status menjadi CREDITED",
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: {
            popup: "animated-popup",
        },
        didOpen: () => {
            Swal.showLoading();
        },
    });

    if (!uploadedData) {
        Swal.fire({
            icon: "error",
            title: "Gagal!",
            text: "Tidak ada data untuk disimpan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
            showClass: {
                popup: "swal2-show",
                backdrop: "swal2-backdrop-show",
            },
            hideClass: {
                popup: "swal2-hide",
                backdrop: "swal2-backdrop-hide",
            },
        });
        return;
    }

    // Step 1: Simpan faktur dengan status dari statusFakturCoretax
    // Status TIDAK tergantung score, hanya dari Coretax
    const statusFaktur = uploadedData.statusFakturCoretax
        ? uploadedData.statusFakturCoretax.toUpperCase()
        : "PENDING"; // Default PENDING
    const fakturData = prepareFakturData(statusFaktur);

    try {
        // Step 1: Simpan faktur ke database
        const saveResponse = await fetch("/faktur-in/store", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify(fakturData),
        });

        const saveResult = await saveResponse.json();

        if (!saveResult.success) {
            // Check if it's a duplicate error
            if (saveResult.duplicate && saveResult.existing_faktur) {
                const existingInv = saveResult.existing_faktur;
                Swal.fire({
                    icon: "warning",
                    title: "Nomor Faktur Sudah Ada!",
                    html: `
                        <div style="text-align: left; padding: 1rem;">
                            <p style="margin-bottom: 1rem; color: #6b7280;">
                                Nomor faktur <strong>${
                                    existingInv.nomor_faktur
                                }</strong> sudah terdaftar dalam database.
                            </p>
                            <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Tanggal:</strong> ${
                                    existingInv.tanggal_faktur
                                }</p>
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Status:</strong> <span style="padding: 0.25rem 0.5rem; background: ${
                                    existingInv.status_faktur === "CREDITED"
                                        ? "#10b981"
                                        : existingInv.status_faktur ===
                                            "INVALID"
                                          ? "#6b7280"
                                          : "#ef4444"
                                }; color: white; border-radius: 4px; font-size: 0.875rem;">${
                                    existingInv.status_faktur === "INVALID"
                                        ? "PENDING"
                                        : existingInv.status_faktur
                                }</span></p>
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Dibuat:</strong> ${
                                    existingInv.created_at
                                }</p>
                            </div>
                            <p style="color: #6b7280; font-size: 0.9rem;">
                                <strong>Catatan:</strong> Satu nomor faktur hanya dapat diinput sekali untuk menghindari duplikasi data.
                            </p>
                        </div>
                    `,
                    confirmButtonText: "Lihat di Dashboard",
                    confirmButtonColor: "#3b82f6",
                    showCancelButton: true,
                    cancelButtonText: "Upload Faktur Lain",
                    cancelButtonColor: "#6b7280",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        cancelButton: "animated-button",
                    },
                    showClass: {
                        popup: "swal2-show",
                        backdrop: "swal2-backdrop-show",
                    },
                    hideClass: {
                        popup: "swal2-hide",
                        backdrop: "swal2-backdrop-hide",
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/faktur-in";
                    } else {
                        closeResultModal();
                        clearFile();
                    }
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text: saveResult.message || "Gagal menyimpan faktur",
                    confirmButtonColor: "#ef4444",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                    },
                    showClass: {
                        popup: "swal2-show",
                        backdrop: "swal2-backdrop-show",
                    },
                    hideClass: {
                        popup: "swal2-hide",
                        backdrop: "swal2-backdrop-hide",
                    },
                });
            }
            return;
        }

        // Step 2: Ubah status ke CREDITED melalui webhook (sama seperti approval)
        const fakturId = saveResult.data.id;
        const changeStatusResponse = await fetch(
            `/faktur-in/${fakturId}/change-status`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ status: "CREDITED" }),
            },
        );

        const changeStatusResult = await changeStatusResponse.json();

        if (changeStatusResult.success) {
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "Data berhasil disimpan dengan status CREDITED",
                html: "Data berhasil disimpan dengan status CREDITED<br><small>Menuju halaman Data Faktur...</small>",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                customClass: {
                    popup: "animated-popup",
                },
                showClass: {
                    popup: "swal2-show",
                    backdrop: "swal2-backdrop-show",
                },
                hideClass: {
                    popup: "swal2-hide",
                    backdrop: "swal2-backdrop-hide",
                },
                willClose: () => {
                    // Smooth redirect setelah animasi
                    setTimeout(() => {
                        window.location.href = "/faktur-in";
                    }, 300);
                },
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Gagal!",
                text:
                    changeStatusResult.message ||
                    "Gagal mengubah status ke CREDITED",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                },
                showClass: {
                    popup: "swal2-show",
                    backdrop: "swal2-backdrop-show",
                },
                hideClass: {
                    popup: "swal2-hide",
                    backdrop: "swal2-backdrop-hide",
                },
            });
        }
    } catch (error) {
        console.error("CREDITED & Save error:", error);
        Swal.fire({
            icon: "error",
            title: "Error!",
            text: "Terjadi kesalahan saat menyimpan data",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
            showClass: {
                popup: "swal2-show",
                backdrop: "swal2-backdrop-show",
            },
            hideClass: {
                popup: "swal2-hide",
                backdrop: "swal2-backdrop-hide",
            },
        });
    }
}

async function saveFaktur() {
    if (!uploadedData) {
        Swal.fire({
            icon: "error",
            title: "Gagal!",
            text: "Tidak ada data untuk disimpan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
            showClass: {
                popup: "swal2-show",
                backdrop: "swal2-backdrop-show",
            },
            hideClass: {
                popup: "swal2-hide",
                backdrop: "swal2-backdrop-hide",
            },
        });
        return;
    }

    const scoreValue = uploadedData.score
        ? parseInt(uploadedData.score.split("/")[0])
        : 0;

    // PENTING: Status HANYA dari statusFakturCoretax (tidak ada hubungan dengan score)
    // Score untuk validasi OCR: 7 = Valid (OCR sempurna), < 7 = Unvalid (OCR tidak sempurna)
    const statusCoretax = uploadedData.statusFakturCoretax;
    const rawStatus = statusCoretax ? statusCoretax.toUpperCase() : "PENDING";
    // Mapping tampilan: INVALID selalu ditampilkan sebagai PENDING
    const finalStatus = rawStatus === "INVALID" ? "PENDING" : rawStatus; // Default PENDING jika tidak ada status dari Coretax

    const scoreStatus =
        scoreValue === 7
            ? "Valid (OCR Sempurna)"
            : "Unvalid (OCR Perlu Review)";

    // Show confirmation
    const result = await Swal.fire({
        title: "Simpan ke Database?",
        html: `
            <div style="text-align: left;">
                <p><strong>Status Faktur:</strong> ${finalStatus}</p>
                <p><strong>Validasi OCR:</strong> ${scoreStatus} (${
                    uploadedData.score || "0/7"
                })</p>
            </div>
        `,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#10b981",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Ya, Simpan",
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
        },
        showClass: {
            popup: "swal2-show",
            backdrop: "swal2-backdrop-show",
        },
        hideClass: {
            popup: "swal2-hide",
            backdrop: "swal2-backdrop-hide",
        },
    });

    if (!result.isConfirmed) {
        return;
    }

    // Show loading
    Swal.fire({
        title: "Menyimpan...",
        html: "Sedang menyimpan faktur ke database",
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: {
            popup: "animated-popup",
        },
        didOpen: () => {
            Swal.showLoading();
        },
    });

    // PENTING: Status HANYA dari statusFakturCoretax (tidak tergantung score)
    // Score hanya untuk indikator validasi OCR, bukan menentukan status faktur
    const status = rawStatus; // Status yang disimpan di DB mengikuti nilai asli dari Coretax
    const fakturData = prepareFakturData(status);

    try {
        const response = await fetch("/faktur-in/store", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify(fakturData),
        });

        const saveResult = await response.json();

        if (saveResult.success) {
            const redirectResult = await Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "Faktur berhasil disimpan ke database",
                confirmButtonText: "Lihat Data Faktur",
                confirmButtonColor: "#10b981",
                showCancelButton: true,
                cancelButtonText: "Upload Lagi",
                cancelButtonColor: "#6b7280",
                timer: 5000,
                timerProgressBar: true,
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    cancelButton: "animated-button",
                },
                showClass: {
                    popup: "swal2-show",
                    backdrop: "swal2-backdrop-show",
                },
                hideClass: {
                    popup: "swal2-hide",
                    backdrop: "swal2-backdrop-hide",
                },
            });

            if (
                redirectResult.isConfirmed ||
                redirectResult.dismiss === Swal.DismissReason.timer
            ) {
                // Auto redirect ke dashboard atau user click "Lihat Data Faktur"
                Swal.fire({
                    title: "Mengalihkan...",
                    html: "Menuju halaman Data Faktur",
                    timer: 800,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: {
                        popup: "animated-popup",
                    },
                    willClose: () => {
                        window.location.href = "/faktur-in";
                    },
                });
            } else {
                closeResultModal();
                clearFile();
            }
        } else {
            // Check if it's a duplicate error
            if (saveResult.duplicate && saveResult.existing_faktur) {
                const existingInv = saveResult.existing_faktur;
                Swal.fire({
                    icon: "warning",
                    title: "Nomor Faktur Sudah Ada!",
                    html: `
                        <div style="text-align: left; padding: 1rem;">
                            <p style="margin-bottom: 1rem; color: #6b7280;">
                                Nomor faktur <strong>${
                                    existingInv.nomor_faktur
                                }</strong> sudah terdaftar dalam database.
                            </p>
                            <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Tanggal:</strong> ${
                                    existingInv.tanggal_faktur
                                }</p>
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Status:</strong> <span style="padding: 0.25rem 0.5rem; background: ${
                                    existingInv.status_faktur === "CREDITED"
                                        ? "#10b981"
                                        : existingInv.status_faktur ===
                                            "INVALID"
                                          ? "#6b7280"
                                          : "#ef4444"
                                }; color: white; border-radius: 4px; font-size: 0.875rem;">${
                                    existingInv.status_faktur === "INVALID"
                                        ? "PENDING"
                                        : existingInv.status_faktur
                                }</span></p>
                                <p style="margin: 0.5rem 0; color: #374151;"><strong>Dibuat:</strong> ${
                                    existingInv.created_at
                                }</p>
                            </div>
                            <p style="color: #6b7280; font-size: 0.9rem;">
                                <strong>Catatan:</strong> Satu nomor faktur hanya dapat diinput sekali untuk menghindari duplikasi data.
                            </p>
                        </div>
                    `,
                    confirmButtonText: "Lihat di Dashboard",
                    confirmButtonColor: "#3b82f6",
                    showCancelButton: true,
                    cancelButtonText: "Upload Faktur Lain",
                    cancelButtonColor: "#6b7280",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        cancelButton: "animated-button",
                    },
                    showClass: {
                        popup: "swal2-show",
                        backdrop: "swal2-backdrop-show",
                    },
                    hideClass: {
                        popup: "swal2-hide",
                        backdrop: "swal2-backdrop-hide",
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to dashboard
                        window.location.href = "/faktur-in";
                    } else {
                        // Close modal and reset for new upload
                        closeResultModal();
                        clearFile();
                    }
                });
            } else {
                // Regular error
                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text: saveResult.message || "Gagal menyimpan faktur",
                    confirmButtonColor: "#ef4444",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                    },
                });
            }
        }
    } catch (error) {
        console.error("Save error:", error);
        Swal.fire({
            icon: "error",
            title: "Error!",
            text: "Terjadi kesalahan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
            },
        });
    }
}

function prepareFakturData(status) {
    const ocrResult = uploadedData.ocrResult || {};
    const pjapResult = uploadedData.PJAPResult || {};
    const fileInfo = uploadedData.uploadedFile || {};

    let tanggalFaktur = ocrResult.TanggalFaktur;
    if (tanggalFaktur && tanggalFaktur.includes("/")) {
        const parts = tanggalFaktur.split("/");
        tanggalFaktur = `${parts[2]}-${parts[1]}-${parts[0]}`;
    }

    return {
        nomor_faktur: ocrResult.NomorFaktur,
        tanggal_faktur: tanggalFaktur,
        npwp_penjual: ocrResult.NpwpPenjual,
        npwp_pembeli: ocrResult.NpwpPembeli,
        nama_penjual: uploadedData.SellerName || null,
        nama_pembeli: null,
        harga_jual: ocrResult.HargaJual || 0,
        dpp: ocrResult.DPP || 0,
        ppn: ocrResult.PPN || 0,
        ppnbm: 0,
        status_faktur: status,
        score: uploadedData.score,
        ocr_source: uploadedData.ocr_source,
        mismatched_fields: uploadedData.mismatchedFields || [],
        ocr_result: ocrResult,
        pjap_result: pjapResult,
        status_faktur_coretax: uploadedData.statusFakturCoretax,
        approval_sign: uploadedData.approvalSign || null,
        seller_name: uploadedData.SellerName || null,
        file_path: fileInfo.path || null,
        file_name: fileInfo.original_name || null,
        file_mime: fileInfo.mime_type || null,
        file_size: fileInfo.size || null,
    };
}

// Utility functions
function formatFileSize(bytes) {
    if (bytes === 0) return "0 Bytes";
    const k = 1024;
    const sizes = ["Bytes", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + " " + sizes[i];
}

function formatCurrency(value) {
    return "Rp " + parseInt(value).toLocaleString("id-ID");
}

function showToast(message, type) {
    // Simple toast implementation
    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === "success" ? "#10b981" : "#ef4444"};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 10000;
        animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = "slideOut 0.3s ease-out";
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Helper function untuk smooth redirect dengan fade effect
function smoothRedirect(url) {
    document.body.classList.add("fade-out");
    setTimeout(() => {
        window.location.href = url;
    }, 300);
}

// Helper function untuk show redirecting indicator
function showRedirectIndicator(destination) {
    const indicator = document.createElement("div");
    indicator.className = "auto-reload-indicator";
    indicator.innerHTML = `
        <span>Menuju ${destination}</span>
        <span class="timer-circle"></span>
    `;
    document.body.appendChild(indicator);

    setTimeout(() => {
        indicator.style.animation = "slideOutRight 0.4s ease-out";
        setTimeout(() => indicator.remove(), 400);
    }, 800);
}
