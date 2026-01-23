@extends('layouts.app')

@section('title', 'Kelola User - Admin Panel')

@push('styles')
    <style>
        /* Enhanced Admin Page Styling */
        .page-header {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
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
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            border: 2px solid;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-color: #6ee7b7;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-color: #fca5a5;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Kelola User</h1>
                <p class="page-description">Tambah dan kelola pengguna yang dapat mengakses sistem</p>
            </div>
            <button onclick="showAddUserModal()" class="btn btn-primary">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah User</span>
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Users Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="data-table user-table center-table">
                    <thead>
                        <tr>
                            <th style="width: 18%; text-align: center;">Nama</th>
                            <th style="width: 22%; text-align: center;">Email</th>
                            <th style="width: 15%; text-align: center;">Telepon</th>
                            <th style="width: 13%; text-align: center;">Role</th>
                            <th style="width: 17%; text-align: center;">Dibuat</th>
                            <th style="width: 15%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="align-middle center-cell">
                                    <div class="cell-primary">{{ $user->name }}</div>
                                </td>
                                <td class="align-middle center-cell">
                                    <div class="cell-secondary">{{ $user->email }}</div>
                                </td>
                                <td class="align-middle center-cell">
                                    <div class="cell-secondary">{{ $user->phone ?? '-' }}</div>
                                </td>
                                <td class="align-middle center-cell">
                                    <span
                                        class="status-badge status-{{ $user->role === 'admin' ? 'credited' : 'pending' }}">
                                        {{ $user->role === 'admin' ? 'ADMIN' : 'USER' }}
                                    </span>
                                </td>
                                <td class="align-middle center-cell">
                                    <div class="cell-secondary">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="align-middle center-cell">
                                    <div class="action-buttons">
                                        @if ($user->role !== 'admin')
                                            <button type="button" class="btn-icon-action btn-view"
                                                onclick="viewUserData({{ $user->id }}, '{{ $user->name }}')"
                                                title="Lihat Data User">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="btn-icon-action btn-status"
                                                onclick="editUser({{ $user->id }})" title="Edit User">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        @endif
                                        @if ($user->role !== 'admin' && $user->id !== auth()->id())
                                            <button type="button" class="btn-icon-action btn-delete"
                                                onclick="deleteUser({{ $user->id }})" title="Hapus User">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @endif
                                        @if ($user->role === 'admin' || $user->id === auth()->id())
                                            <span class="cell-secondary">-</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    <p class="cell-secondary">Belum ada user</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @push('styles')
                    <style>
                        .center-table th,
                        .center-table td {
                            text-align: center !important;
                        }

                        .center-cell {
                            text-align: center !important;
                        }
                    </style>
                @endpush
            </div>
        </div>
        @push('styles')
            <style>
                .user-table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 0;
                    background: #fff;
                    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.07);
                    border-radius: 16px;
                    overflow: hidden;
                }

                .user-table th,
                .user-table td {
                    padding: 16px 12px;
                    text-align: left;
                    vertical-align: middle;
                }

                .user-table th {
                    background: #f3f4f6;
                    font-size: 15px;
                    font-weight: 700;
                    color: #374151;
                    border-bottom: 2px solid #e5e7eb;
                }

                .user-table tr {
                    border-bottom: 1px solid #e5e7eb;
                }

                .user-table tr:last-child {
                    border-bottom: none;
                }

                .user-table td {
                    font-size: 15px;
                    color: #374151;
                }

                .user-table .action-buttons {
                    display: flex;
                    justify-content: center;
                    gap: 10px;
                }

                .btn-icon-action {
                    background: #f3f4f6;
                    border: none;
                    border-radius: 8px;
                    padding: 8px;
                    cursor: pointer;
                    transition: background 0.2s;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .btn-icon-action:hover {
                    background: #6366f1;
                }

                .btn-icon-action svg {
                    width: 20px;
                    height: 20px;
                    color: #6366f1;
                    transition: color 0.2s;
                }

                .btn-icon-action:hover svg {
                    color: #fff;
                }

                .align-middle {
                    vertical-align: middle !important;
                }
            </style>
        @endpush

        <!-- Add User Modal -->
        <div id="addUserModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Tambah User Baru</h2>
                    <button type="button" class="modal-close" onclick="closeAddUserModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm" action="{{ route('admin.users.create') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-input" placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" placeholder="Masukkan email" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-input"
                                placeholder="Ketik ulang password" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nomor Telepon (Opsional)</label>
                            <input type="text" name="phone" class="form-input"
                                placeholder="Masukkan nomor telepon">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAddUserModal()">Batal</button>
                    <button type="submit" form="addUserForm" class="btn btn-primary">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Tambah User</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Edit User Modal -->
        <div id="editUserModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Edit User</h2>
                    <button type="button" class="modal-close" onclick="closeEditUserModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="editUserId" name="user_id">

                        <div class="form-group">
                            <label class="form-label" for="edit_name">Nama Lengkap</label>
                            <input type="text" id="edit_name" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_email">Email</label>
                            <input type="email" id="edit_email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_phone">No. Telepon (Opsional)</label>
                            <input type="text" id="edit_phone" name="phone" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_password">Password Baru (Kosongkan jika tidak ingin
                                mengubah)</label>
                            <input type="password" id="edit_password" name="password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="edit_password_confirmation" name="password_confirmation"
                                class="form-control">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditUserModal()">Batal</button>
                    <button type="submit" form="editUserForm" class="btn btn-success">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Update User</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- User Data Modal -->
        <div id="userDataModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content modal-large">
                <div class="modal-header">
                    <h2 class="modal-title">Detail User - <span id="userData_userName"></span></h2>
                    <button type="button" class="modal-close" onclick="closeUserDataModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="user-data-tabs">
                        <button type="button" id="tabFakturs" class="user-data-tab-button active"
                            onclick="switchUserDataTab('fakturs')">
                            Data Faktur
                        </button>
                        <button type="button" id="tabActivity" class="user-data-tab-button"
                            onclick="switchUserDataTab('activity')">
                            Log Aktivitas
                        </button>
                    </div>

                    <div id="userDataLoading" style="text-align: center; padding: 40px;">
                        <div class="loader" style="margin: 0 auto 20px;"></div>
                        <p>Memuat data...</p>
                    </div>

                    <div id="userDataContent" class="hidden">
                        <!-- Tab: Data Faktur -->
                        <div id="userData_tab_fakturs" class="user-data-tab-panel">
                            <div class="faktur-filters">
                                <div class="filter-group-left">
                                    <label class="form-label-upper">FILTER STATUS</label>
                                    <div class="checkbox-group">
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="faktur_status" value="CREDITED"
                                                onchange="handleFakturStatusChange()">
                                            <span class="checkbox-custom"></span>
                                            <span class="checkbox-label">CREDITED</span>
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="faktur_status" value="UNCREDITED"
                                                onchange="handleFakturStatusChange()">
                                            <span class="checkbox-custom"></span>
                                            <span class="checkbox-label">UNCREDITED</span>
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="faktur_status" value="PENDING"
                                                onchange="handleFakturStatusChange()">
                                            <span class="checkbox-custom"></span>
                                            <span class="checkbox-label">PENDING</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="filter-actions-right">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="resetFakturFilters()">Reset</button>
                                    <button type="button" class="btn btn-primary btn-apply" onclick="loadUserFakturs()">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                        </svg>
                                        Terapkan
                                    </button>
                                </div>
                            </div>

                            <div class="stats-container" style="margin-bottom: 24px;">
                                <div class="stat-card stat-credited">
                                    <div class="stat-content">
                                        <div class="stat-label">CREDITED</div>
                                        <div class="stat-value" id="userData_credited">0</div>
                                    </div>
                                </div>
                                <div class="stat-card stat-uncredited">
                                    <div class="stat-content">
                                        <div class="stat-label">UNCREDITED</div>
                                        <div class="stat-value" id="userData_uncredited">0</div>
                                    </div>
                                </div>
                                <div class="stat-card stat-pending">
                                    <div class="stat-content">
                                        <div class="stat-label">PENDING</div>
                                        <div class="stat-value" id="userData_pending">0</div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-container">
                                <table class="data-table faktur-detail-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No Faktur</th>
                                            <th>Tanggal</th>
                                            <th>Nama Penjual</th>
                                            <th>Harga Jual</th>
                                            <th>Score</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userData_tableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab: Log Aktivitas -->
                        <div id="userData_tab_activity" class="user-data-tab-panel hidden">
                            <div class="activity-filters">
                                <div class="activity-filter-row">
                                    <div class="filter-group-vertical">
                                        <label class="form-label-center">PERIODE</label>
                                        <div class="period-pill-group">
                                            <button type="button" class="period-pill active" data-period="7"
                                                onclick="selectActivityPeriod('7')">7 Hari</button>
                                            <button type="button" class="period-pill" data-period="3"
                                                onclick="selectActivityPeriod('3')">3 Hari</button>
                                            <button type="button" class="period-pill" data-period="1"
                                                onclick="selectActivityPeriod('1')">1 Hari</button>
                                        </div>
                                        <input type="hidden" id="activity_filter_days" value="7">
                                    </div>
                                    <div class="filter-group-vertical">
                                        <label class="form-label-center">JENIS AKSI</label>
                                        <div class="checkbox-group" id="activity-action-checkbox-group">
                                            <!-- Checkbox akan ditambahkan dinamis oleh JavaScript -->
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-actions-right">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="resetActivityFilters()">Reset</button>
                                    <button type="button" class="btn btn-primary btn-apply"
                                        onclick="reloadActivityLogs()">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                        </svg>
                                        Terapkan
                                    </button>
                                </div>
                            </div>

                            <div id="userActivityLoading" style="text-align: center; padding: 32px; display: none;">
                                <div class="loader" style="margin: 0 auto 16px;"></div>
                                <p>Memuat log aktivitas...</p>
                            </div>

                            <div id="userActivityContent" class="hidden">
                                <div class="stats-container" style="margin-bottom: 24px;">
                                    <div class="stat-card">
                                        <div class="stat-content">
                                            <div class="stat-label">TOTAL AKSI</div>
                                            <div class="stat-value" id="activity_total_actions">0</div>
                                        </div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-content">
                                            <div class="stat-label">JENIS AKSI</div>
                                            <div class="stat-value" id="activity_distinct_actions">0</div>
                                        </div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-content">
                                            <div class="stat-label">PERIODE</div>
                                            <div class="stat-value" id="activity_period_label">-</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-container">
                                    <table class="data-table activity-table">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Waktu</th>
                                                <th>Aksi</th>
                                                <th>Deskripsi</th>
                                                <th>IP</th>
                                                <th>Perangkat</th>
                                            </tr>
                                        </thead>
                                        <tbody id="activity_tableBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeUserDataModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentUserDetailId = null;

        function syncBodyModalState() {
            const modals = ['addUserModal', 'editUserModal', 'userDataModal'];
            const anyOpen = modals.some(id => {
                const el = document.getElementById(id);
                return el && !el.classList.contains('hidden');
            });

            if (anyOpen) {
                document.body.classList.add('modal-open');
            } else {
                document.body.classList.remove('modal-open');
            }
        }

        function showAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
            document.getElementById('addUserForm').reset();
            syncBodyModalState();
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
            syncBodyModalState();
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.add('hidden');
            syncBodyModalState();
        }

        function closeUserDataModal() {
            document.getElementById('userDataModal').classList.add('hidden');
            syncBodyModalState();
        }

        async function editUser(userId) {
            try {
                const response = await fetch(`/admin/users/${userId}/edit`);
                const data = await response.json();

                if (data.success) {
                    document.getElementById('editUserId').value = data.user.id;
                    document.getElementById('edit_name').value = data.user.name;
                    document.getElementById('edit_email').value = data.user.email;
                    document.getElementById('edit_phone').value = data.user.phone || '';
                    document.getElementById('edit_password').value = '';
                    document.getElementById('edit_password_confirmation').value = '';

                    const form = document.getElementById('editUserForm');
                    form.action = `/admin/users/${userId}`;

                    document.getElementById('editUserModal').classList.remove('hidden');
                    syncBodyModalState();
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire('Error', 'Gagal memuat data user', 'error');
            }
        }

        async function viewUserData(userId, userName) {
            currentUserDetailId = userId;
            document.getElementById('userData_userName').textContent = userName;
            // default to Faktur tab setiap kali modal dibuka
            setActiveUserDataTab('fakturs');

            document.getElementById('userDataModal').classList.remove('hidden');
            syncBodyModalState();
            document.getElementById('userDataLoading').classList.remove('hidden');
            document.getElementById('userDataContent').classList.add('hidden');

            // Reset filter saat buka modal - uncheck semua checkbox
            const checkboxes = document.querySelectorAll('input[name="faktur_status"]');
            checkboxes.forEach(cb => cb.checked = false);

            await loadUserFakturs();
        }

        async function loadUserFakturs() {
            if (!currentUserDetailId) return;

            // Get selected statuses from checkboxes
            const selectedStatuses = Array.from(document.querySelectorAll('input[name="faktur_status"]:checked'))
                .map(cb => cb.value);
            const tbody = document.getElementById('userData_tableBody');

            // Tampilkan loading saat menerapkan filter
            document.getElementById('userDataLoading').classList.remove('hidden');
            document.getElementById('userDataContent').classList.add('hidden');
            tbody.innerHTML = '';

            try {
                const response = await fetch(`/admin/users/${currentUserDetailId}/fakturs`);
                const data = await response.json();

                if (data.success) {
                    // Update statistics (always show all stats)
                    document.getElementById('userData_credited').textContent = data.stats.credited;
                    document.getElementById('userData_uncredited').textContent = data.stats.uncredited;
                    document.getElementById('userData_pending').textContent = data.stats.pending;

                    // Filter fakturs based on selected statuses
                    let filteredFakturs = data.fakturs;
                    if (selectedStatuses.length > 0) {
                        filteredFakturs = data.fakturs.filter(faktur => {
                            // Map INVALID to PENDING for filtering
                            const normalizedStatus = faktur.status_faktur === 'INVALID' ? 'PENDING' : faktur
                                .status_faktur;
                            return selectedStatuses.includes(normalizedStatus);
                        });
                    }

                    // Update table
                    tbody.innerHTML = '';

                    if (filteredFakturs.length === 0) {
                        tbody.innerHTML =
                            '<tr><td colspan="7" style="text-align: center; padding: 40px;">Belum ada data faktur</td></tr>';
                    } else {
                        filteredFakturs.forEach((faktur, index) => {
                            // Map INVALID to PENDING for display
                            const displayStatus = faktur.status_faktur === 'INVALID' ? 'PENDING' : faktur
                                .status_faktur;
                            const statusClass = faktur.status_faktur === 'INVALID' ? 'pending' : faktur
                                .status_faktur.toLowerCase();

                            const row = `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td><div class="cell-primary">${faktur.nomor_faktur}</div></td>
                                    <td>${faktur.tanggal_faktur}</td>
                                    <td>${faktur.nama_penjual || '-'}</td>
                                    <td>Rp ${faktur.harga_jual}</td>
                                    <td><span class="score-badge ${faktur.score === '7/7' ? 'score-perfect' : 'score-partial'}">${faktur.score}</span></td>
                                    <td><span class="status-badge status-${statusClass}">${displayStatus}</span></td>
                                </tr>
                            `;
                            tbody.innerHTML += row;
                        });
                    }

                    document.getElementById('userDataLoading').classList.add('hidden');
                    document.getElementById('userDataContent').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire('Error', 'Gagal memuat data faktur', 'error');
                closeUserDataModal();
            }
        }

        function handleFakturStatusChange() {
            // Jangan otomatis terapkan; hanya saat tombol "Terapkan" diklik
            return;
        }

        function handleActivityActionChange() {
            // Jangan otomatis terapkan; hanya saat tombol "Terapkan" diklik
            return;
        }

        function reloadUserFakturs() {
            if (currentUserDetailId) {
                loadUserFakturs();
            }
        }

        function resetFakturFilters() {
            // Uncheck semua checkbox (menampilkan semua data)
            const checkboxes = document.querySelectorAll('input[name="faktur_status"]');
            checkboxes.forEach(cb => cb.checked = false);

            reloadUserFakturs();
        }

        function setActiveUserDataTab(tab) {
            const fakturTab = document.getElementById('userData_tab_fakturs');
            const activityTab = document.getElementById('userData_tab_activity');
            const tabFaktursBtn = document.getElementById('tabFakturs');
            const tabActivityBtn = document.getElementById('tabActivity');

            if (tab === 'activity') {
                fakturTab.classList.add('hidden');
                activityTab.classList.remove('hidden');
                tabFaktursBtn.classList.remove('active');
                tabActivityBtn.classList.add('active');

                if (currentUserDetailId) {
                    // muat log aktivitas saat pertama kali pindah ke tab ini
                    reloadActivityLogs();
                }
            } else {
                activityTab.classList.add('hidden');
                fakturTab.classList.remove('hidden');
                tabActivityBtn.classList.remove('active');
                tabFaktursBtn.classList.add('active');
            }
        }

        function switchUserDataTab(tab) {
            setActiveUserDataTab(tab);
        }

        function selectActivityPeriod(value) {
            const hiddenInput = document.getElementById('activity_filter_days');
            hiddenInput.value = value;

            const pills = document.querySelectorAll('.period-pill');
            pills.forEach(pill => {
                if (pill.getAttribute('data-period') === value) {
                    pill.classList.add('active');
                } else {
                    pill.classList.remove('active');
                }
            });
        }

        function resetActivityFilters() {
            selectActivityPeriod('7');

            // Uncheck semua checkbox (menampilkan semua data)
            const checkboxes = document.querySelectorAll('input[name="activity_action"]');
            checkboxes.forEach(cb => cb.checked = false);

            if (currentUserDetailId) {
                reloadActivityLogs();
            }
        }

        async function reloadActivityLogs() {
            if (!currentUserDetailId) return;

            const days = document.getElementById('activity_filter_days').value;

            // Get selected actions from checkboxes
            const selectedActions = Array.from(document.querySelectorAll('input[name="activity_action"]:checked'))
                .map(cb => cb.value);

            const params = new URLSearchParams();
            if (days) {
                params.append('days', days);
            }
            // Send as comma-separated for backend or multiple params
            if (selectedActions.length > 0) {
                params.append('action', selectedActions.join(','));
            }

            const url = `/admin/users/${currentUserDetailId}/activity-logs` + (params.toString() ?
                `?${params.toString()}` : '');

            const loadingEl = document.getElementById('userActivityLoading');
            const contentEl = document.getElementById('userActivityContent');
            const tbody = document.getElementById('activity_tableBody');

            loadingEl.style.display = 'block';
            contentEl.classList.add('hidden');
            tbody.innerHTML = '';

            try {
                const response = await fetch(url);
                const data = await response.json();

                if (data.success) {
                    // update filters (jenis aksi)
                    const actionSelect = document.getElementById('activity_filter_action');
                    let selectedAction = '';
                    if (actionSelect) {
                        selectedAction = actionSelect.value;
                    }

                    // Update checkbox group with human-friendly labels
                    const checkboxGroup = document.getElementById('activity-action-checkbox-group');
                    if (checkboxGroup && data.filters && Array.isArray(data.filters.available_actions)) {
                        // Save currently selected values
                        const currentlySelected = Array.from(document.querySelectorAll(
                                'input[name="activity_action"]:checked'))
                            .map(cb => cb.value);

                        // Clear and rebuild
                        checkboxGroup.innerHTML = '';

                        // Add checkbox for each action (supports code/label pairs)
                        data.filters.available_actions.forEach(item => {
                            const code = item.code ?? item;
                            const labelText = item.label ?? item;
                            const label = document.createElement('label');
                            label.className = 'checkbox-option';
                            const isChecked = currentlySelected.includes(code) ? 'checked' : '';
                            label.innerHTML = `
                                <input type="checkbox" name="activity_action" value="${code}" onchange="handleActivityActionChange()" ${isChecked}>
                                <span class="checkbox-custom"></span>
                                <span class="checkbox-label">${labelText}</span>
                            `;
                            checkboxGroup.appendChild(label);
                        });
                    }

                    // update summary cards
                    document.getElementById('activity_total_actions').textContent = data.summary.total;
                    document.getElementById('activity_distinct_actions').textContent = data.summary.distinct_actions;
                    document.getElementById('activity_period_label').textContent = data.summary.period_label;

                    // isi tabel log
                    if (!data.logs || data.logs.length === 0) {
                        tbody.innerHTML =
                            '<tr><td colspan="6" style="text-align: center; padding: 24px;">Belum ada log aktivitas sesuai filter</td></tr>';
                    } else {
                        data.logs.forEach((log, index) => {
                            const row = document.createElement('tr');

                            const noTd = document.createElement('td');
                            noTd.textContent = index + 1;
                            row.appendChild(noTd);

                            const timeTd = document.createElement('td');
                            timeTd.textContent = log.time || '-';
                            row.appendChild(timeTd);

                            const actionTd = document.createElement('td');
                            const actionLabel = (log.action_label !== undefined && log.action_label !== null) ?
                                log.action_label : log.action;
                            actionTd.innerHTML = `<div class="cell-primary">${actionLabel}</div>`;
                            row.appendChild(actionTd);

                            const descTd = document.createElement('td');
                            // Prioritaskan metadata agar detail perubahan terlihat jelas
                            const fullDescription = log.metadata_summary || log.description || '-';
                            descTd.textContent = fullDescription;
                            row.appendChild(descTd);

                            const ipTd = document.createElement('td');
                            ipTd.textContent = log.ip_address || '-';
                            row.appendChild(ipTd);

                            const uaTd = document.createElement('td');
                            uaTd.textContent = log.user_agent || '-';
                            row.appendChild(uaTd);

                            tbody.appendChild(row);
                        });
                    }

                    loadingEl.style.display = 'none';
                    contentEl.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                loadingEl.style.display = 'none';
                Swal.fire('Error', 'Gagal memuat log aktivitas', 'error');
            }
        }

        function deleteUser(userId) {
            Swal.fire({
                title: 'Hapus User?',
                text: "Data user dan semua faktur terkait akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/users/${userId}`;

                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';

                    form.appendChild(csrfToken);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Initialize default period
        document.addEventListener('DOMContentLoaded', function() {
            selectActivityPeriod('7');
        });
    </script>
@endpush

@push('styles')
    <style>
        .loader {
            width: 60px;
            height: 60px;
            border: 5px solid #e5e7eb;
            border-top-color: #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #047857;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            position: relative;
            transition: color 0.2s ease;
        }

        .filter-group:hover .form-label {
            color: #4f46e5;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            color: #1f2937;
            transition: all 0.2s ease;
            background-color: #ffffff;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-input:hover {
            border-color: #c7d2fe;
            background-color: #fafbff;
        }

        /* Custom styling for select dropdowns */
        select.form-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 100%;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px 16px;
            padding: 12px 45px 12px 16px;
            border: 2px solid #6366f1;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 15px;
            color: #1f2937;
            box-shadow: 0 1px 3px rgba(99, 102, 241, 0.1);
            transition: all 0.2s ease;
        }

        select.form-input:hover {
            border-color: #4f46e5;
            box-shadow: 0 2px 6px rgba(99, 102, 241, 0.15);
        }

        select.form-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* Checkbox Group Styling */
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .checkbox-option {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            padding: 10px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: #ffffff;
            position: relative;
            min-width: 0;
        }

        .checkbox-option:hover {
            border-color: #6366f1;
            background: #f8faff;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        }

        .checkbox-option input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .checkbox-custom {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            margin-right: 10px;
            position: relative;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .checkbox-option input[type="checkbox"]:checked+.checkbox-custom {
            border-color: #6366f1;
            background: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .checkbox-option input[type="checkbox"]:checked+.checkbox-custom::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 5px;
            width: 5px;
            height: 9px;
            border: solid #ffffff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .checkbox-label {
            font-weight: 600;
            color: #374151;
            font-size: 14px;
            transition: color 0.2s ease;
            white-space: nowrap;
        }

        .checkbox-option input[type="checkbox"]:checked~.checkbox-label {
            color: #6366f1;
        }

        .checkbox-option:has(input[type="checkbox"]:checked) {
            border-color: #6366f1;
            background: #f0f4ff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
        }

        /* Firefox specific */
        @-moz-document url-prefix() {
            select.form-input {
                padding-right: 40px;
            }
        }

        /* Button Terapkan dengan icon */
        .btn-apply {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(75, 85, 99, 0.3);
        }

        .btn-apply:hover {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(75, 85, 99, 0.4);
        }

        .btn-apply:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(75, 85, 99, 0.3);
        }

        .btn-apply svg {
            width: 16px;
            height: 16px;
        }

        .modal-large {
            max-width: 1000px !important;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 2px solid #e5e7eb;
        }

        .stat-card.stat-credited {
            border-color: #10b981;
            background: linear-gradient(135deg, #d1fae5 0%, #ffffff 100%);
        }

        .stat-card.stat-uncredited {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%);
        }

        .stat-card.stat-pending {
            border-color: #9ca3af;
            background: linear-gradient(135deg, #f3f4f6 0%, #ffffff 100%);
        }

        .stat-label {
            font-size: 13px;
            font-weight: 700;
            color: #6b7280;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: #1f2937;
        }

        .cell-primary {
            font-weight: 600;
            color: #6366f1;
        }

        .score-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .score-perfect {
            background: #d1fae5;
            color: #047857;
            border: 2px solid #10b981;
        }

        .score-partial {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #f59e0b;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-credited {
            background: #d1fae5;
            color: #047857;
            border: 2px solid #10b981;
        }

        .status-uncredited {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #f59e0b;
        }

        .status-pending {
            background: #f3f4f6;
            color: #4b5563;
            border: 2px solid #9ca3af;
        }

        .status-invalid {
            background: #f3f4f6;
            color: #4b5563;
            border: 2px solid #9ca3af;
        }

        .user-data-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .user-data-tab-button {
            padding: 10px 16px;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            cursor: pointer;
            border-bottom: 2px solid transparent;
        }

        .user-data-tab-button.active {
            color: #111827;
            border-bottom-color: #6366f1;
        }

        .user-data-tab-panel {
            margin-top: 8px;
        }

        .faktur-filters {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .filter-group-left {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-start;
        }

        .form-label-upper {
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
        }

        .activity-filters {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .activity-filter-row {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .filter-group-vertical {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .form-label-center {
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
        }

        .filter-actions-right {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .period-pill-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .period-pill {
            padding: 8px 18px;
            border-radius: 999px;
            border: 2px solid #e5e7eb;
            background: #ffffff;
            font-size: 14px;
            font-weight: 600;
            color: #4b5563;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .period-pill:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.15);
        }

        .period-pill.active {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border-color: #4f46e5;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .period-pill.active:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
        }

        /* Tabel Data Faktur - center alignment untuk semua kolom */
        .faktur-detail-table th,
        .faktur-detail-table td {
            text-align: center;
            vertical-align: middle;
        }

        /* No column */
        .faktur-detail-table th:nth-child(1),
        .faktur-detail-table td:nth-child(1) {
            width: 5%;
        }

        /* Score column - ensure center alignment */
        .faktur-detail-table th:nth-child(6),
        .faktur-detail-table td:nth-child(6) {
            text-align: center !important;
        }

        /* Status column - ensure center alignment */
        .faktur-detail-table th:nth-child(7),
        .faktur-detail-table td:nth-child(7) {
            text-align: center !important;
        }

        /* Tabel log aktivitas - perbaiki alignment dan pastikan deskripsi tidak terpotong */

        .activity-table {
            min-width: 0;
        }

        .activity-table th,
        .activity-table td {
            text-align: center;
            padding: 12px 16px;
            vertical-align: middle;
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: none;
        }

        /* No */
        .activity-table th:nth-child(1),
        .activity-table td:nth-child(1) {
            width: 5%;
            white-space: nowrap;
        }

        /* Waktu */
        .activity-table th:nth-child(2),
        .activity-table td:nth-child(2) {
            width: 14%;
            white-space: nowrap;
        }

        /* Aksi */
        .activity-table th:nth-child(3),
        .activity-table td:nth-child(3) {
            width: 13%;
            white-space: nowrap;
        }

        /* Deskripsi */
        .activity-table th:nth-child(4),
        .activity-table td:nth-child(4) {
            width: 38%;
            white-space: normal;
            word-break: break-word;
            text-align: left;
        }

        /* IP */
        .activity-table th:nth-child(5),
        .activity-table td:nth-child(5) {
            width: 12%;
            white-space: nowrap;
        }

        /* Perangkat */
        .activity-table th:nth-child(6),
        .activity-table td:nth-child(6) {
            width: 18%;
            white-space: pre-wrap;
            word-break: break-word;
            text-align: left;
            line-height: 1.6;
        }
    </style>
@endpush
