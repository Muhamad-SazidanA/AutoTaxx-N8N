// upload.js - Faktur Keluaran upload (file + NPWP -> N8N -> OCR -> PJAP)

let currentFile = null;
let uploadedData = null;
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

// Helper function to format date as DD/MM/YYYY
function formatDateDMY(dateString) {
    if (!dateString) return "-";
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        const day = String(date.getDate()).padStart(2, "0");
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    } catch (e) {
        return dateString;
    }
}

// Helper function to format currency
function formatCurrency(value) {
    const num = parseInt(value) || 0;
    return "Rp " + num.toLocaleString("id-ID");
}

// Custom SVG icons for SweetAlert2
const CUSTOM_SUCCESS_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #10b981;">
        <circle cx="12" cy="12" r="10" stroke-width="2"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
    </svg>
</div>`;

const CUSTOM_WARNING_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #f59e0b;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
</div>`;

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
    const removeFileBtn = document.getElementById("removeFile");
    const uploadForm = document.getElementById("uploadForm");
    const npwpInput = document.getElementById("npwpInput");

    // Close modal buttons
    const closeModal = document.getElementById("closeModal");
    const modalOverlay = document.querySelector(".modal-overlay");

    if (closeModal) {
        closeModal.addEventListener("click", closeResultModal);
    }
    if (modalOverlay) {
        modalOverlay.addEventListener("click", closeResultModal);
    }

    // Click to browse
    if (fileDropZone) {
        fileDropZone.addEventListener("click", (e) => {
            e.preventDefault();
            if (fileInput) fileInput.click();
        });
    }

    const fileUploadLink = document.querySelector(".file-upload-link");
    if (fileUploadLink) {
        fileUploadLink.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (fileInput) fileInput.click();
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
            if (e.dataTransfer.files.length > 0) {
                handleFileSelect(e.dataTransfer.files[0]);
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

    // NPWP input: allow only digits
    if (npwpInput) {
        npwpInput.addEventListener("input", () => {
            npwpInput.value = npwpInput.value.replace(/[^0-9]/g, "");
            updateSubmitButton();
        });
    }

    // Form submit
    if (uploadForm) {
        uploadForm.addEventListener("submit", handleSubmit);
    }
}

/* --------- File handling --------- */

function handleFileSelect(file) {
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
            customClass: { popup: "animated-popup", icon: "swal2-icon-custom" },
        });
        return;
    }

    if (file.size > 10 * 1024 * 1024) {
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "File Terlalu Besar",
            text: "Ukuran file maksimal 10MB",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: { popup: "animated-popup", icon: "swal2-icon-custom" },
        });
        return;
    }

    currentFile = file;

    document.getElementById("fileDropZone").classList.add("hidden");
    const filePreview = document.getElementById("filePreview");
    filePreview.classList.remove("hidden");
    setTimeout(() => filePreview.classList.add("fade-in-up"), 10);

    document.querySelector(".file-preview-name").textContent = file.name;
    document.querySelector(".file-preview-size").textContent = formatFileSize(
        file.size,
    );

    updateSubmitButton();

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        backdrop: false,
    });
    Toast.fire({ icon: "success", title: "File berhasil dipilih" });
}

function clearFile() {
    currentFile = null;
    document.getElementById("fileInput").value = "";
    document.getElementById("filePreview").classList.add("hidden");
    document.getElementById("fileDropZone").classList.remove("hidden");
    updateSubmitButton();
}

function updateSubmitButton() {
    const npwp = (document.getElementById("npwpInput")?.value || "").trim();
    const btn = document.getElementById("submitBtn");
    if (btn) btn.disabled = !(currentFile && npwp.length >= 10);
}

function formatFileSize(bytes) {
    if (bytes === 0) return "0 Bytes";
    const k = 1024;
    const sizes = ["Bytes", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
}

/* --------- Submit --------- */

async function handleSubmit(e) {
    e.preventDefault();

    const npwp = (document.getElementById("npwpInput")?.value || "").replace(
        /[^0-9]/g,
        "",
    );

    if (!currentFile) {
        Swal.fire({
            iconHtml: CUSTOM_WARNING_ICON_SVG,
            title: "File Belum Dipilih",
            text: "Silakan pilih file terlebih dahulu",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: { popup: "animated-popup", icon: "swal2-icon-custom" },
        });
        return;
    }

    if (npwp.length < 10) {
        Swal.fire({
            iconHtml: CUSTOM_WARNING_ICON_SVG,
            title: "NPWP Belum Valid",
            text: "Masukkan NPWP minimal 10 digit",
            showConfirmButton: false,
            showCloseButton: true,
            customClass: { popup: "animated-popup", icon: "swal2-icon-custom" },
        });
        return;
    }

    const formData = new FormData();
    formData.append("file", currentFile);
    formData.append("npwp", npwp);

    // Show loading modal
    const loadingOverlay = document.getElementById("loadingOverlay");
    if (loadingOverlay) {
        loadingOverlay.classList.add("active");
        document.body.classList.add("modal-open");
    }

    try {
        const response = await fetch("/faktur-out/upload", {
            method: "POST",
            headers: { "X-CSRF-TOKEN": csrfToken },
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
        if (loadingOverlay) {
            loadingOverlay.classList.remove("active");
            document.body.classList.remove("modal-open");
        }

        if (result.success) {
            console.log("=== RAW N8N Response ===");
            console.log("result.data:", JSON.stringify(result.data, null, 2));

            // Detect & unwrap data structure from n8n
            // The PHP controller already unwraps nested 'data', but keep JS fallback
            let rawData = result.data;

            // Case 1: n8n returned array [{...}]
            if (Array.isArray(rawData) && rawData.length > 0) {
                rawData = rawData[0];
            }

            // Case 2: data still nested inside a 'data' sub-object (fallback if PHP didn't unwrap)
            if (
                rawData &&
                rawData.data &&
                typeof rawData.data === "object" &&
                !Array.isArray(rawData.data)
            ) {
                rawData = rawData.data;
            }

            console.log("=== Unwrapped Data ===");
            console.log("uploadedData:", JSON.stringify(rawData, null, 2));

            uploadedData = rawData;
            showResultModal(uploadedData);
        } else {
            const firstError =
                Array.isArray(result.errors) && result.errors.length > 0
                    ? result.errors[0]
                    : null;
            const titleText =
                firstError && firstError.reason
                    ? firstError.reason
                    : result.message || "Upload Gagal";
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
                    icon: "swal2-icon-custom",
                },
            });
        }
    } catch (error) {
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
            customClass: { popup: "animated-popup", icon: "swal2-icon-custom" },
        });
    }
}

/* --------- Result Modal --------- */

function showResultModal(data) {
    const modal = document.getElementById("resultModal");
    const resultContent = document.getElementById("resultContent");
    const modalFooter = document.querySelector(".modal-footer");

    // Build the displayed fields matching index.blade.php thead columns
    const displayFields = [
        { label: "No Faktur", value: data.nomorFaktur || "-" },
        { label: "Status", value: "DRAFT", isBadge: true },
        { label: "NPWP", value: data.npwpPembeli || "-" },
        { label: "NIKTU", value: data.tkuPembeli || "-" },
        { label: "Nama", value: data.namaPembeli || "-" },
        { label: "Tanggal Faktur", value: formatDateDMY(data.tanggalFaktur) },
        { label: "DPP", value: formatCurrency(data.totalDpp || 0) },
        {
            label: "DPP Nilai Lain",
            value: formatCurrency(data.totalDppLain || 0),
        },
        { label: "PPN", value: formatCurrency(data.totalPpn || 0) },
        { label: "PPnBM", value: formatCurrency(data.totalPpnbm || 0) },
        { label: "Penandaan Tangan", value: data.npwpNikPenandatangan || "-" },
    ];

    const dataRowsHtml = displayFields
        .map((field) => {
            let valueHtml = field.value;
            if (field.isBadge) {
                valueHtml = `<span style="padding: 0.25rem 0.625rem; background: #6b7280; color: white; border-radius: 6px; font-size: 0.8125rem; font-weight: 700;">DRAFT</span>`;
            }
            return `
            <div class="data-row data-match">
                <span class="data-label">${field.label}:</span>
                <span class="data-value">${valueHtml}</span>
            </div>
        `;
        })
        .join("");

    const html = `
        <div class="result-success">
            <div class="result-icon result-icon-success">
                <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" fill="#10b981"/>
                    <path fill="none" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                </svg>
            </div>
            <h3 class="result-title">Faktur Berhasil Dibuat</h3>
            <div class="result-info-box">
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-pending">DRAFT</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Pembeli:</span>
                    <span class="info-value">${data.namaPembeli || "N/A"}</span>
                </div>
            </div>
        </div>

        <div class="result-comparison" style="grid-template-columns: 1fr; max-width: 550px; margin: 0 auto;">
            <div class="comparison-column">
                <h4 class="comparison-title">OCR Result</h4>
                <div class="comparison-data">
                    ${dataRowsHtml}
                </div>
            </div>
        </div>
    `;

    // Footer buttons: Simpan Data + Upload Ulang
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

    resultContent.innerHTML = html;
    modal.classList.remove("hidden");
    document.body.classList.add("modal-open");

    // Add animation
    setTimeout(() => {
        modal
            .querySelector(".modal-content")
            .classList.add("modal-content-show");
    }, 10);

    // Show success toast
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        backdrop: false,
    });
    Toast.fire({
        icon: "success",
        title: "Faktur berhasil dibuat!",
    });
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
    document.getElementById("npwpInput").value = "";
    updateSubmitButton();
}

/* --------- Save Faktur --------- */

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
        });
        return;
    }

    // Show confirmation dialog
    const confirmResult = await Swal.fire({
        title: "Simpan ke Database?",
        html: `
            <div style="text-align: left; font-size: 0.8125rem;">
                <p style="margin: 0.25rem 0;"><strong>No Faktur:</strong> ${uploadedData.nomorFaktur || "-"}</p>
                <p style="margin: 0.25rem 0;"><strong>Nama Pembeli:</strong> ${uploadedData.namaPembeli || "-"}</p>
                <p style="margin: 0.25rem 0;"><strong>Status:</strong> DRAFT</p>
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
    });

    if (!confirmResult.isConfirmed) {
        return;
    }

    // Show loading
    Swal.fire({
        title: "Menyimpan...",
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang menyimpan faktur keluaran</p>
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
        customClass: { popup: "animated-popup" },
    });

    try {
        // Send ALL data (displayed + hidden) to store endpoint
        const response = await fetch("/faktur-out/store", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ data: uploadedData }),
        });

        const saveResult = await response.json();

        if (saveResult.success) {
            const redirectResult = await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Faktur keluaran berhasil disimpan ke database",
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
                Swal.fire({
                    title: "Mengalihkan...",
                    html: "Menuju halaman Data Faktur Keluaran",
                    timer: 800,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: { popup: "animated-popup" },
                    willClose: () => {
                        window.location.href = "/faktur-out";
                    },
                });
            } else {
                closeResultModal();
                clearFile();
                document.getElementById("npwpInput").value = "";
                updateSubmitButton();
            }
        } else {
            // Check for duplicate
            if (saveResult.duplicate && saveResult.existing_faktur) {
                const existingFaktur = saveResult.existing_faktur;
                Swal.fire({
                    iconHtml: CUSTOM_WARNING_ICON_SVG,
                    title: "Nomor Faktur Sudah Ada!",
                    html: `
                        <div style="text-align: left; padding: 0.125rem 0.25rem;">
                            <p style="margin-bottom: 0.375rem; color: #6b7280; font-size: 0.8125rem;">
                                Nomor faktur <strong style="color: #111827;">${existingFaktur.nomor_faktur}</strong> sudah terdaftar.
                            </p>
                            <div style="background: #f9fafb; padding: 0.5rem 0.625rem; border-radius: 6px; margin-bottom: 0.375rem; border: 1px solid #e5e7eb;">
                                <p style="margin: 0.125rem 0; color: #374151; font-size: 0.75rem;"><strong>Status:</strong> <span style="padding: 0.0625rem 0.375rem; background: #6b7280; color: white; border-radius: 4px; font-size: 0.625rem; font-weight: 600;">${existingFaktur.status_faktur || "DRAFT"}</span></p>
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
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/faktur-out";
                    } else {
                        closeResultModal();
                        clearFile();
                        document.getElementById("npwpInput").value = "";
                        updateSubmitButton();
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
                });
            }
        }
    } catch (error) {
        console.error("Save error:", error);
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
        });
    }
}
