// upload.js - Upload form functionality

let currentFile = null;
let uploadedData = null;
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

// Helper function to format date as DD-MM-YYYY
function formatDateDMY(dateString) {
    if (!dateString) return "-";
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        const day = String(date.getDate()).padStart(2, "0");
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const year = date.getFullYear();
        return `${day}-${month}-${year}`;
    } catch (e) {
        return dateString;
    }
}

// Helper function to format datetime as DD-MM-YYYY HH:mm
function formatDateTimeDMY(dateString) {
    if (!dateString) return "-";
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        const day = String(date.getDate()).padStart(2, "0");
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const year = date.getFullYear();
        const hours = String(date.getHours()).padStart(2, "0");
        const minutes = String(date.getMinutes()).padStart(2, "0");
        return `${day}-${month}-${year} ${hours}:${minutes}`;
    } catch (e) {
        return dateString;
    }
}

// Custom success icon SVG
const CUSTOM_SUCCESS_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #10b981;">
        <circle cx="12" cy="12" r="10" stroke-width="2"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
    </svg>
</div>`;

// Custom warning icon SVG
const CUSTOM_WARNING_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #f59e0b;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
</div>`;

// Custom error icon SVG
const CUSTOM_ERROR_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #ef4444;">
        <circle cx="12" cy="12" r="10" stroke-width="2"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9l-6 6M9 9l6 6"/>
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
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "File Tidak Valid",
            text: "Hanya file JPG, PNG, dan PDF yang diperbolehkan",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
        return;
    }

    // Validate file size (10MB)
    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "File Terlalu Besar",
            text: "Ukuran file maksimal 10MB",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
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
        backdrop: false,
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
            iconHtml: CUSTOM_WARNING_ICON_SVG,
            title: "File Belum Dipilih",
            text: "Silakan pilih file terlebih dahulu",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
        return;
    }

    const ocrSource = "nanonets";
    const formData = new FormData();
    formData.append("file", currentFile);
    formData.append("ocr_source", ocrSource);

    // Show loading (no countdown)
    // Show Custom Loading Modal
    const loadingOverlay = document.getElementById("loadingOverlay");
    if (loadingOverlay) {
        loadingOverlay.classList.add("active");
        document.body.classList.add("modal-open"); // Prevent scrolling
    }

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
        // Close loading modal
        if (loadingOverlay) {
            loadingOverlay.classList.remove("active");
            document.body.classList.remove("modal-open");
        }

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
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                },
            });
        }
    } catch (error) {
        // Close loading modal on error
        const loadingOverlay = document.getElementById("loadingOverlay");
        if (loadingOverlay) {
            loadingOverlay.classList.remove("active");
            document.body.classList.remove("modal-open");
        }
        console.error("Upload error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan saat menghubungi server",
            showConfirmButton: false,
            showCloseButton: true,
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
                <div class="result-info-box">
                    <div class="info-row">
                        <span class="info-label">Status Coretax:</span>
                        <span class="status-badge status-${
                            data.statusFakturCoretax
                                ? data.statusFakturCoretax.toLowerCase()
                                : "pending"
                        }">${data.statusFakturCoretax || "PENDING"}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Penjual:</span>
                        <span class="info-value">${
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
                                    ? "#002276"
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
        backdrop: false,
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
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Menyimpan data dan mengubah status menjadi CREDITED</p>
            <div class="custom-loader-container">
                <svg class="pl" width="240" height="240" viewBox="0 0 240 240">
                    <circle class="pl__ring pl__ring--a" cx="120" cy="120" r="105" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 660" stroke-dashoffset="-330" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--b" cx="120" cy="120" r="35" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 220" stroke-dashoffset="-110" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--c" cx="85" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--d" cx="155" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                </svg>
            </div>
        `,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: {
            popup: "animated-popup",
        },
    });

    if (!uploadedData) {
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Gagal!",
            text: "Tidak ada data untuk disimpan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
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

                // Compact warning icon SVG with orange gradient
                Swal.fire({
                    iconHtml: CUSTOM_WARNING_ICON_SVG,
                    title: "Nomor Faktur Sudah Ada!",
                    html: `
                        <div style="text-align: left; padding: 0.125rem 0.25rem;">
                            <p style="margin-bottom: 0.375rem; color: #6b7280; font-size: 0.8125rem;">
                                Nomor faktur <strong style="color: #111827;">${
                                    existingInv.nomor_faktur
                                }</strong> sudah terdaftar.
                            </p>
                            <div style="background: #f9fafb; padding: 0.5rem 0.625rem; border-radius: 6px; margin-bottom: 0.375rem; border: 1px solid #e5e7eb;">
                                <p style="margin: 0.125rem 0; color: #374151; font-size: 0.75rem;"><strong>Tanggal:</strong> <span style="color: #1f2937;">${formatDateDMY(
                                    existingInv.tanggal_faktur,
                                )}</span></p>
                                <p style="margin: 0.125rem 0; color: #374151; font-size: 0.75rem;"><strong>Status:</strong> <span style="padding: 0.0625rem 0.375rem; background: ${
                                    existingInv.status_faktur === "CREDITED"
                                        ? "#10b981"
                                        : existingInv.status_faktur ===
                                            "INVALID"
                                          ? "#6b7280"
                                          : "#ef4444"
                                }; color: white; border-radius: 4px; font-size: 0.625rem; font-weight: 600;">${
                                    existingInv.status_faktur === "INVALID"
                                        ? "PENDING"
                                        : existingInv.status_faktur
                                }</span></p>
                                <p style="margin: 0.125rem 0; color: #374151; font-size: 0.75rem;"><strong>Dibuat:</strong> <span style="color: #1f2937;">${formatDateTimeDMY(
                                    existingInv.created_at,
                                )}</span></p>
                            </div>
                            <p style="color: #9ca3af; font-size: 0.625rem; line-height: 1.3;">
                                <strong>Catatan:</strong> Satu nomor faktur hanya dapat diinput sekali.
                            </p>
                        </div>
                    `,
                    confirmButtonText: "Lihat di Dashboard",
                    confirmButtonColor: "#002276",
                    showCancelButton: true,
                    cancelButtonText: "Upload Lain",
                    cancelButtonColor: "#6b7280",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        cancelButton: "animated-button",
                        icon: "swal2-icon-custom",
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
                    iconHtml: CUSTOM_ERROR_ICON_SVG,
                    title: "Gagal!",
                    text: saveResult.message || "Gagal menyimpan faktur",
                    confirmButtonColor: "#ef4444",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        icon: "swal2-icon-custom",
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
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Data berhasil disimpan dengan status CREDITED",
                html: "Data berhasil disimpan dengan status CREDITED<br><small>Menuju halaman Data Faktur...</small>",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                customClass: {
                    popup: "animated-popup",
                    icon: "swal2-icon-custom",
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
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text:
                    changeStatusResult.message ||
                    "Gagal mengubah status ke CREDITED",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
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
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan saat menyimpan data",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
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
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Gagal!",
            text: "Tidak ada data untuk disimpan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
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

    // Show confirmation - compact style
    const result = await Swal.fire({
        title: "Simpan ke Database?",
        html: `
            <div style="text-align: left; font-size: 0.8125rem;">
                <p style="margin: 0.25rem 0;"><strong>Status Faktur:</strong> ${finalStatus}</p>
                <p style="margin: 0.25rem 0;"><strong>Validasi OCR:</strong> ${scoreStatus} (${
                    uploadedData.score || "0/7"
                })</p>
            </div>
        `,
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: "#002276",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Ya, Simpan",
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup compact-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
            icon: "swal2-icon-custom",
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

    // Show loading - compact style
    Swal.fire({
        title: "Menyimpan...",
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang menyimpan faktur</p>
            <div class="custom-loader-container">
                <svg class="pl" width="240" height="240" viewBox="0 0 240 240">
                    <circle class="pl__ring pl__ring--a" cx="120" cy="120" r="105" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 660" stroke-dashoffset="-330" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--b" cx="120" cy="120" r="35" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 220" stroke-dashoffset="-110" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--c" cx="85" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                    <circle class="pl__ring pl__ring--d" cx="155" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
                </svg>
            </div>
        `,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: {
            popup: "animated-popup",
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
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Faktur berhasil disimpan ke database",
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: false,
                showCancelButton: false,
                customClass: {
                    popup: "animated-popup",
                    icon: "swal2-icon-custom",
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

                // Compact warning icon SVG with orange gradient
                const customWarningIcon = `
                <div style="width: 48px; height: 48px; margin: 0 auto 0.75rem;">
                    <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                        <defs>
                            <linearGradient id="warningGradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#f59e0b"/>
                                <stop offset="100%" style="stop-color:#d97706"/>
                            </linearGradient>
                            <filter id="warningShadow2">
                                <feDropShadow dx="0" dy="2" stdDeviation="3" flood-opacity="0.15" flood-color="#f59e0b"/>
                            </filter>
                        </defs>
                        <circle cx="40" cy="40" r="36" fill="url(#warningGradient2)" filter="url(#warningShadow2)" />
                        <g transform="translate(40,40)">
                            <path d="M 0,-16 L 0,4" stroke="white" stroke-width="4" stroke-linecap="round" opacity="0.95" />
                            <circle cx="0" cy="12" r="2.5" fill="white" opacity="0.95" />
                        </g>
                    </svg>
                </div>`;

                Swal.fire({
                    iconHtml: customWarningIcon,
                    title: "Nomor Faktur Sudah Ada!",
                    html: `
                        <div style="text-align: left; padding: 0.25rem 0.5rem;">
                            <p style="margin-bottom: 0.5rem; color: #6b7280; font-size: 0.835rem;">
                                Nomor faktur <strong style="color: #111827;">${
                                    existingInv.nomor_faktur
                                }</strong> sudah terdaftar.
                            </p>
                            <div style="background: #f9fafb; padding: 0.625rem 0.75rem; border-radius: 6px; margin-bottom: 0.5rem; border: 1px solid #e5e7eb;">
                                <p style="margin: 0.1875rem 0; color: #374151; font-size: 0.78rem;"><strong>Tanggal:</strong> <span style="color: #1f2937;">${formatDateDMY(
                                    existingInv.tanggal_faktur,
                                )}</span></p>
                                <p style="margin: 0.1875rem 0; color: #374151; font-size: 0.78rem;"><strong>Status:</strong> <span style="padding: 0.0625rem 0.375rem; background: ${
                                    existingInv.status_faktur === "CREDITED"
                                        ? "#10b981"
                                        : existingInv.status_faktur ===
                                            "INVALID"
                                          ? "#6b7280"
                                          : "#ef4444"
                                }; color: white; border-radius: 4px; font-size: 0.65rem; font-weight: 600;">${
                                    existingInv.status_faktur === "INVALID"
                                        ? "PENDING"
                                        : existingInv.status_faktur
                                }</span></p>
                                <p style="margin: 0.1875rem 0; color: #374151; font-size: 0.78rem;"><strong>Dibuat:</strong> <span style="color: #1f2937;">${formatDateTimeDMY(
                                    existingInv.created_at,
                                )}</span></p>
                            </div>
                            <p style="color: #9ca3af; font-size: 0.65rem; line-height: 1.4;">
                                <strong>Catatan:</strong> Satu nomor faktur hanya dapat diinput sekali.
                            </p>
                        </div>
                    `,
                    confirmButtonText: "Lihat di Dashboard",
                    confirmButtonColor: "#002276",
                    showCancelButton: true,
                    cancelButtonText: "Upload Lain",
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
                    iconHtml: CUSTOM_ERROR_ICON_SVG,
                    title: "Gagal!",
                    text: saveResult.message || "Gagal menyimpan faktur",
                    confirmButtonColor: "#ef4444",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        icon: "swal2-icon-custom",
                    },
                });
            }
        }
    } catch (error) {
        console.error("Save error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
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
        background: ${type === "success" ? "#002276" : "#ef4444"};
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
