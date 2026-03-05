// vendor.js - Vendor Management CRUD functionality via N8N webhooks

// Custom icon SVGs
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

const LOADING_HTML = `
    <div class="custom-loader-container">
        <svg class="pl" width="240" height="240" viewBox="0 0 240 240">
            <circle class="pl__ring pl__ring--a" cx="120" cy="120" r="105" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 660" stroke-dashoffset="-330" stroke-linecap="round"></circle>
            <circle class="pl__ring pl__ring--b" cx="120" cy="120" r="35" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 220" stroke-dashoffset="-110" stroke-linecap="round"></circle>
            <circle class="pl__ring pl__ring--c" cx="85" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
            <circle class="pl__ring pl__ring--d" cx="155" cy="120" r="70" fill="none" stroke="#000" stroke-width="20" stroke-dasharray="0 440" stroke-linecap="round"></circle>
        </svg>
    </div>`;

// CSRF token
let csrfToken = null;
const meta = document.querySelector('meta[name="csrf-token"]');
if (meta) {
    csrfToken = meta.getAttribute("content");
}

// Routes
const VENDOR_ROUTES = {
    store: "/admin/vendors",
    update: "/admin/vendors",
    destroy: "/admin/vendors",
    changeStatus: "/admin/vendors/change-status",
};

// =============================================
// MODAL HELPERS
// =============================================
function openVendorModal(type) {
    const id = type === "add" ? "addVendorModal" : "editVendorModal";
    const modal = document.getElementById(id);
    if (!modal) return;
    document.body.style.overflow = "hidden";
    modal.classList.add("active");
    // Focus first input
    setTimeout(() => {
        const firstInput = modal.querySelector("input:not([readonly])");
        if (firstInput) firstInput.focus();
    }, 300);
}

function closeVendorModal(type) {
    const id = type === "add" ? "addVendorModal" : "editVendorModal";
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove("active");
    document.body.style.overflow = "";
}

function resetAddForm() {
    const form = document.getElementById("addVendorForm");
    if (form) form.reset();
    document.getElementById("add_kd_negara").value = "IDN";
    document.getElementById("add_is_active").value = "true";
    clearError("add_vendor_name");
}

function clearError(fieldId) {
    const errorEl = document.getElementById(fieldId + "_error");
    if (errorEl) errorEl.textContent = "";
}

function showFieldError(fieldId, message) {
    const errorEl = document.getElementById(fieldId + "_error");
    if (errorEl) errorEl.textContent = message;
}

function escapeHtml(str) {
    if (!str) return "";
    return str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function isActiveCheck(val) {
    if (val === undefined || val === null) return true;
    const s = String(val).toLowerCase().trim();
    return s === "true" || s === "1" || s === "active";
}

/**
 * Show loading spinner via SweetAlert2
 */
function showLoading(title, message) {
    Swal.fire({
        title: title,
        html: `<p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">${message}</p>${LOADING_HTML}`,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        customClass: { popup: "animated-popup" },
    });
}

// =============================================
// INIT (Event Listeners)
// =============================================
document.addEventListener("DOMContentLoaded", function () {
    // Add vendor button(s)
    const btnAdd = document.getElementById("btnAddVendor");
    if (btnAdd) {
        btnAdd.addEventListener("click", function () {
            resetAddForm();
            openVendorModal("add");
        });
    }
    const btnAddEmpty = document.getElementById("btnAddVendorEmpty");
    if (btnAddEmpty) {
        btnAddEmpty.addEventListener("click", function () {
            resetAddForm();
            openVendorModal("add");
        });
    }

    // Submit add
    const btnSubmitAdd = document.getElementById("btnSubmitAddVendor");
    if (btnSubmitAdd) {
        btnSubmitAdd.addEventListener("click", handleAddVendor);
    }

    // Submit edit
    const btnSubmitEdit = document.getElementById("btnSubmitEditVendor");
    if (btnSubmitEdit) {
        btnSubmitEdit.addEventListener("click", handleEditVendor);
    }

    // Edit buttons
    document.querySelectorAll(".btn-edit").forEach((btn) => {
        btn.addEventListener("click", function () {
            const vendor = JSON.parse(this.getAttribute("data-vendor"));
            populateEditForm(vendor);
            openVendorModal("edit");
        });
    });

    // Delete buttons
    document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.addEventListener("click", function () {
            const vendorName = this.getAttribute("data-vendor-name");
            openDeleteVendorModal(vendorName);
        });
    });

    // Change status buttons
    document.querySelectorAll(".btn-change-status").forEach((btn) => {
        btn.addEventListener("click", function () {
            const vendor = JSON.parse(this.getAttribute("data-vendor"));
            const newStatus = this.getAttribute("data-new-status");
            changeVendorStatus(vendor, newStatus);
        });
    });

    // Close on Escape
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeVendorModal("add");
            closeVendorModal("edit");
        }
    });
});

// =============================================
// ADD VENDOR
// =============================================
function getAddFormData() {
    return {
        vendor_name:
            document.getElementById("add_vendor_name")?.value?.trim() || "",
        npwp: document.getElementById("add_npwp")?.value?.trim() || "",
        email: document.getElementById("add_email")?.value?.trim() || "",
        alamat: document.getElementById("add_alamat")?.value?.trim() || "",
        tku: document.getElementById("add_tku")?.value?.trim() || "",
        kd_negara:
            document.getElementById("add_kd_negara")?.value?.trim() || "IDN",
        is_active: document.getElementById("add_is_active")?.value || "true",
    };
}

async function handleAddVendor() {
    clearError("add_vendor_name");
    const data = getAddFormData();
    if (!data.vendor_name) {
        showFieldError("add_vendor_name", "Nama vendor wajib diisi");
        document.getElementById("add_vendor_name")?.focus();
        return;
    }
    closeVendorModal("add");
    await submitAddVendor(data);
}

async function submitAddVendor(data) {
    showLoading("Menambahkan Vendor...", "Sedang menyimpan data vendor baru");

    try {
        const response = await fetch(VENDOR_ROUTES.store, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify(data),
        });

        const responseData = await response.json();

        if (response.ok && responseData.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: responseData.message || "Vendor berhasil ditambahkan",
                confirmButtonColor: "#002276",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
            window.location.reload();
        } else {
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: responseData.message || "Gagal menambahkan vendor",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
        }
    } catch (error) {
        console.error("Add vendor error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan jaringan. Silakan coba lagi.",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
    }
}

// =============================================
// EDIT VENDOR
// =============================================
function populateEditForm(vendor) {
    document.getElementById("edit_vendor_name").value =
        vendor.vendor_name || "";
    document.getElementById("edit_npwp").value = vendor.npwp || "";
    document.getElementById("edit_email").value = vendor.email || "";
    document.getElementById("edit_alamat").value = vendor.alamat || "";
    document.getElementById("edit_tku").value = vendor.tku || "";
    document.getElementById("edit_kd_negara").value = vendor.kd_negara || "IDN";
    document.getElementById("edit_is_active").value = isActiveCheck(
        vendor.is_active,
    )
        ? "true"
        : "false";
    clearError("edit_vendor_name");
}

function getEditFormData() {
    return {
        vendor_name:
            document.getElementById("edit_vendor_name")?.value?.trim() || "",
        npwp: document.getElementById("edit_npwp")?.value?.trim() || "",
        email: document.getElementById("edit_email")?.value?.trim() || "",
        alamat: document.getElementById("edit_alamat")?.value?.trim() || "",
        tku: document.getElementById("edit_tku")?.value?.trim() || "",
        kd_negara:
            document.getElementById("edit_kd_negara")?.value?.trim() || "IDN",
        is_active: document.getElementById("edit_is_active")?.value || "true",
    };
}

async function handleEditVendor() {
    clearError("edit_vendor_name");
    const data = getEditFormData();
    if (!data.vendor_name) {
        showFieldError("edit_vendor_name", "Nama vendor wajib diisi");
        return;
    }
    closeVendorModal("edit");
    await submitEditVendor(data);
}

async function submitEditVendor(data) {
    showLoading(
        "Memperbarui Vendor...",
        "Sedang menyimpan perubahan data vendor",
    );

    try {
        const response = await fetch(VENDOR_ROUTES.update, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify(data),
        });

        const responseData = await response.json();

        if (response.ok && responseData.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: responseData.message || "Vendor berhasil diperbarui",
                confirmButtonColor: "#002276",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
            window.location.reload();
        } else {
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: responseData.message || "Gagal memperbarui vendor",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
        }
    } catch (error) {
        console.error("Edit vendor error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan jaringan. Silakan coba lagi.",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
    }
}

// =============================================
// DELETE VENDOR
// =============================================
async function openDeleteVendorModal(vendorName) {
    const result = await Swal.fire({
        title: "Hapus Vendor",
        html: `Apakah Anda yakin ingin menghapus vendor <strong>${escapeHtml(vendorName)}</strong>?<br><small style="color: #6b7280;">Tindakan ini tidak dapat dibatalkan</small>`,
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Ya, Hapus",
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
            icon: "swal2-icon-custom",
        },
    });

    if (result.isConfirmed) {
        await submitDeleteVendor(vendorName);
    }
}

async function submitDeleteVendor(vendorName) {
    showLoading("Menghapus Vendor...", "Sedang menghapus data vendor");

    try {
        const response = await fetch(VENDOR_ROUTES.destroy, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify({ vendor_name: vendorName }),
        });

        const responseData = await response.json();

        if (response.ok && responseData.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: responseData.message || "Vendor berhasil dihapus",
                confirmButtonColor: "#002276",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
            window.location.reload();
        } else {
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: responseData.message || "Gagal menghapus vendor",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
        }
    } catch (error) {
        console.error("Delete vendor error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan jaringan. Silakan coba lagi.",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
    }
}

// =============================================
// CHANGE STATUS (ACTIVATE / DEACTIVATE)
// =============================================
async function changeVendorStatus(vendor, newStatus) {
    const actionLabel = newStatus === "true" ? "mengaktifkan" : "menonaktifkan";
    const statusLabel = newStatus === "true" ? "ACTIVE" : "INACTIVE";

    const result = await Swal.fire({
        title: "Konfirmasi Perubahan Status",
        html: `Apakah Anda yakin ingin ${actionLabel} vendor <strong>${escapeHtml(vendor.vendor_name)}</strong>?`,
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: newStatus === "true" ? "#059669" : "#ef4444",
        cancelButtonColor: "#6b7280",
        confirmButtonText: `Ya, ${statusLabel}`,
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
            icon: "swal2-icon-custom",
        },
    });

    if (!result.isConfirmed) return;

    showLoading("Memproses...", "Sedang mengubah status vendor");

    try {
        const payload = {
            vendor_name: vendor.vendor_name,
            npwp: vendor.npwp || "",
            alamat: vendor.alamat || "",
            tku: vendor.tku || "",
            email: vendor.email || "",
            kd_negara: vendor.kd_negara || "IDN",
            is_active: newStatus,
        };

        const response = await fetch(VENDOR_ROUTES.changeStatus, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: JSON.stringify(payload),
        });

        const responseData = await response.json();

        if (response.ok && responseData.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: responseData.message || "Status vendor berhasil diubah",
                confirmButtonColor: "#002276",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
            window.location.reload();
        } else {
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: responseData.message || "Gagal mengubah status vendor",
                confirmButtonColor: "#ef4444",
                customClass: {
                    popup: "animated-popup",
                    confirmButton: "animated-button",
                    icon: "swal2-icon-custom",
                },
            });
        }
    } catch (error) {
        console.error("Change status error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan jaringan. Silakan coba lagi.",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "swal2-icon-custom",
            },
        });
    }
}
