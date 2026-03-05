// fakturs.js - Faktur list functionality (renamed from invoices.js)
// Delegate to the existing invoices.js to avoid duplication
// fakturs.js - Faktur list functionality
// Migrated from invoices.js with naming updates

// Custom success icon SVG
const CUSTOM_SUCCESS_ICON_SVG = `
<div style="width: 80px; height: 80px; margin: 0 auto;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 100%; height: 100%; color: #10b981;">
        <circle cx="12" cy="12" r="10" stroke-width="2"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
    </svg>
</div>`;

// Custom warning/question icon SVG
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

// Helper function to format API error response
function formatErrorMessage(responseData) {
    if (responseData.errors && responseData.errors.length > 0) {
        const error = responseData.errors[0];
        return {
            title: error.reason || "Error",
            message:
                error.message || responseData.message || "Terjadi kesalahan",
        };
    }

    return {
        title: "Error",
        message: responseData.message || "Terjadi kesalahan",
    };
}

let csrfToken = null;
const meta = document.querySelector('meta[name="csrf-token"]');
if (meta) {
    csrfToken = meta.getAttribute("content");
}

document.addEventListener("DOMContentLoaded", function () {
    initFakturList();
});

function getFileIcon(filePath, mimeType) {
    const lower = (filePath || "").toLowerCase();
    if (mimeType && typeof mimeType === "string") {
        if (mimeType.includes("pdf")) return "📄";
        if (mimeType.includes("excel") || mimeType.includes("spreadsheet"))
            return "📊";
    }
    if (lower.endsWith(".pdf")) return "📄";
    if (lower.endsWith(".xls") || lower.endsWith(".xlsx")) return "📊";
    if (lower.endsWith(".zip") || lower.endsWith(".rar")) return "🗜️";
    return "📎";
}

function changePerPage(perPage) {
    const url = new URL(window.location.href);
    url.searchParams.set("per_page", perPage);
    url.searchParams.delete("page");
    window.location.href = url.toString();
}

function initFakturList() {
    const selectAllCheckbox = document.getElementById("selectAll");
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener("change", function () {
            const checkboxes = document.querySelectorAll(".faktur-checkbox");
            checkboxes.forEach((checkbox) => {
                checkbox.checked = this.checked;
            });
        });
    }

    document.querySelectorAll(".faktur-checkbox").forEach((checkbox) => {
        checkbox.addEventListener("change", function () {
            updateSelectAllState();
        });
    });

    document.querySelectorAll(".btn-approval").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            const status = this.dataset.status;
            quickChangeStatus(id, status, this);
        });
    });

    document.querySelectorAll(".btn-view").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            viewFaktur(id);
        });
    });

    document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            openDeleteModal(id);
        });
    });
}

function updateSelectAllState() {
    const selectAllCheckbox = document.getElementById("selectAll");
    const checkboxes = document.querySelectorAll(".faktur-checkbox");
    const allChecked = Array.from(checkboxes).every((cb) => cb.checked);
    const someChecked = Array.from(checkboxes).some((cb) => cb.checked);

    if (selectAllCheckbox) {
        selectAllCheckbox.checked = allChecked;
        selectAllCheckbox.indeterminate = someChecked && !allChecked;
    }
}

async function quickChangeStatus(id, status, buttonElement) {
    // Determine button color based on status
    let confirmButtonColor;
    if (status === "CREDITED") {
        confirmButtonColor = "#10b981"; // Green
    } else if (status === "UNCREDITED") {
        confirmButtonColor = "#fb923c"; // Orange
    } else if (status === "PENDING") {
        confirmButtonColor = "#6b7280"; // Gray
    } else {
        confirmButtonColor = "#002276"; // Default blue
    }

    const result = await Swal.fire({
        title: "Konfirmasi Perubahan Status",
        html: `Apakah Anda yakin ingin mengubah status menjadi <strong>${status}</strong>?`,
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: confirmButtonColor,
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Ya, Ubah Status",
        cancelButtonText: "Batal",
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
    });

    if (!result.isConfirmed) {
        return;
    }

    Swal.fire({
        title: "Memproses...",
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang mengubah status approval</p>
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

    try {
        const response = await fetch(`/faktur-in/${id}/change-status`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ status }),
        });

        const responseData = await response.json();

        if (responseData.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Status berhasil diperbarui",
                showConfirmButton: false,
                timer: 5000,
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
                    setTimeout(() => {
                        window.location.reload();
                    }, 300);
                },
            });
        } else {
            const errorInfo = formatErrorMessage(responseData);
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: errorInfo.title,
                text: errorInfo.message,
                showConfirmButton: true,
                confirmButtonText: "OK",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "custom-error-icon",
                },
            });
        }
    } catch (error) {
        console.error("Status change error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan saat memproses permintaan",
            showConfirmButton: true,
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "custom-error-icon",
            },
        });
    }
}

async function viewFaktur(id) {
    Swal.fire({
        title: "Memuat Data...",
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang mengambil detail faktur</p>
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

    try {
        const response = await fetch(`/faktur-in/${id}`, {
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        });

        const result = await response.json();
        Swal.close();

        if (result.success) {
            showDetailModal(result.data);
        } else {
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: "Gagal memuat detail faktur",
                showConfirmButton: true,
                confirmButtonText: "OK",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "custom-error-icon",
                },
            });
        }
    } catch (error) {
        console.error("View error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan",
            showConfirmButton: true,
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "custom-error-icon",
            },
        });
    }
}

async function openDeleteModal(id) {
    const result = await Swal.fire({
        title: "Hapus Faktur",
        html: 'Apakah Anda yakin ingin menghapus faktur ini?<br><small style="color: #6b7280;">Tindakan ini tidak dapat dibatalkan</small>',
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Ya, Hapus",
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button btn-danger",
            cancelButton: "animated-button",
            icon: "swal2-icon-custom",
        },
    });

    if (result.isConfirmed) {
        confirmDelete(id);
    }
}

function closeDeleteModal() {
    document.getElementById("deleteModal").classList.add("hidden");
}

async function confirmDelete(id) {
    Swal.fire({
        title: "Menghapus...",
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang menghapus faktur</p>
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

    try {
        const response = await fetch(`/faktur-in/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            credentials: "same-origin",
        });

        const contentType = response.headers.get("Content-Type") || "";
        let result;
        if (contentType.includes("application/json")) {
            result = await response.json();
        } else {
            const text = await response.text();
            result = { success: response.ok, message: text };
        }

        if (result.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Faktur berhasil dihapus",
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                customClass: {
                    popup: "animated-popup",
                    icon: "swal2-icon-custom",
                },
                willClose: () => {
                    setTimeout(() => {
                        window.location.reload();
                    }, 300);
                },
            });
        } else {
            if (response.status === 419) {
                return Swal.fire({
                    iconHtml: CUSTOM_ERROR_ICON_SVG,
                    title: "Sesi Berakhir",
                    text: "Sesi Anda telah berakhir atau token CSRF tidak valid. Silakan refresh halaman dan coba lagi.",
                    showConfirmButton: true,
                    confirmButtonText: "OK",
                    confirmButtonColor: "#ef4444",
                    customClass: {
                        popup: "animated-popup",
                        confirmButton: "animated-button",
                        icon: "custom-error-icon",
                    },
                });
            }
            const errorInfo = formatErrorMessage(result);
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: errorInfo.title,
                text: errorInfo.message,
                showConfirmButton: true,
                confirmButtonText: "OK",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "custom-error-icon",
                },
            });
        }
    } catch (error) {
        console.error("Delete error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan",
            showConfirmButton: true,
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "custom-error-icon",
            },
        });
    }
}
function closeStatusModal() {
    const modal = document.getElementById("statusModal");
    if (modal) modal.classList.add("hidden");
}

async function submitStatusChange() {
    const idInput = document.getElementById("statusFakturId");
    const selected = document.querySelector(
        '#statusModal input[name="status"]:checked',
    );

    if (!idInput || !idInput.value) {
        Swal.fire({
            iconHtml: CUSTOM_WARNING_ICON_SVG,
            title: "ID Faktur kosong",
            text: "Tidak ada faktur yang dipilih",
            customClass: {
                popup: "animated-popup",
                icon: "swal2-icon-custom",
            },
        });
        return;
    }

    if (!selected) {
        Swal.fire({
            iconHtml: CUSTOM_WARNING_ICON_SVG,
            title: "Pilih status",
            text: "Silakan pilih status baru",
            customClass: {
                popup: "animated-popup",
                icon: "swal2-icon-custom",
            },
        });
        return;
    }

    const id = idInput.value;
    const status = selected.value;
    await quickChangeStatus(id, status);
    closeStatusModal();
}

function showDetailModal(data, options = {}) {
    const disableEdit = options.disableEdit || false;
    // Use database values only (no OCR vs Coretax comparison)
    const scoreRaw = data.score || 0;
    const scoreValue =
        typeof scoreRaw === "string"
            ? parseInt(scoreRaw.split("/")[0])
            : parseInt(scoreRaw || 0);
    const isPerfectScore = scoreValue === 7;

    // Data hasil simpan di DB
    const fakturResult = {
        NomorFaktur: data.nomor_faktur,
        TanggalFaktur: data.tanggal_faktur,
        NpwpPenjual: data.npwp_penjual,
        NpwpPembeli: data.npwp_pembeli,
        HargaJual: data.harga_jual,
        DPP: data.dpp,
        PPN: data.ppn,
    };

    // Data hasil validasi (OCR vs PJAP/Coretax)
    const mismatchedFields = Array.isArray(data.mismatched_fields)
        ? data.mismatched_fields
        : [];
    const hasMismatch = mismatchedFields.length > 0;
    const ocrResult = data.ocr_result || null;
    const pjapResult = data.pjap_result || null;

    const rawFilePath = data.file_path || null;
    const fileName = data.file_name || null;
    const fileMime = data.file_mime || null;
    const fileSize = data.file_size || null;
    let imageUrl = null;
    let isImageFile = false;

    if (rawFilePath) {
        // Check if file is an image
        if (fileMime && typeof fileMime === "string") {
            isImageFile = fileMime.startsWith("image/");
        } else if (typeof rawFilePath === "string") {
            const lower = rawFilePath.toLowerCase();
            isImageFile = [".jpg", ".jpeg", ".png", ".gif", ".webp"].some(
                (ext) => lower.endsWith(ext),
            );
        }

        if (isImageFile) {
            if (
                typeof rawFilePath === "string" &&
                (rawFilePath.startsWith("http://") ||
                    rawFilePath.startsWith("https://") ||
                    rawFilePath.startsWith("/"))
            ) {
                // Sudah berupa URL absolut atau path web
                imageUrl = rawFilePath;
            } else {
                // Asumsikan path di storage Laravel (storage:link)
                imageUrl = `/storage/${rawFilePath}`;
            }
        }
    }

    // Generate file block dengan tampilan visual untuk semua tipe file
    const fileBlockHtml = (() => {
        if (!rawFilePath) {
            // No file at all
            return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; border-radius: 12px; padding: 1.5rem; background: #f9fafb; color: #9ca3af; text-align: center; border: 1px dashed #e5e7eb;">
                    <span style="font-size: 0.875rem;">Belum ada file yang terhubung</span>
                </div>
            </div>`;
        }

        let fileUrl = rawFilePath;

        // Jika path bukan URL absolut, gunakan endpoint preview backend
        if (
            typeof rawFilePath === "string" &&
            (rawFilePath.startsWith("http://") ||
                rawFilePath.startsWith("https://"))
        ) {
            fileUrl = rawFilePath;
        } else if (data.id) {
            fileUrl = `/faktur-in/${data.id}/file`;
        } else if (
            typeof rawFilePath === "string" &&
            !rawFilePath.startsWith("/")
        ) {
            // Fallback lama ke storage publik jika id tidak tersedia
            fileUrl = `/storage/${rawFilePath}`;
        }

        // Cek tipe file
        const lower = rawFilePath.toLowerCase();
        const isPdf = lower.endsWith(".pdf");
        const isImage = isImageFile;

        if (isImage) {
            // Show actual image
            return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); background: #f9fafb;">
                    <img src="${fileUrl}" alt="Faktur Upload" style="max-height: 550px; width:100%; object-fit: contain; background: #ffffff;" />
                </div>
            </div>`;
        } else if (isPdf) {
            // Show PDF preview (rapih tanpa toolbar bawaan)
            const pdfUrl = `${fileUrl}#toolbar=0&navpanes=0&scrollbar=0&view=FitH`;
            return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; height: 520px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); background: #ffffff; border: 1px solid #e5e7eb;">
                    <embed src="${pdfUrl}" type="application/pdf" style="width:100%; height:100%; display:block; border:none; background:#ffffff;" />
                </div>
            </div>`;
        } else {
            // Other file types - try to display if possible, else show download option
            return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; border-radius: 12px; padding: 1.5rem; background: #f3f4f6; color: #4b5563; text-align: center; border: 1px solid #d1d5db;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">${getFileIcon(rawFilePath, fileMime)}</div>
                    <div style="font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">${fileName || rawFilePath.split("/").pop()}</div>
                    <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.75rem;">Tipe file tidak dapat ditampilkan preview</div>
                </div>
            </div>`;
        }
    })();

    function formatCurrencyLocal(value) {
        return "Rp " + parseInt(value || 0).toLocaleString("id-ID");
    }

    function formatDateLocal(value) {
        if (!value) return "-";
        // Support both YYYY-MM-DD and ISO strings
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return value;
        const day = String(date.getDate()).padStart(2, "0");
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }

    function generateFakturRows(result) {
        const fields = [
            { key: "NomorFaktur", label: "Nomor Faktur" },
            { key: "TanggalFaktur", label: "Date", isDate: true },
            { key: "NpwpPenjual", label: "Seller NPWP" },
            { key: "NpwpPembeli", label: "Buyer NPWP" },
            { key: "HargaJual", label: "Total", isCurrency: true },
            { key: "DPP", label: "DPP", isCurrency: true },
            { key: "PPN", label: "PPN", isCurrency: true },
        ];

        return fields
            .map((field) => {
                let value = result[field.key] || "-";
                if (field.isCurrency) {
                    value = formatCurrencyLocal(result[field.key]);
                } else if (field.isDate) {
                    value = formatDateLocal(result[field.key]);
                }
                return `
                <div class="data-row data-match">
                    <span class="data-label">${field.label}:</span>
                    <span class="data-value">${value}</span>
                </div>
            `;
            })
            .join("");
    }

    // Mengikuti logika generateDataRows di upload.js
    function generateComparisonRows(result, mismatched, allMatch) {
        const fields = [
            { key: "NomorFaktur", label: "Nomor Faktur" },
            { key: "TanggalFaktur", label: "Date" },
            { key: "NpwpPenjual", label: "Seller NPWP" },
            { key: "NpwpPembeli", label: "Buyer NPWP" },
            { key: "HargaJual", label: "Total", isCurrency: true },
            { key: "DPP", label: "DPP", isCurrency: true },
            { key: "PPN", label: "PPN", isCurrency: true },
        ];

        const source = result || {};

        return fields
            .map((field) => {
                const isMatch = allMatch || !mismatched.includes(field.key);
                const cssClass = isMatch ? "data-match" : "data-mismatch";
                const rawValue = source[field.key];
                const value = field.isCurrency
                    ? formatCurrencyLocal(rawValue || 0)
                    : rawValue || "-";

                return `
                <div class="data-row ${cssClass}">
                    <span class="data-label">${field.label}:</span>
                    <span class="data-value">${value}</span>
                </div>
            `;
            })
            .join("");
    }

    // Gunakan status yang sudah diperbarui di DB untuk tampilan header.
    // Prioritas: status_faktur (hasil approval) lalu status_faktur_coretax, lalu PENDING.
    const statusCoretaxRaw =
        (data.status_faktur && data.status_faktur.toString()) ||
        (data.status_faktur_coretax && data.status_faktur_coretax.toString()) ||
        "PENDING";

    const statusCoretax = statusCoretaxRaw.toUpperCase();

    // Mapping tampilan: INVALID selalu ditampilkan sebagai PENDING
    const displayStatusCoretax =
        statusCoretax === "INVALID" ? "PENDING" : statusCoretax;

    const statusCoretaxClass =
        displayStatusCoretax === "CREDITED"
            ? "status-credited"
            : displayStatusCoretax === "UNCREDITED"
              ? "status-uncredited"
              : "status-pending";

    const headerHtml = isPerfectScore
        ? `
        <div class="result-success">
            <button type="button" class="detail-close-btn" onclick="Swal.close()">
                <div style="width: 20px; height: 20px;">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                        <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <line x1="6" y1="18" x2="18" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
            </button>
            <div class="result-icon result-icon-success">
                <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" fill="#10b981"/>
                    <path fill="none" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-16"/>
                </svg>
            </div>
            <h3 class="result-title">Detail Faktur</h3>
            <div class="result-score">
                <span class="score-label">Skor Kecocokan:</span>
                <span class="score-value score-perfect">${data.score || "N/A"}</span>
            </div>
            <div class="result-info" style="margin-top: 1rem; padding: 0.75rem; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #002276;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="color: #374151; font-weight: 500;">Status Coretax:</span>
                    <span class="status-badge ${statusCoretaxClass}" style="min-width: 115px; justify-content: center;">${displayStatusCoretax}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #374151; font-weight: 500;">Nama Penjual:</span>
                    <span style="color: #1f2937; font-weight: 600;">${data.nama_penjual || data.seller_name || "N/A"}</span>
                </div>
            </div>
        </div>
        `
        : `
        <div class="result-invalid">
            <button type="button" class="detail-close-btn" id="closeDetailIcon">✕</button>
            <div class="result-icon result-icon-warning">
                <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#f59e0b" d="M26 0L0 48h52L26 0z"/>
                    <path fill="#ffffff" d="M26 18c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2s2-.9 2-2V20c0-1.1-.9-2-2-2zm0 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                </svg>
            </div>
            <h3 class="result-title">Detail Faktur</h3>
            <div class="result-score">
                <span class="score-label">Skor Kecocokan:</span>
                <span class="score-value score-partial">${data.score || "N/A"}</span>
            </div>
            <div class="result-info" style="margin-top: 1rem; padding: 0.75rem; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="color: #374151; font-weight: 500;">Status Coretax:</span>
                    <span class="status-badge ${statusCoretaxClass}" style="min-width: 115px; justify-content: center;">${displayStatusCoretax}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #374151; font-weight: 500;">Nama Penjual:</span>
                    <span style="color: #1f2937; font-weight: 600;">${data.nama_penjual || data.seller_name || "N/A"}</span>
                </div>
            </div>
        </div>
        `;

    const contentHtml =
        hasMismatch && ocrResult && pjapResult
            ? `
        <div>
            <div class="result-comparison">
                <div class="comparison-column">
                    <h4 class="comparison-title">OCR Result</h4>
                    <div class="comparison-data">
                        ${generateComparisonRows(ocrResult, mismatchedFields, false)}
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
                        ${generateComparisonRows(pjapResult, mismatchedFields, false)}
                    </div>
                </div>
            </div>
        </div>
    `
            : `
        <div>
            <div class="comparison-data">${generateFakturRows(fakturResult)}</div>
        </div>
    `;

    const contentTitle =
        hasMismatch && ocrResult && pjapResult
            ? "Compare Data Faktur"
            : "Data Faktur";

    const canEdit = !disableEdit && !!pjapResult;

    const footerButtonsHtml = canEdit
        ? `
            <button type="button" class="btn btn-primary detail-footer-btn" id="editFakturBtn">
                Edit Faktur
            </button>
            <button type="button" class="btn btn-outline detail-footer-btn" id="closeDetailBtn">
                Tutup
            </button>
        `
        : `
            <button type="button" class="btn btn-outline detail-footer-btn" id="closeDetailBtn">
                Tutup
            </button>
        `;

    const html = `
        <div style="max-height:80vh; overflow-y:auto; padding-right:10px;">
            ${headerHtml}
            <table style="width:100%; margin-top:16px; border-collapse:separate; border-spacing:16px 0;">
                <tr>
                    <td style="width:50%; vertical-align:top; padding:0;">
                        <h4 class="comparison-title" style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">File Faktur (Upload Awal)</h4>
                        <div style="border:1px solid #e5e7eb; border-radius:8px; padding:6px; background:#f9fafb;">
                            ${fileBlockHtml}
                        </div>
                    </td>
                    <td style="width:50%; vertical-align:top; padding:0;">
                        <h4 class="comparison-title" style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">${contentTitle}</h4>
                        <div style="border:1px solid #e5e7eb; border-radius:8px; padding:10px; overflow-y:auto;">
                            ${contentHtml}
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="detail-footer" style="margin-top:0.75rem; display:flex; justify-content:flex-end; gap:0.5rem;">
            ${footerButtonsHtml}
        </div>
    `;

    Swal.fire({
        title: "",
        html: html,
        position: "center",
        width: "90vw",
        showConfirmButton: false,
        showCloseButton: false,
        backdrop: true,
        allowOutsideClick: false,
        allowEscapeKey: true,
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            htmlContainer: "text-left",
        },
        didOpen: () => {
            const popup = Swal.getPopup();
            if (popup) {
                popup.style.marginTop = "0";
                popup.style.transform = "translateY(0)";
            }

            const handleCloseAndRefresh = () => {
                Swal.close();
                // Beri sedikit delay agar animasi close selesai sebelum reload
                setTimeout(() => {
                    window.location.reload();
                }, 150);
            };

            const closeBtn = document.getElementById("closeDetailBtn");
            if (closeBtn) {
                closeBtn.addEventListener("click", handleCloseAndRefresh);
            }

            const closeIcon = document.getElementById("closeDetailIcon");
            if (closeIcon) {
                closeIcon.addEventListener("click", handleCloseAndRefresh);
            }

            const editBtn = document.getElementById("editFakturBtn");
            if (editBtn) {
                editBtn.addEventListener("click", () => {
                    Swal.close();
                    openEditFakturModal(data);
                });
            }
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
    function openEditFakturModal(data) {
        const ocrResult = data.ocr_result || {};
        const pjapResult = data.pjap_result || {};

        const formatDateDisplay = (value) => {
            if (!value) return "";
            if (value.includes("/")) return value;
            const parts = value.split("-");
            if (parts.length === 3) {
                return `${parts[2].padStart(2, "0")}/${parts[1].padStart(2, "0")}/${parts[0]}`;
            }
            return value;
        };

        const placeholders = {
            NomorFaktur: ocrResult.NomorFaktur || data.nomor_faktur || "",
            TanggalFaktur:
                ocrResult.TanggalFaktur ||
                formatDateDisplay(data.tanggal_faktur || ""),
            NpwpPenjual: ocrResult.NpwpPenjual || data.npwp_penjual || "",
            NpwpPembeli: ocrResult.NpwpPembeli || data.npwp_pembeli || "",
            HargaJual: ocrResult.HargaJual || data.harga_jual || "",
            DPP: ocrResult.DPP || data.dpp || "",
            PPN: ocrResult.PPN || data.ppn || "",
        };

        const fileSectionHtml = (() => {
            const rawFilePath = data.file_path || null;
            const fileName = data.file_name || null;
            const fileMime = data.file_mime || null;
            let isImageFile = false;
            let fileUrl = rawFilePath;

            if (!rawFilePath) {
                return `
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <div style="width: 100%; border-radius: 12px; padding: 1.5rem; background: #f9fafb; color: #9ca3af; text-align: center; border: 1px dashed #e5e7eb;">
                        <span style="font-size: 0.875rem;">Belum ada file yang terhubung</span>
                    </div>
                </div>`;
            }

            if (fileMime && typeof fileMime === "string") {
                isImageFile = fileMime.startsWith("image/");
            } else if (typeof rawFilePath === "string") {
                const lower = rawFilePath.toLowerCase();
                isImageFile = [".jpg", ".jpeg", ".png", ".gif", ".webp"].some(
                    (ext) => lower.endsWith(ext),
                );
            }

            if (
                typeof rawFilePath === "string" &&
                (rawFilePath.startsWith("http://") ||
                    rawFilePath.startsWith("https://") ||
                    rawFilePath.startsWith("/"))
            ) {
                fileUrl = rawFilePath;
            } else if (data.id) {
                fileUrl = `/faktur-in/${data.id}/file`;
            } else if (
                typeof rawFilePath === "string" &&
                !rawFilePath.startsWith("/")
            ) {
                fileUrl = `/storage/${rawFilePath}`;
            }

            const lower = rawFilePath.toLowerCase();
            const isPdf = lower.endsWith(".pdf");

            if (isImageFile) {
                return `
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <div style="width: 100%; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); background: #f9fafb;">
                        <img src="${fileUrl}" alt="Faktur Upload" style="max-height: 600px; width:100%; object-fit: contain; background: #ffffff;" />
                    </div>
                </div>`;
            }

            if (isPdf) {
                const pdfUrl = `${fileUrl}#toolbar=0&navpanes=0&scrollbar=0&view=FitH`;
                return `
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <div style="width: 100%; height: 520px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1); background: #ffffff; border: 1px solid #e5e7eb;">
                        <embed src="${pdfUrl}" type="application/pdf" style="width:100%; height:100%; display:block; border:none; background:#ffffff;" />
                    </div>
                </div>`;
            }

            return `
            <div style="display: flex; flex-direction: column; align-items: center;">
                <div style="width: 100%; border-radius: 12px; padding: 1.5rem; background: #f3f4f6; color: #4b5563; text-align: center; border: 1px solid #d1d5db;">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">${getFileIcon(
                        rawFilePath,
                        fileMime,
                    )}</div>
                    <div style="font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">${
                        fileName || rawFilePath.split("/").pop()
                    }</div>
                    <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.75rem;">Tipe file tidak dapat ditampilkan preview</div>
                </div>
            </div>`;
        })();

        const generatePjapRows = () => {
            const fields = [
                { key: "NomorFaktur", label: "Nomor Faktur" },
                { key: "TanggalFaktur", label: "Date" },
                { key: "NpwpPenjual", label: "Seller NPWP" },
                { key: "NpwpPembeli", label: "Buyer NPWP" },
                { key: "HargaJual", label: "Total" },
                { key: "DPP", label: "DPP" },
                { key: "PPN", label: "PPN" },
            ];

            return fields
                .map((field) => {
                    const value = pjapResult[field.key] ?? "-";
                    return `
                    <div class="data-row data-match">
                        <span class="data-label">${field.label}:</span>
                        <span class="data-value">${value}</span>
                    </div>
                `;
                })
                .join("");
        };

        const html = `
            <div style="max-height:80vh; overflow-y:auto; padding-right:10px;">
                <div class="result-invalid">
                    <button type="button" class="detail-close-btn" id="editCloseIcon">✕</button>
                    <div class="result-icon result-icon-warning">
                        <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#3b82f6" d="M26 0L0 48h52L26 0z"/>
                            <path fill="#ffffff" d="M26 18c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2s2-.9 2-2V20c0-1.1-.9-2-2-2zm0 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="result-title">Edit Data Faktur</h3>
                    <p style="margin-top:0.5rem; color:#4b5563; font-size:0.9rem;">Perbarui data OCR lalu lakukan compare ulang dengan data Coretax.</p>
                </div>

                <table style="width:100%; margin-top:16px; border-collapse:separate; border-spacing:16px 0;">
                    <tr>
                        <td style="width:35%; vertical-align:top; padding:0;">
                            <h4 class="comparison-title" style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">File Faktur (Upload Awal)</h4>
                            <div style="border:1px solid #e5e7eb; border-radius:8px; padding:6px; background:#f9fafb;">
                                ${fileSectionHtml}
                            </div>
                        </td>
                        <td style="width:65%; vertical-align:top; padding:0;">
                            <h4 class="comparison-title" style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">Edit OCR Result vs Coretax</h4>
                            <div style="border:1px solid #e5e7eb; border-radius:8px; padding:12px; overflow-y:auto; max-height:480px;">
                                <div class="result-comparison edit-ocr-comparison" style="gap:1rem; align-items:stretch;">
                                    <div class="comparison-column" style="flex:1;">
                                        <h4 class="comparison-title" style="margin-bottom:8px; font-weight:600; font-size:0.875rem; color:#374151; text-align:center; padding-bottom:6px; border-bottom:1px solid #e5e7eb;">OCR Result (Edit)</h4>
                                        <div class="comparison-data">
                                            <div class="data-row">
                                                <span class="data-label">Nomor Faktur:</span>
                                                <input type="text" id="editNomorFaktur" class="edit-ocr-input" placeholder="${placeholders.NomorFaktur}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">Date:</span>
                                                <input type="text" id="editTanggalFaktur" class="edit-ocr-input" placeholder="${placeholders.TanggalFaktur}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">Seller NPWP:</span>
                                                <input type="text" id="editNpwpPenjual" class="edit-ocr-input" placeholder="${placeholders.NpwpPenjual}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">Buyer NPWP:</span>
                                                <input type="text" id="editNpwpPembeli" class="edit-ocr-input" placeholder="${placeholders.NpwpPembeli}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">Total:</span>
                                                <input type="text" id="editHargaJual" class="edit-ocr-input" placeholder="${placeholders.HargaJual}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">DPP:</span>
                                                <input type="text" id="editDPP" class="edit-ocr-input" placeholder="${placeholders.DPP}" />
                                            </div>
                                            <div class="data-row">
                                                <span class="data-label">PPN:</span>
                                                <input type="text" id="editPPN" class="edit-ocr-input" placeholder="${placeholders.PPN}" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="comparison-divider" style="align-self:center;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:24px; height:24px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </div>

                                    <div class="comparison-column" style="flex:1;">
                                        <h4 class="comparison-title" style="margin-bottom:8px; font-weight:600; font-size:0.875rem; color:#047857; text-align:center; padding-bottom:6px; border-bottom:1px solid #a7f3d0;">Coretax Result (Read Only)</h4>
                                        <div class="comparison-data">
                                            ${generatePjapRows()}
                                        </div>
                                    </div>
                                </div>

                                <p id="editErrorMsg" style="margin-top:0.75rem; color:#b91c1c; font-size:0.85rem; display:none;"></p>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="detail-footer" style="margin-top:0.75rem; display:flex; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
                <div></div>
                <div style="display:flex; gap:0.5rem;">
                    <button type="button" class="btn btn-green detail-footer-btn" id="btnUpdateSave" disabled>
                        Update & Simpan
                    </button>
                    <button type="button" class="btn btn-success detail-footer-btn" id="btnUsePjapSave">
                        Use Data Coretax & Simpan
                    </button>
                    <button type="button" class="btn btn-outline detail-footer-btn" id="btnCancelEdit">
                        Batal
                    </button>
                </div>
            </div>
        `;

        Swal.fire({
            title: "",
            html: html,
            position: "center",
            width: "90vw",
            showConfirmButton: false,
            showCloseButton: false,
            backdrop: true,
            allowOutsideClick: false,
            allowEscapeKey: true,
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                htmlContainer: "text-left",
            },
            didOpen: () => {
                const popup = Swal.getPopup();
                if (popup) {
                    popup.style.marginTop = "0";
                    popup.style.transform = "translateY(0)";
                }

                const closeIcon = document.getElementById("editCloseIcon");
                if (closeIcon) {
                    closeIcon.addEventListener("click", () => {
                        Swal.close();
                        showDetailModal(data);
                    });
                }

                const cancelBtn = document.getElementById("btnCancelEdit");
                if (cancelBtn) {
                    cancelBtn.addEventListener("click", () => {
                        Swal.close();
                        showDetailModal(data);
                    });
                }

                const inputIds = [
                    "editNomorFaktur",
                    "editTanggalFaktur",
                    "editNpwpPenjual",
                    "editNpwpPembeli",
                    "editHargaJual",
                    "editDPP",
                    "editPPN",
                ];
                const inputs = inputIds
                    .map((id) => document.getElementById(id))
                    .filter((el) => el);
                const updateBtn = document.getElementById("btnUpdateSave");
                const usePjapBtn = document.getElementById("btnUsePjapSave");
                const errorMsg = document.getElementById("editErrorMsg");

                const isValidDate = (value) => {
                    if (!/^\d{2}\/\d{2}\/\d{4}$/.test(value)) return false;
                    const [d, m, y] = value
                        .split("/")
                        .map((v) => parseInt(v, 10));
                    const date = new Date(y, m - 1, d);
                    return (
                        date.getFullYear() === y &&
                        date.getMonth() === m - 1 &&
                        date.getDate() === d
                    );
                };

                const validateInputs = () => {
                    if (!updateBtn) return;

                    if (errorMsg) {
                        errorMsg.style.display = "none";
                        errorMsg.textContent = "";
                    }

                    const values = {};
                    let hasAnyValue = false;

                    for (const input of inputs) {
                        const raw = input.value.trim();
                        if (raw) {
                            hasAnyValue = true;
                        }
                        values[input.id] = raw;
                    }

                    // Jika belum ada yang diisi, tombol tetap disable tanpa error message
                    if (!hasAnyValue) {
                        updateBtn.disabled = true;
                        return;
                    }

                    // Validasi tanggal hanya jika diisi
                    if (
                        values.editTanggalFaktur &&
                        !isValidDate(values.editTanggalFaktur)
                    ) {
                        updateBtn.disabled = true;
                        if (errorMsg) {
                            errorMsg.textContent =
                                "Format tanggal wajib DD/MM/YYYY (contoh: 01/08/2025).";
                            errorMsg.style.display = "block";
                        }
                        return;
                    }

                    // Validasi NPWP jika diisi
                    if (
                        values.editNpwpPenjual &&
                        (!/^\d+$/.test(values.editNpwpPenjual) ||
                            values.editNpwpPenjual.length < 10)
                    ) {
                        updateBtn.disabled = true;
                        if (errorMsg) {
                            errorMsg.textContent =
                                "NPWP Penjual harus angka minimal 10 digit.";
                            errorMsg.style.display = "block";
                        }
                        return;
                    }

                    if (
                        values.editNpwpPembeli &&
                        (!/^\d+$/.test(values.editNpwpPembeli) ||
                            values.editNpwpPembeli.length < 10)
                    ) {
                        updateBtn.disabled = true;
                        if (errorMsg) {
                            errorMsg.textContent =
                                "NPWP Pembeli harus angka minimal 10 digit.";
                            errorMsg.style.display = "block";
                        }
                        return;
                    }

                    // Validasi nominal jika diisi
                    const numericIds = ["editHargaJual", "editDPP", "editPPN"];
                    for (const nid of numericIds) {
                        if (values[nid] && !/^\d+$/.test(values[nid])) {
                            updateBtn.disabled = true;
                            if (errorMsg) {
                                errorMsg.textContent =
                                    "Nominal hanya boleh berisi angka.";
                                errorMsg.style.display = "block";
                            }
                            return;
                        }
                    }

                    updateBtn.disabled = false;
                };

                inputs.forEach((input) => {
                    input.addEventListener("input", () => {
                        // Untuk nominal, hanya izinkan angka
                        if (
                            ["editHargaJual", "editDPP", "editPPN"].includes(
                                input.id,
                            )
                        ) {
                            input.value = input.value.replace(/[^0-9]/g, "");
                        }
                        if (
                            ["editNpwpPenjual", "editNpwpPembeli"].includes(
                                input.id,
                            )
                        ) {
                            input.value = input.value.replace(/[^0-9]/g, "");
                        }
                        validateInputs();
                    });
                });

                const buildOcrPayload = () => {
                    // Hanya kirim field yang benar-benar diisi user,
                    // supaya field lain tetap pakai nilai database di backend.
                    const mapping = {
                        NomorFaktur: "editNomorFaktur",
                        TanggalFaktur: "editTanggalFaktur",
                        NpwpPenjual: "editNpwpPenjual",
                        NpwpPembeli: "editNpwpPembeli",
                        HargaJual: "editHargaJual",
                        DPP: "editDPP",
                        PPN: "editPPN",
                    };

                    const numericKeys = ["HargaJual", "DPP", "PPN"];
                    const payload = {};

                    Object.entries(mapping).forEach(([key, id]) => {
                        const el = document.getElementById(id);
                        if (!el) return;
                        const raw = el.value.trim();
                        if (!raw) return; // kosong: jangan kirim, biar backend pakai nilai lama

                        if (numericKeys.includes(key)) {
                            payload[key] = parseInt(raw, 10);
                        } else {
                            payload[key] = raw;
                        }
                    });

                    return payload;
                };

                const submitRecompare = async (mode) => {
                    try {
                        const payload = { mode };
                        if (mode === "manual") {
                            if (updateBtn && updateBtn.disabled) {
                                return;
                            }
                            payload.ocr_result = buildOcrPayload();
                        }

                        Swal.fire({
                            title: "Memproses...",
                            html: `
                                <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Mengirim data</p>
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

                        const response = await fetch(
                            `/faktur-in/${data.id}/recompare`,
                            {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": csrfToken,
                                },
                                body: JSON.stringify(payload),
                            },
                        );

                        const result = await response.json();
                        Swal.close();

                        if (!result.success) {
                            const errorInfo = formatErrorMessage(result);
                            Swal.fire({
                                iconHtml: CUSTOM_ERROR_ICON_SVG,
                                title: errorInfo.title,
                                text: errorInfo.message,
                                confirmButtonColor: "#ef4444",
                                customClass: {
                                    popup: "animated-popup",
                                    confirmButton: "animated-button",
                                    icon: "custom-error-icon",
                                },
                            });
                            return;
                        }

                        // Tampilkan kembali tampilan detail read-only tanpa tombol Edit
                        showDetailModal(result.data, { disableEdit: true });
                    } catch (error) {
                        console.error("Re-compare error:", error);
                        Swal.fire({
                            iconHtml: CUSTOM_ERROR_ICON_SVG,
                            title: "Error!",
                            text: "Terjadi kesalahan saat menghubungi server",
                            confirmButtonColor: "#ef4444",
                            customClass: {
                                popup: "animated-popup",
                                confirmButton: "animated-button",
                                icon: "custom-error-icon",
                            },
                        });
                    }
                };

                if (updateBtn) {
                    updateBtn.addEventListener("click", () => {
                        if (!updateBtn.disabled) {
                            submitRecompare("manual");
                        }
                    });
                }

                if (usePjapBtn) {
                    usePjapBtn.addEventListener("click", () => {
                        submitRecompare("pjap");
                    });
                }

                validateInputs();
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
