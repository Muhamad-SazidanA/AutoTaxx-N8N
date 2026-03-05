// fakturs.js - Faktur Keluaran list functionality
// Status flow: DRAFT → UPLOADED (upload) → DRAFT (cancel)
// Actions: Edit (detail modal), Download (invoice/faktur), Delete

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

/* ===== Helper: format currency ===== */
function formatCurrency(value) {
    const num = parseFloat(value) || 0;
    return num.toLocaleString("id-ID", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

function formatCurrencyShort(value) {
    return "Rp " + parseInt(value || 0).toLocaleString("id-ID");
}

/* ===== Helper: format date ===== */
function formatDate(value) {
    if (!value) return "-";
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return value;
    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

function formatDateCompact(value) {
    if (!value) return "";
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return value;
    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const year = date.getFullYear();
    return `${day}${month}${year}`;
}

/* ===== Init ===== */
document.addEventListener("DOMContentLoaded", function () {
    initFakturList();
});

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

    // Edit / Detail
    document.querySelectorAll(".btn-view").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            viewFaktur(id);
        });
    });

    // Download Invoice
    document.querySelectorAll(".btn-download-invoice").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            downloadInvoice(id);
        });
    });

    // Download Faktur
    document.querySelectorAll(".btn-download-faktur").forEach((btn) => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            downloadFaktur(id);
        });
    });

    // Delete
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

/* =========================================================
   STATUS CHANGE
   ========================================================= */

async function quickChangeStatus(id, status, buttonElement) {
    let confirmButtonColor, actionLabel;
    if (status === "UPLOADED") {
        confirmButtonColor = "#10b981";
        actionLabel = "Upload";
    } else if (status === "DRAFT") {
        confirmButtonColor = "#fb923c";
        actionLabel = "Cancel";
    } else {
        confirmButtonColor = "#002276";
        actionLabel = "Ubah Status";
    }

    const result = await Swal.fire({
        title: "Konfirmasi Perubahan Status",
        html: `Apakah Anda yakin ingin mengubah status menjadi <strong>${status}</strong>?`,
        iconHtml: CUSTOM_WARNING_ICON_SVG,
        showCancelButton: true,
        confirmButtonColor: confirmButtonColor,
        cancelButtonColor: "#6b7280",
        confirmButtonText: `Ya, ${actionLabel}`,
        cancelButtonText: "Batal",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
            icon: "swal2-icon-custom",
        },
    });

    if (!result.isConfirmed) return;

    showLoadingSwal("Memproses...", "Sedang mengubah status faktur");

    try {
        const response = await fetch(`/faktur-out/${id}/change-status`, {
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
                willClose: () => {
                    setTimeout(() => window.location.reload(), 300);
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

/* =========================================================
   VIEW / EDIT DETAIL
   ========================================================= */

async function viewFaktur(id) {
    showLoadingSwal("Memuat Data...", "Sedang mengambil detail faktur");

    try {
        const response = await fetch(`/faktur-out/${id}`, {
            headers: { "X-CSRF-TOKEN": csrfToken },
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

function showDetailModal(data) {
    const statusRaw = (data.status_faktur || "DRAFT").toUpperCase();
    const statusClass =
        statusRaw === "UPLOADED" ? "status-uploaded" : "status-draft";

    // Build Faktur Pajak preview HTML (left)
    const fakturPreviewHtml = buildFakturPajakHtml(data);

    // Build Data Faktur rows (right)
    const dataFields = [
        { label: "Nomor Faktur", value: data.nomor_faktur || "-" },
        { label: "Date", value: formatDate(data.tanggal_faktur) },
        { label: "Seller NPWP", value: data.npwp_penjual || "-" },
        { label: "Buyer NPWP", value: data.npwp_pembeli || "-" },
        {
            label: "Total",
            value: formatCurrencyShort(
                data.total_dpp
                    ? parseFloat(data.total_dpp) +
                        parseFloat(data.total_ppn || 0)
                    : 0,
            ),
            isCurrency: true,
        },
        {
            label: "DPP",
            value: formatCurrencyShort(data.total_dpp),
            isCurrency: true,
        },
        {
            label: "PPN",
            value: formatCurrencyShort(data.total_ppn),
            isCurrency: true,
        },
    ];

    const dataRowsHtml = dataFields
        .map(
            (f) => `
        <div class="data-row data-match">
            <span class="data-label">${f.label}:</span>
            <span class="data-value">${f.value}</span>
        </div>
    `,
        )
        .join("");

    const headerHtml = `
        <div class="result-success">
            <button type="button" class="detail-close-btn" id="closeDetailIcon">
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
            <div class="result-info" style="margin-top: 1rem; padding: 0.75rem; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #002276;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <span style="color: #374151; font-weight: 500;">Status Faktur:</span>
                    <span class="status-badge ${statusClass}" style="min-width: 115px; justify-content: center;">${statusRaw}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #374151; font-weight: 500;">Nama Penjual:</span>
                    <span style="color: #1f2937; font-weight: 600;">${data.nama_toko_penjual || "N/A"}</span>
                </div>
            </div>
        </div>
    `;

    const html = `
        <div style="max-height:80vh; overflow-y:auto; padding-right:10px;">
            ${headerHtml}
            <table style="width:100%; margin-top:16px; border-collapse:separate; border-spacing:16px 0;">
                <tr>
                    <td style="width:50%; vertical-align:top; padding:0;">
                        <h4 style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">File Faktur (Upload Awal)</h4>
                        <div style="border:1px solid #e5e7eb; border-radius:8px; padding:6px; background:#f9fafb; max-height:550px; overflow-y:auto;">
                            ${fakturPreviewHtml}
                        </div>
                    </td>
                    <td style="width:50%; vertical-align:top; padding:0;">
                        <h4 style="text-align:center; margin-bottom:10px; font-weight:600; font-size:0.95rem; color:#374151;">Data Faktur</h4>
                        <div style="border:1px solid #e5e7eb; border-radius:8px; padding:10px; overflow-y:auto;">
                            <div class="comparison-data">${dataRowsHtml}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="detail-footer" style="margin-top:0.75rem; display:flex; justify-content:flex-end; gap:0.5rem;">
            <button type="button" class="btn btn-primary detail-footer-btn" id="editFakturBtn">
                Edit Faktur
            </button>
            <button type="button" class="btn btn-outline detail-footer-btn" id="closeDetailBtn">
                Tutup
            </button>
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

            const handleClose = () => {
                Swal.close();
                setTimeout(() => window.location.reload(), 150);
            };

            const closeBtn = document.getElementById("closeDetailBtn");
            if (closeBtn) closeBtn.addEventListener("click", handleClose);

            const closeIcon = document.getElementById("closeDetailIcon");
            if (closeIcon) closeIcon.addEventListener("click", handleClose);

            const editBtn = document.getElementById("editFakturBtn");
            if (editBtn) {
                editBtn.addEventListener("click", () => {
                    Swal.close();
                    openEditModal(data);
                });
            }
        },
    });
}

/* =========================================================
   BUILD FAKTUR PAJAK HTML (preview for left panel)
   Matches the exact "Faktur Pajak" document format from Coretax
   ========================================================= */

function buildFakturPajakHtml(data) {
    const items = data.items || [];
    const nomorFaktur = data.nomor_faktur || "-";
    const npwpPenjual = data.npwp_penjual || "-";
    const namaPenjual = data.nama_toko_penjual || "-";
    const alamatPenjual = data.alamat_penjual || "-";
    const npwpPembeli = data.npwp_pembeli || "-";
    const nikPembeli = data.nik_pasp_pembeli || "-";
    const namaPembeli = data.nama_pembeli || "-";
    const alamatPembeli = data.alamat_pembeli || "-";
    const emailPembeli = data.email_pembeli || "-";
    const tanggalFakturDisplay = formatDate(data.tanggal_faktur);
    const tanggalFakturCompact = formatDateCompact(data.tanggal_faktur);
    const referensi = data.referensi || "";

    // Calculate totals
    let totalHargaJual = 0;
    let totalDiskon = 0;
    items.forEach((item) => {
        totalHargaJual += parseFloat(item.total_harga || 0);
        totalDiskon += parseFloat(item.diskon || 0);
    });

    const totalDpp = parseFloat(data.total_dpp || 0);
    const totalPpn = parseFloat(data.total_ppn || 0);
    const totalPpnbm = parseFloat(data.total_ppnbm || 0);

    // Build items rows
    let itemsRowsHtml = "";
    items.forEach((item, idx) => {
        const namaBarang = item.nama_brg_jasa || "-";
        const kdBarang = item.kd_brg_jasa || "-";
        const hargaSatuan = parseFloat(item.harga_satuan || 0);
        const jumlah = parseFloat(item.jml_brg_jasa || 0);
        const totalHarga = parseFloat(item.total_harga || 0);
        const potonganHarga = parseFloat(item.diskon || 0);
        const ppnbmItem = parseFloat(item.ppnbm || 0);
        const tarifPpnbm = parseFloat(item.tarif_ppnbm || 0);
        const satuanStr = item.satuan_brg_jasa || "Bulan";

        // Build description exactly like images 2-3
        let desc = namaBarang;
        desc += `<br>Rp ${formatCurrency(hargaSatuan)} x ${jumlah.toFixed(0)} ${satuanStr}`;
        desc += `<br>Potongan Harga = Rp ${formatCurrency(potonganHarga)}`;
        desc += `<br>PPnBM (${tarifPpnbm.toFixed(0)}%) = Rp ${formatCurrency(ppnbmItem)}`;

        itemsRowsHtml += `
            <tr>
                <td style="border:1px solid #000; padding:3px 6px; text-align:center; vertical-align:top; font-size:10px;">${idx + 1}</td>
                <td style="border:1px solid #000; padding:3px 6px; text-align:center; vertical-align:top; font-size:10px;">${kdBarang}</td>
                <td style="border:1px solid #000; padding:3px 6px; vertical-align:top; font-size:10px; text-align:left;">${desc}</td>
                <td style="border:1px solid #000; padding:3px 6px; text-align:right; vertical-align:top; font-size:10px;">${formatCurrency(totalHarga)}</td>
            </tr>
        `;
    });

    return `
        <div style="font-family: 'Times New Roman', Times, serif; padding: 12px; background: #fff; color: #000; font-size: 11px; line-height: 1.25; position: relative; min-height: 500px; text-align: left;">
            <!-- Proforma Watermark -->
            <div style="position:absolute; top:45%; left:50%; transform:translate(-50%,-50%) rotate(-25deg); font-size:60px; color:rgba(200,150,100,0.15); font-weight:bold; pointer-events:none; white-space:nowrap; z-index:0;">Proforma</div>

            <!-- Content wrapper -->
            <div style="position:relative; z-index:1;">
                <h2 style="text-align:center; margin:0 0 8px 0; font-size:14px; font-weight:bold; text-decoration:underline;">Faktur Pajak</h2>

                <table style="width:100%; border-collapse:collapse; margin-bottom:0;">
                    <tr>
                        <td style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;" colspan="4">
                            Kode dan Nomor Seri Faktur Pajak : ${nomorFaktur}
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; padding:3px 6px; font-size:10px; font-weight:bold; text-align:left;" colspan="4">
                            Pengusaha Kena Pajak
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;" colspan="4">
                            Nama : ${namaPenjual}<br>
                            Alamat : ${alamatPenjual}<br>
                            NPWP : ${npwpPenjual}
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; padding:3px 6px; font-size:10px; font-weight:bold; text-align:left;" colspan="4">
                            Pembeli Barang Kena Pajak / Penerima Jasa Kena Pajak
                        </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;" colspan="4">
                            Nama : ${namaPembeli}<br>
                            Alamat : ${alamatPembeli}<br>
                            NPWP : ${npwpPembeli}<br>
                            NIK : ${nikPembeli}<br>
                            Nomor Paspor : -<br>
                            Identitas Lain : -<br>
                            Email : ${emailPembeli}
                        </td>
                    </tr>
                </table>

                <table style="width:100%; border-collapse:collapse; margin-top:-1px;">
                    <thead>
                        <tr>
                            <th style="border:1px solid #000; padding:3px 4px; text-align:center; font-size:9px; width:25px; font-weight:bold;">No</th>
                            <th style="border:1px solid #000; padding:3px 4px; text-align:center; font-size:9px; width:55px; font-weight:bold;">Kode<br>Barang/Jasa</th>
                            <th style="border:1px solid #000; padding:3px 4px; text-align:center; font-size:9px; font-weight:bold;">Nama Barang Kena Pajak / Jasa Kena Pajak</th>
                            <th style="border:1px solid #000; padding:3px 4px; text-align:center; font-size:9px; width:100px; font-weight:bold;">Harga Jual / Penggantian / Uang Muka / Termin (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsRowsHtml}
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Harga Jual / Penggantian / Uang Muka / Termin</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;">${formatCurrency(totalHargaJual)}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Dikurangi Potongan Harga</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;">${formatCurrency(totalDiskon)}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Dikurangi Uang Muka yang telah diterima</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;"></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Dasar Pengenaan Pajak</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;">${formatCurrency(totalDpp)}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Jumlah PPN (Pajak Pertambahan Nilai)</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;">${formatCurrency(totalPpn)}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border:1px solid #000; padding:3px 6px; font-size:10px; text-align:left;">Jumlah PPnBM (Pajak Penjualan atas Barang Mewah)</td>
                            <td style="border:1px solid #000; padding:3px 6px; text-align:right; font-size:10px;">${formatCurrency(totalPpnbm)}</td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top:10px; font-size:9px; line-height:1.35; text-align:left;">
                    Sesuai dengan ketentuan yang berlaku, Direktorat Jenderal Pajak mengatur bahwa Faktur Pajak ini telah ditandatangani secara elektronik sehingga tidak diperlukan tanda tangan basah pada Faktur Pajak ini.
                </div>

                <div style="text-align:center; margin-top:15px; font-size:10px;">
                    , ${tanggalFakturCompact}
                </div>

                ${referensi ? `<div style="margin-top:25px; font-size:10px; text-align:left;">${referensi}</div>` : ""}

                <!-- Red PEMBERITAHUAN footer -->
                <div style="margin-top:30px; font-size:7px; line-height:1.3; color:#c00; border-top:1px solid #c00; padding-top:5px; text-align:left;">
                    <strong>PEMBERITAHUAN:</strong> Faktur Pajak ini telah dilaporkan ke Direktorat Jenderal Pajak dan telah memperoleh persetujuan sesuai dengan ketentuan peraturan perundang-undangan yang berlaku. <strong>PERINGATAN:</strong> PKP yang menerbitkan Faktur Pajak yang tidak sesuai dengan keadaan yang sebenarnya dan/atau sesungguhnya sebagaimana dimaksud Pasal 13 ayat (9) UU PPN dikenai sanksi sesuai dengan Pasal 14 ayat (4) UU KUP.
                </div>

                <div style="text-align:right; margin-top:8px; font-size:9px; color:#333;">1 dari 1</div>
            </div>
        </div>
    `;
}

function openEditModal(data) {
    const items = data.items || [];

    // Build items form rows
    let itemsFormHtml = "";
    items.forEach((item, idx) => {
        itemsFormHtml += `
        <tr class="edit-item-row" data-index="${idx}">
            <td style="padding:4px; font-size:0.8rem;">${idx + 1}</td>
            <td style="padding:4px;"><input type="text" class="edit-input" name="items[${idx}][namaBrgJasa]" value="${escHtml(item.nama_brg_jasa || "")}" style="width:100%;"></td>
            <td style="padding:4px;"><input type="text" class="edit-input" name="items[${idx}][kdBrgJasa]" value="${escHtml(item.kd_brg_jasa || "")}" style="width:80px;"></td>
            <td style="padding:4px;"><input type="number" class="edit-input" name="items[${idx}][hargaSatuan]" value="${item.harga_satuan || 0}" step="0.01" style="width:100px;"></td>
            <td style="padding:4px;"><input type="number" class="edit-input" name="items[${idx}][jmlBrgJasa]" value="${item.jml_brg_jasa || 0}" step="0.01" style="width:70px;"></td>
            <td style="padding:4px;"><input type="number" class="edit-input" name="items[${idx}][totalHarga]" value="${item.total_harga || 0}" step="0.01" style="width:100px;"></td>
            <td style="padding:4px;"><input type="number" class="edit-input" name="items[${idx}][dpp]" value="${item.dpp || 0}" step="0.01" style="width:100px;"></td>
            <td style="padding:4px;"><input type="number" class="edit-input" name="items[${idx}][ppn]" value="${item.ppn || 0}" step="0.01" style="width:80px;"></td>
        </tr>`;
    });

    const editHtml = `
    <div style="max-height:75vh; overflow-y:auto; text-align:left; padding:10px;">
        <h4 style="font-weight:600; color:#374151; margin-bottom:12px;">Informasi Faktur</h4>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px;">
            <div>
                <label class="edit-label">Nomor Faktur</label>
                <input type="text" class="edit-input" id="editNomorFaktur" value="${escHtml(data.nomor_faktur || "")}">
            </div>
            <div>
                <label class="edit-label">Tanggal Faktur</label>
                <input type="date" class="edit-input" id="editTanggalFaktur" value="${data.tanggal_faktur ? data.tanggal_faktur.split("T")[0] : ""}">
            </div>
            <div>
                <label class="edit-label">NPWP Penjual</label>
                <input type="text" class="edit-input" id="editNpwpPenjual" value="${escHtml(data.npwp_penjual || "")}">
            </div>
            <div>
                <label class="edit-label">Nama Toko Penjual</label>
                <input type="text" class="edit-input" id="editNamaTokoPenjual" value="${escHtml(data.nama_toko_penjual || "")}">
            </div>
        </div>

        <h4 style="font-weight:600; color:#374151; margin-bottom:12px;">Data Pembeli</h4>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px;">
            <div>
                <label class="edit-label">NPWP Pembeli</label>
                <input type="text" class="edit-input" id="editNpwpPembeli" value="${escHtml(data.npwp_pembeli || "")}">
            </div>
            <div>
                <label class="edit-label">Nama Pembeli</label>
                <input type="text" class="edit-input" id="editNamaPembeli" value="${escHtml(data.nama_pembeli || "")}">
            </div>
            <div>
                <label class="edit-label">TKU Pembeli</label>
                <input type="text" class="edit-input" id="editTkuPembeli" value="${escHtml(data.tku_pembeli || "")}">
            </div>
            <div>
                <label class="edit-label">Alamat Pembeli</label>
                <input type="text" class="edit-input" id="editAlamatPembeli" value="${escHtml(data.alamat_pembeli || "")}">
            </div>
            <div>
                <label class="edit-label">Email Pembeli</label>
                <input type="text" class="edit-input" id="editEmailPembeli" value="${escHtml(data.email_pembeli || "")}">
            </div>
            <div>
                <label class="edit-label">NPWP/NIK Penandatangan</label>
                <input type="text" class="edit-input" id="editNpwpNikPenandatangan" value="${escHtml(data.npwp_nik_penandatangan || "")}">
            </div>
        </div>

        <h4 style="font-weight:600; color:#374151; margin-bottom:12px;">Objek Faktur (${items.length} item)</h4>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.8rem;">
                <thead>
                    <tr style="background:#f3f4f6;">
                        <th style="padding:6px; border:1px solid #e5e7eb;">No</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">Nama Barang/Jasa</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">Kode</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">Harga Satuan</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">Jumlah</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">Total Harga</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">DPP</th>
                        <th style="padding:6px; border:1px solid #e5e7eb;">PPN</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsFormHtml || '<tr><td colspan="8" style="padding:8px; text-align:center; color:#9ca3af;">Tidak ada item</td></tr>'}
                </tbody>
            </table>
        </div>
    </div>
    `;

    Swal.fire({
        title: "Edit Faktur Keluaran",
        html: editHtml,
        width: "80vw",
        showCancelButton: true,
        confirmButtonText: "Simpan Perubahan",
        cancelButtonText: "Batal",
        confirmButtonColor: "#002276",
        cancelButtonColor: "#6b7280",
        customClass: {
            popup: "animated-popup",
            confirmButton: "animated-button",
            cancelButton: "animated-button",
            htmlContainer: "text-left",
        },
        preConfirm: () => {
            return collectEditData(data);
        },
    }).then(async (result) => {
        if (result.isConfirmed && result.value) {
            await submitEdit(data.id, result.value);
        }
    });
}

function collectEditData(originalData) {
    const items = originalData.items || [];
    const editedItems = [];

    items.forEach((item, idx) => {
        const row = document.querySelector(
            `.edit-item-row[data-index="${idx}"]`,
        );
        if (!row) return;
        editedItems.push({
            id: item.id || null,
            coretaxItemId: item.coretax_item_id || null,
            idPkHeader: item.id_pk_header || null,
            brgJasa: item.brg_jasa || null,
            kdBrgJasa: row.querySelector(`[name="items[${idx}][kdBrgJasa]"]`)
                .value,
            namaBrgJasa: row.querySelector(
                `[name="items[${idx}][namaBrgJasa]"]`,
            ).value,
            satuanBrgJasa: item.satuan_brg_jasa || null,
            hargaSatuan:
                parseFloat(
                    row.querySelector(`[name="items[${idx}][hargaSatuan]"]`)
                        .value,
                ) || 0,
            jmlBrgJasa:
                parseFloat(
                    row.querySelector(`[name="items[${idx}][jmlBrgJasa]"]`)
                        .value,
                ) || 0,
            totalHarga:
                parseFloat(
                    row.querySelector(`[name="items[${idx}][totalHarga]"]`)
                        .value,
                ) || 0,
            diskon: item.diskon || 0,
            cekDppLain: item.cek_dpp_lain || false,
            dpp:
                parseFloat(
                    row.querySelector(`[name="items[${idx}][dpp]"]`).value,
                ) || 0,
            dppLain: item.dpp_lain || 0,
            tarifPpn: item.tarif_ppn || 0,
            ppn:
                parseFloat(
                    row.querySelector(`[name="items[${idx}][ppn]"]`).value,
                ) || 0,
            tarifPpnbm: item.tarif_ppnbm || 0,
            ppnbm: item.ppnbm || 0,
        });
    });

    // Recalculate totals from items
    let totalDpp = 0,
        totalPpn = 0;
    editedItems.forEach((item) => {
        totalDpp += item.dpp;
        totalPpn += item.ppn;
    });

    return {
        nomorFaktur: document.getElementById("editNomorFaktur").value,
        tanggalFaktur: document.getElementById("editTanggalFaktur").value,
        npwpPenjual: document.getElementById("editNpwpPenjual").value,
        namaTokoPenjual: document.getElementById("editNamaTokoPenjual").value,
        npwpPembeli: document.getElementById("editNpwpPembeli").value,
        namaPembeli: document.getElementById("editNamaPembeli").value,
        tkuPembeli: document.getElementById("editTkuPembeli").value,
        alamatPembeli: document.getElementById("editAlamatPembeli").value,
        emailPembeli: document.getElementById("editEmailPembeli").value,
        npwpNikPenandatangan: document.getElementById(
            "editNpwpNikPenandatangan",
        ).value,
        totalDpp: totalDpp,
        totalPpn: totalPpn,
        totalDppLain: originalData.total_dpp_lain || 0,
        totalPpnbm: originalData.total_ppnbm || 0,
        // Preserve existing fields
        id: originalData.coretax_id || null,
        internal_id: originalData.internal_id || null,
        detailTransaksi: originalData.detail_transaksi || null,
        masaPajak: originalData.masa_pajak || null,
        tahunPajak: originalData.tahun_pajak || null,
        referensi: originalData.referensi || null,
        objekFaktur: editedItems,
    };
}

async function submitEdit(id, editData) {
    showLoadingSwal("Menyimpan...", "Sedang memperbarui faktur");

    try {
        const response = await fetch(`/faktur-out/${id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ data: editData }),
        });

        const result = await response.json();

        if (result.success) {
            await Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: "Berhasil!",
                text: "Faktur berhasil diperbarui",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                customClass: {
                    popup: "animated-popup",
                    icon: "swal2-icon-custom",
                },
                willClose: () => {
                    setTimeout(() => window.location.reload(), 300);
                },
            });
        } else {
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
        console.error("Edit error:", error);
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Terjadi kesalahan saat memperbarui faktur",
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

/* =========================================================
   DOWNLOAD INVOICE
   ========================================================= */

async function downloadInvoice(id) {
    showLoadingSwal("Memuat Data...", "Menyiapkan invoice");

    try {
        const response = await fetch(`/faktur-out/${id}`, {
            headers: { "X-CSRF-TOKEN": csrfToken },
        });
        const result = await response.json();
        Swal.close();

        if (!result.success) {
            return Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: "Gagal memuat data faktur",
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

        const data = result.data;
        const items = data.items || [];

        // Build invoice HTML
        let itemsRows = "";
        let grandTotal = 0;
        items.forEach((item, idx) => {
            const total = parseFloat(item.total_harga || 0);
            grandTotal += total;
            itemsRows += `
                <tr>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:center;">${idx + 1}</td>
                    <td style="border:1px solid #dee2e6; padding:8px;">${item.nama_brg_jasa || "-"}</td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:center;">${item.jml_brg_jasa || "-"}</td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:right;">Rp ${formatCurrency(item.harga_satuan || 0)}</td>
                    <td style="border:1px solid #dee2e6; padding:8px; text-align:right;">Rp ${formatCurrency(total)}</td>
                </tr>
            `;
        });

        const invoiceHtml = `
        <html>
        <head>
            <title>Invoice - ${data.nomor_faktur || "N/A"}</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 40px; color: #333; }
                .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
                .header h1 { font-size: 28px; color: #002276; margin: 0; }
                .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
                .info-block h3 { font-size: 14px; color: #6b7280; margin: 0 0 8px 0; text-transform: uppercase; }
                .info-block p { margin: 2px 0; font-size: 13px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th { background: #002276; color: white; padding: 10px 8px; text-align: left; font-size: 13px; }
                .totals { text-align: right; margin-top: 10px; }
                .totals .row { display: flex; justify-content: flex-end; gap: 30px; padding: 4px 0; font-size: 13px; }
                .totals .total-final { font-weight: bold; font-size: 16px; color: #002276; border-top: 2px solid #002276; padding-top: 8px; }
                @media print { body { padding: 20px; } }
            </style>
        </head>
        <body>
            <div class="header">
                <div>
                    <h1>INVOICE</h1>
                    <p style="color:#6b7280; font-size:13px;">No: ${data.nomor_faktur || "-"}</p>
                    <p style="color:#6b7280; font-size:13px;">Tanggal: ${formatDate(data.tanggal_faktur)}</p>
                </div>
                <div style="text-align:right;">
                    <p style="font-weight:bold; font-size:14px;">${data.nama_toko_penjual || "-"}</p>
                    <p style="font-size:12px; color:#6b7280;">NPWP: ${data.npwp_penjual || "-"}</p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-block">
                    <h3>Dari</h3>
                    <p><strong>${data.nama_toko_penjual || "-"}</strong></p>
                    <p>NPWP: ${data.npwp_penjual || "-"}</p>
                </div>
                <div class="info-block">
                    <h3>Kepada</h3>
                    <p><strong>${data.nama_pembeli || "-"}</strong></p>
                    <p>NPWP: ${data.npwp_pembeli || "-"}</p>
                    <p>${data.alamat_pembeli || "-"}</p>
                    <p>${data.email_pembeli || ""}</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:40px; text-align:center;">No</th>
                        <th>Deskripsi</th>
                        <th style="width:60px; text-align:center;">Qty</th>
                        <th style="width:120px; text-align:right;">Harga Satuan</th>
                        <th style="width:120px; text-align:right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsRows || '<tr><td colspan="5" style="border:1px solid #dee2e6; padding:8px; text-align:center;">Tidak ada item</td></tr>'}
                </tbody>
            </table>

            <div class="totals">
                <div class="row"><span>Subtotal:</span><span>Rp ${formatCurrency(grandTotal)}</span></div>
                <div class="row"><span>DPP:</span><span>Rp ${formatCurrency(data.total_dpp || 0)}</span></div>
                <div class="row"><span>PPN:</span><span>Rp ${formatCurrency(data.total_ppn || 0)}</span></div>
                <div class="row total-final"><span>Total:</span><span>Rp ${formatCurrency(grandTotal)}</span></div>
            </div>
        </body>
        </html>
        `;

        printOrDownloadHtml(
            invoiceHtml,
            `Invoice_${data.nomor_faktur || "faktur"}.pdf`,
        );
    } catch (error) {
        console.error("Download invoice error:", error);
        Swal.close();
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Gagal mengunduh invoice",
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

/* =========================================================
   DOWNLOAD FAKTUR (Faktur Pajak PDF)
   ========================================================= */

async function downloadFaktur(id) {
    showLoadingSwal("Memuat Data...", "Menyiapkan faktur pajak");

    try {
        const response = await fetch(`/faktur-out/${id}`, {
            headers: { "X-CSRF-TOKEN": csrfToken },
        });
        const result = await response.json();
        Swal.close();

        if (!result.success) {
            return Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: "Gagal!",
                text: "Gagal memuat data faktur",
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

        const data = result.data;
        const fakturHtml = buildFakturPajakFullPage(data);
        printOrDownloadHtml(
            fakturHtml,
            `FakturPajak_${data.nomor_faktur || "faktur"}.pdf`,
        );
    } catch (error) {
        console.error("Download faktur error:", error);
        Swal.close();
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Error!",
            text: "Gagal mengunduh faktur",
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

/* ===== Build full-page Faktur Pajak HTML for PDF download ===== */
function buildFakturPajakFullPage(data) {
    const items = data.items || [];
    const nomorFaktur = data.nomor_faktur || "-";
    const npwpPenjual = data.npwp_penjual || "-";
    const namaPenjual = data.nama_toko_penjual || "-";
    const npwpPembeli = data.npwp_pembeli || "-";
    const nikPembeli = data.nik_pasp_pembeli || "-";
    const namaPembeli = data.nama_pembeli || "-";
    const alamatPembeli = data.alamat_pembeli || "-";
    const emailPembeli = data.email_pembeli || "-";
    const tanggalFaktur = formatDateCompact(data.tanggal_faktur);
    const penandatangan = data.npwp_nik_penandatangan || "";

    let totalHargaJual = 0;
    let totalDiskon = 0;
    items.forEach((item) => {
        totalHargaJual += parseFloat(item.total_harga || 0);
        totalDiskon += parseFloat(item.diskon || 0);
    });

    const totalDpp = parseFloat(data.total_dpp || 0);
    const totalPpn = parseFloat(data.total_ppn || 0);
    const totalPpnbm = parseFloat(data.total_ppnbm || 0);

    let itemsRowsHtml = "";
    items.forEach((item, idx) => {
        const namaBarang = item.nama_brg_jasa || "-";
        const kdBarang = item.kd_brg_jasa || "-";
        const hargaSatuan = parseFloat(item.harga_satuan || 0);
        const jumlah = parseFloat(item.jml_brg_jasa || 0);
        const totalHarga = parseFloat(item.total_harga || 0);
        const potonganHarga = parseFloat(item.diskon || 0);
        const ppnbmItem = parseFloat(item.ppnbm || 0);
        const tarifPpnbm = parseFloat(item.tarif_ppnbm || 0);
        const satuanStr = item.satuan_brg_jasa || "Bulan";

        let desc = `<strong>${namaBarang}</strong>`;
        if (hargaSatuan > 0 && jumlah > 0) {
            desc += `<br>Rp ${formatCurrency(hargaSatuan)} x ${formatCurrency(jumlah)} ${satuanStr}`;
        }
        desc += `<br>Potongan Harga = Rp ${formatCurrency(potonganHarga)}`;
        desc += `<br>PPnBM (${tarifPpnbm}%) = Rp ${formatCurrency(ppnbmItem)}`;

        itemsRowsHtml += `
            <tr>
                <td style="border:1px solid #000; padding:5px 8px; text-align:center; vertical-align:top;">${idx + 1}</td>
                <td style="border:1px solid #000; padding:5px 8px; text-align:center; vertical-align:top;">${kdBarang}</td>
                <td style="border:1px solid #000; padding:5px 8px; vertical-align:top; font-size:12px;">${desc}</td>
                <td style="border:1px solid #000; padding:5px 8px; text-align:right; vertical-align:top;">${formatCurrency(totalHarga)}</td>
            </tr>
        `;
    });

    return `
    <html>
    <head>
        <title>Faktur Pajak - ${nomorFaktur}</title>
        <style>
            @page { size: A4; margin: 20mm; }
            body { font-family: 'Times New Roman', Times, serif; font-size: 13px; color: #000; padding: 30px; line-height: 1.4; position: relative; }
            h2 { text-align: center; font-size: 18px; text-decoration: underline; margin-bottom: 12px; }
            table { width: 100%; border-collapse: collapse; }
            td, th { font-size: 12px; }
            .proforma-watermark {
                position: fixed; top: 50%; left: 50%;
                transform: translate(-50%, -50%) rotate(-30deg);
                font-size: 72px; color: rgba(0,0,0,0.06);
                font-weight: bold; pointer-events: none; z-index: 0;
            }
            .page-num { position: fixed; bottom: 20px; right: 30px; font-size: 11px; }
            @media print { body { padding: 0; } }
        </style>
    </head>
    <body>
        <div class="proforma-watermark">Proforma</div>

        <h2>Faktur Pajak</h2>

        <table style="margin-bottom:4px;">
            <tr>
                <td style="border:1px solid #000; padding:5px 8px;" colspan="4">
                    Kode dan Nomor Seri Faktur Pajak : ${nomorFaktur}
                </td>
            </tr>
            <tr>
                <td style="border:1px solid #000; padding:5px 8px; font-weight:bold;" colspan="4">
                    Pengusaha Kena Pajak
                </td>
            </tr>
            <tr>
                <td style="border:1px solid #000; padding:5px 8px;" colspan="4">
                    Nama : ${namaPenjual}<br>
                    Alamat : -<br>
                    NPWP : ${npwpPenjual}
                </td>
            </tr>
            <tr>
                <td style="border:1px solid #000; padding:5px 8px; font-weight:bold;" colspan="4">
                    Pembeli Barang Kena Pajak / Penerima Jasa Kena Pajak
                </td>
            </tr>
            <tr>
                <td style="border:1px solid #000; padding:5px 8px;" colspan="4">
                    Nama : ${namaPembeli}<br>
                    Alamat : ${alamatPembeli}<br>
                    NPWP : ${npwpPembeli}<br>
                    NIK : ${nikPembeli}<br>
                    Nomor Paspor : -<br>
                    Identitas Lain : -<br>
                    Email : ${emailPembeli}
                </td>
            </tr>
        </table>

        <table style="margin-bottom:0;">
            <thead>
                <tr>
                    <th style="border:1px solid #000; padding:5px 8px; text-align:center; width:30px;">No</th>
                    <th style="border:1px solid #000; padding:5px 8px; text-align:center; width:65px;">Kode<br>Barang/Jasa</th>
                    <th style="border:1px solid #000; padding:5px 8px; text-align:center;">Nama Barang Kena Pajak / Jasa Kena Pajak</th>
                    <th style="border:1px solid #000; padding:5px 8px; text-align:center; width:160px;">Harga Jual / Penggantian / Uang Muka /<br>Termin (Rp)</th>
                </tr>
            </thead>
            <tbody>
                ${itemsRowsHtml}
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Harga Jual / Penggantian / Uang Muka / Termin</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;">${formatCurrency(totalHargaJual)}</td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Dikurangi Potongan Harga</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;">${formatCurrency(totalDiskon)}</td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Dikurangi Uang Muka yang telah diterima</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Dasar Pengenaan Pajak</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;">${formatCurrency(totalDpp)}</td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Jumlah PPN (Pajak Pertambahan Nilai)</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;">${formatCurrency(totalPpn)}</td>
                </tr>
                <tr>
                    <td colspan="3" style="border:1px solid #000; padding:5px 8px; font-weight:bold;">Jumlah PPnBM (Pajak Penjualan atas Barang Mewah)</td>
                    <td style="border:1px solid #000; padding:5px 8px; text-align:right;">${formatCurrency(totalPpnbm)}</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:14px; font-size:11px; line-height:1.5;">
            Sesuai dengan ketentuan yang berlaku, Direktorat Jenderal Pajak mengatur bahwa Faktur Pajak ini telah ditandatangani secara elektronik sehingga tidak diperlukan tanda tangan basah pada Faktur Pajak ini.
        </div>

        <div style="margin-top:10px; text-align:center; font-size:12px;">
            , ${tanggalFaktur}
        </div>

        ${penandatangan ? `<div style="margin-top:10px; font-size:12px;">${escHtml(penandatangan)}</div>` : ""}

        <div class="page-num">1 dari 1</div>
    </body>
    </html>
    `;
}

/* ===== Open print dialog for PDF download ===== */
function printOrDownloadHtml(htmlContent, filename) {
    const printWindow = window.open("", "_blank");
    if (!printWindow) {
        Swal.fire({
            iconHtml: CUSTOM_ERROR_ICON_SVG,
            title: "Popup Diblokir",
            text: "Izinkan popup di browser Anda untuk mengunduh file",
            showConfirmButton: true,
            confirmButtonText: "OK",
            confirmButtonColor: "#ef4444",
            customClass: {
                popup: "animated-popup",
                confirmButton: "animated-button",
                icon: "custom-error-icon",
            },
        });
        return;
    }

    printWindow.document.write(htmlContent);
    printWindow.document.close();
    printWindow.focus();

    // Wait for content to load then trigger print (save as PDF)
    setTimeout(() => {
        printWindow.print();
    }, 500);
}

/* =========================================================
   DELETE
   ========================================================= */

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

async function confirmDelete(id) {
    showLoadingSwal("Menghapus...", "Sedang menghapus faktur");

    try {
        const response = await fetch(`/faktur-out/${id}`, {
            method: "DELETE",
            headers: { "X-CSRF-TOKEN": csrfToken },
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
                    setTimeout(() => window.location.reload(), 300);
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

/* =========================================================
   UTILITIES
   ========================================================= */

function showLoadingSwal(title, subtitle) {
    Swal.fire({
        title: title,
        html: `
            <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">${subtitle}</p>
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
}

function escHtml(str) {
    if (!str) return "";
    const div = document.createElement("div");
    div.textContent = str;
    return div.innerHTML;
}
