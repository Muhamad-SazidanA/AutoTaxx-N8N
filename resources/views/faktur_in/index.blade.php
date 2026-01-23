@extends('layouts.app')

@section('title', 'Data Faktur - AutoTax')

@push('styles')
    <style>
        /* Enhanced Dashboard Styling */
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
            -webkit-text-fill-color: transparent background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-description {
            font-weight: 500;
        }

        /* Enhanced Filter Controls */
        .controls-container {
            background: linear-gradient(135deg, #ffffff 0%, #fafafa 100%);
            padding: 1.75rem;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.5rem;
        }

        .filters-container {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            padding: 1.75rem;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 10;
            overflow: hidden;
            /* Stable container regardless of sidebar state */
            width: 100%;
            box-sizing: border-box;
        }

        .filters-form {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: auto auto auto;
            grid-template-areas:
                "search search search search"
                "f1 f2 f3 f4"
                ". . . actions";
            column-gap: 1rem;
            row-gap: 1rem;
            align-items: end;
            position: relative;
            /* Ensure stable grid width regardless of sidebar state */
            width: 100%;
            box-sizing: border-box;
        }

        /* Search Section - Full Width */
        .search-section {
            width: 100%;
            grid-area: search;
        }

        .search-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-input-wrapper {
            position: relative;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #9ca3af;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.9375rem;
            font-weight: 500;
            color: #1f2937;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fafbfc;
        }

        .search-input:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .search-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
            background: #ffffff;
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        /* Bottom Section: Filters + Actions */
        .bottom-section {
            display: contents;
        }

        /* Filters Grid */
        .filters-grid {
            display: contents;
        }

        /* Place 4 filter groups into the second row (f1..f4) */
        .filters-grid>.filter-group:nth-child(1) {
            grid-area: f1;
        }

        .filters-grid>.filter-group:nth-child(2) {
            grid-area: f2;
        }

        .filters-grid>.filter-group:nth-child(3) {
            grid-area: f3;
        }

        .filters-grid>.filter-group:nth-child(4) {
            grid-area: f4;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            /* Ensure filter groups scale properly */
            min-width: 0;
            width: 100%;
        }

        .filter-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Custom Filter Dropdown Styling */
        .filter-dropdown {
            position: relative;
            width: 100%;
            z-index: 100;
        }

        .filter-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0 1rem;
            height: 48px;
            /* unify control height */
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            background: #fafbfc;
            color: #1f2937;
            font-size: 0.9375rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: left;
        }

        .filter-trigger:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .filter-trigger:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
            background: #ffffff;
        }

        .filter-trigger-caret {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            color: #9ca3af;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-left: 0.5rem;
        }

        .filter-dropdown.open .filter-trigger-caret {
            transform: rotate(180deg);
        }

        .filter-menu {
            position: fixed;
            background: #ffffff;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            list-style: none;
            margin: 0;
            padding: 0.5rem;
            z-index: 9999;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            visibility: hidden;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .filter-dropdown.open .filter-menu {
            max-height: 300px;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            overflow-y: auto;
        }

        .filter-option {
            list-style: none;
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 8px;
            font-size: 0.9375rem;
            font-weight: 500;
            color: #4b5563;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .filter-option:hover {
            background: #f0f4ff;
            color: #6366f1;
            transform: translateX(2px);
        }

        .filter-option[data-selected="true"] {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .filter-option[data-selected="true"]:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            transform: translateX(2px);
        }

        /* Smooth scrollbar for dropdown menu */
        .filter-menu::-webkit-scrollbar {
            width: 4px;
        }

        .filter-menu::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .filter-menu::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .filter-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        /* Actions Buttons */
        .actions-buttons {
            display: flex;
            gap: 0.875rem;
            justify-content: flex-end;
            align-items: center;
            padding-top: 0.25rem;
            grid-area: actions;
            min-height: 48px;
            /* ensure consistent block height */
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            padding: 0 1.75rem;
            height: 48px;
            /* unify button height */
            border-radius: 10px;
            font-size: 0.9375rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            text-decoration: none;
            border: none;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(51, 65, 85, 0.25);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.35);
        }

        .btn-outline {
            background: #ffffff;
            color: #64748b;
            border: 1.5px solid #cbd5e1;
        }

        .btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #475569;
        }

        .btn-icon {
            width: 24px;
            height: 24px;
            stroke-width: 2.5;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            flex-shrink: 0;
        }

        /* Filter icon animation (Terapkan button) */
        .btn-icon.filter-icon {
            stroke: currentColor;
        }

        .btn-secondary:hover .filter-icon {
            animation: filterPulse 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes filterPulse {
            0% {
                transform: scale(1) rotate(0deg);
            }

            50% {
                transform: scale(1.15) rotate(5deg);
            }

            100% {
                transform: scale(1) rotate(0deg);
            }
        }

        /* X icon animation (Hapus Filter button) */
        .btn-icon.x-icon {
            stroke: currentColor;
        }

        .btn-outline:hover .x-icon {
            animation: xRotate 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes xRotate {
            0% {
                transform: rotate(0deg) scale(1);
            }

            100% {
                transform: rotate(90deg) scale(1.1);
            }
        }

        /* Responsive - Keep 4-column layout stable across sidebar states */
        @media (max-width: 1920px) {
            .filters-form {
                grid-template-columns: repeat(4, 1fr);
                grid-template-areas:
                    "search search search search"
                    "f1 f2 f3 f4"
                    ". . . actions";
            }
        }

        @media (max-width: 1280px) {
            .filters-form {
                grid-template-columns: repeat(4, 1fr);
                grid-template-areas:
                    "search search search search"
                    "f1 f2 f3 f4"
                    ". . . actions";
            }
        }

        @media (max-width: 1024px) {
            .filters-form {
                grid-template-columns: repeat(4, 1fr);
                grid-template-areas:
                    "search search search search"
                    "f1 f2 f3 f4"
                    ". . . actions";
            }
        }

        @media (max-width: 768px) {
            .filters-form {
                grid-template-columns: repeat(2, 1fr);
                grid-template-areas:
                    "search search"
                    "f1 f2"
                    "f3 f4"
                    ". actions";
            }
        }

        @media (max-width: 640px) {
            .filters-container {
                padding: 1.5rem;
            }

            .filters-form {
                grid-template-columns: 1fr;
                grid-template-areas:
                    "search"
                    "f1"
                    "f2"
                    "f3"
                    "f4"
                    "actions";
            }

            .actions-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Data Faktur</h1>
                <p class="page-description">
                    AutoTax - Kelola dan tinjau semua data yang telah diproses
                </p>
            </div>
            <a href="{{ route('faktur_in.upload') }}" class="btn btn-primary">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Upload Baru</span>
            </a>
        </div>


        <!-- Statistics Cards -->
        <div class="stats-container">
            @php
                // SEMUA USER MELIHAT SEMUA DATA - tidak ada filter berdasarkan user_id
                $baseQuery = \App\Models\Faktur::query();
                $totalFakturs = (clone $baseQuery)->count();
                $creditedCount = (clone $baseQuery)->where('status_faktur', 'CREDITED')->count();
                $uncreditedCount = (clone $baseQuery)->where('status_faktur', 'UNCREDITED')->count();
                // PENDING: status_faktur = 'PENDING' (termasuk default ketika statusFakturCoretax kosong)
                // ATAU status_faktur = 'INVALID' (data lama sebelum perubahan logic)
                $pendingCount = (clone $baseQuery)->whereIn('status_faktur', ['PENDING', 'INVALID'])->count();
                $validCount = (clone $baseQuery)->where('score', '7/7')->count();
                $invalidCount = (clone $baseQuery)->where('score', '!=', '7/7')->count();

                // Get all users who have uploaded data
                $uploaders = \App\Models\User::whereIn(
                    'id',
                    \App\Models\Faktur::whereNotNull('uploaded_by')->distinct()->pluck('uploaded_by'),
                )->get();

                // Get all users who have performed actions
                $actionUsers = \App\Models\User::whereIn(
                    'id',
                    \App\Models\Faktur::whereNotNull('action_by_user_id')->distinct()->pluck('action_by_user_id'),
                )->get();
            @endphp <div class="stat-card stat-credited">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">CREDITED</div>
                    <div class="stat-value">{{ $creditedCount }}</div>
                </div>
            </div>

            <div class="stat-card stat-uncredited">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">UNCREDITED</div>
                    <div class="stat-value">{{ $uncreditedCount }}</div>
                </div>
            </div>

            <div class="stat-card stat-pending">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">PENDING</div>
                    <div class="stat-value">{{ $pendingCount }}</div>
                </div>
            </div>

            <div class="stat-card stat-valid">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">VALID</div>
                    <div class="stat-value">{{ $validCount }}</div>
                </div>
            </div>

            <div class="stat-card stat-invalid">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="stat-content">
                    <div class="stat-label">INVALID</div>
                    <div class="stat-value">{{ $invalidCount }}</div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-container">
            <form id="filterForm" class="filters-form">
                <!-- Search Section - Full Width -->
                <div class="search-section">
                    <label class="search-label">Cari</label>
                    <div class="search-input-wrapper">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" class="search-input"
                            placeholder="Cari berdasarkan nomor Faktur, NPWP, nama..." value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Bottom Section: Filters Grid + Action Buttons -->
                <div class="bottom-section">
                    <!-- Filters Grid -->
                    <div class="filters-grid">
                        <!-- Status Filter Dropdown -->
                        <div class="filter-group">
                            <label class="filter-label">Status</label>
                            <div class="filter-dropdown" data-filter="status">
                                <button type="button" class="filter-trigger" data-trigger>
                                    <span>Semua Status</span>
                                    <svg class="filter-trigger-caret" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </button>
                                <ul class="filter-menu" data-menu>
                                    <li class="filter-option" data-value="" data-selected="true"
                                        data-text="Semua Status">Semua Status</li>
                                    <li class="filter-option" data-value="PENDING" data-text="Pending">Pending</li>
                                    <li class="filter-option" data-value="CREDITED" data-text="Credited">Credited</li>
                                    <li class="filter-option" data-value="UNCREDITED" data-text="Uncredited">Uncredited
                                    </li>
                                </ul>
                                <input type="hidden" name="status" value="{{ request('status') }}" data-input>
                            </div>
                        </div>

                        <!-- Validasi Filter Dropdown -->
                        <div class="filter-group">
                            <label class="filter-label">Validasi</label>
                            <div class="filter-dropdown" data-filter="validation">
                                <button type="button" class="filter-trigger" data-trigger>
                                    <span>Semua Validasi</span>
                                    <svg class="filter-trigger-caret" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </button>
                                <ul class="filter-menu" data-menu>
                                    <li class="filter-option" data-value="" data-selected="true"
                                        data-text="Semua Validasi">Semua Validasi</li>
                                    <li class="filter-option" data-value="VALID" data-text="Valid">Valid</li>
                                    <li class="filter-option" data-value="INVALID" data-text="Invalid">Invalid</li>
                                </ul>
                                <input type="hidden" name="validation" value="{{ request('validation') }}" data-input>
                            </div>
                        </div>

                        <!-- Uploaded By Filter Dropdown -->
                        <div class="filter-group">
                            <label class="filter-label">Uploaded By</label>
                            <div class="filter-dropdown" data-filter="uploaded_by">
                                <button type="button" class="filter-trigger" data-trigger>
                                    <span>Semua User</span>
                                    <svg class="filter-trigger-caret" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </button>
                                <ul class="filter-menu" data-menu>
                                    <li class="filter-option" data-value="" data-selected="true"
                                        data-text="Semua User">Semua User</li>
                                    @foreach ($uploaders as $uploader)
                                        <li class="filter-option" data-value="{{ $uploader->id }}"
                                            data-text="{{ $uploader->name }}">{{ $uploader->name }}</li>
                                    @endforeach
                                </ul>
                                <input type="hidden" name="uploaded_by" value="{{ request('uploaded_by') }}"
                                    data-input>
                            </div>
                        </div>

                        <!-- Action By Filter Dropdown -->
                        <div class="filter-group">
                            <label class="filter-label">Action By</label>
                            <div class="filter-dropdown" data-filter="action_by">
                                <button type="button" class="filter-trigger" data-trigger>
                                    <span>Semua User</span>
                                    <svg class="filter-trigger-caret" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </button>
                                <ul class="filter-menu" data-menu>
                                    <li class="filter-option" data-value="" data-selected="true"
                                        data-text="Semua User">Semua User</li>
                                    @foreach ($actionUsers as $actionUser)
                                        <li class="filter-option" data-value="{{ $actionUser->id }}"
                                            data-text="{{ $actionUser->name }}">{{ $actionUser->name }}</li>
                                    @endforeach
                                </ul>
                                <input type="hidden" name="action_by" value="{{ request('action_by') }}" data-input>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="actions-buttons">
                        <button type="submit" class="btn btn-secondary">
                            <svg class="btn-icon filter-icon" viewBox="0 0 24 24" fill="none" stroke="white"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>Terapkan</span>
                        </button>

                        @if (request('search') || request('status') || request('validation') || request('uploaded_by') || request('action_by'))
                            <a href="{{ route('faktur_in.index') }}" class="btn btn-outline">
                                <svg class="btn-icon x-icon" viewBox="0 0 24 24" fill="none" stroke="#64748b"
                                    stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Hapus Filter</span>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="table-container">
            @if ($fakturs->count() > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th style="text-align: center;">No Faktur</th>
                                <th style="text-align: center;">Nama Penjual</th>
                                <th style="text-align: center;">NPWP Penjual</th>
                                <th style="text-align: center;">Tanggal Faktur</th>
                                <th style="text-align: center;">Harga Jual</th>
                                <th style="text-align: center;">PPN</th>
                                <th style="text-align: center;">Score</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Uploaded By</th>
                                <th style="text-align: center;">Action By</th>
                                <th style="text-align: center;">Tanggal Compare</th>
                                <th style="text-align: center;">Approval</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fakturs as $faktur)
                                @php
                                    $scoreValue = intval(explode('/', $faktur->score)[0]);
                                    $isScoreBelow7 = $scoreValue < 7;
                                @endphp
                                <tr>
                                    <td style="text-align: center;">
                                        <input type="checkbox" class="faktur-checkbox" value="{{ $faktur->id }}">
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-primary">{{ $faktur->nomor_faktur }}</div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary">{{ $faktur->nama_penjual ?? '-' }}</div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary">{{ $faktur->npwp_penjual }}</div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary">{{ $faktur->tanggal_faktur->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-primary">Rp
                                            {{ number_format($faktur->harga_jual, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary">Rp {{ number_format($faktur->ppn, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <span
                                            class="score-badge {{ $faktur->score == '7/7' ? 'score-perfect' : 'score-partial' }}">
                                            {{ $faktur->formatted_score }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        @php
                                            // Mapping INVALID dan PENDING -> PENDING untuk display
                                            // Karena INVALID adalah status lama untuk data tanpa statusFakturCoretax
                                            $displayStatus = in_array($faktur->status_faktur, ['INVALID', 'PENDING'])
                                                ? 'PENDING'
                                                : $faktur->status_faktur;
                                            $statusClass = in_array($faktur->status_faktur, ['INVALID', 'PENDING'])
                                                ? 'pending'
                                                : strtolower($faktur->status_faktur);
                                        @endphp
                                        <span class="status-badge status-{{ $statusClass }}">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary" style="font-size: 0.75rem;">
                                            {{ $faktur->uploader->name ?? '-' }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary" style="font-size: 0.75rem;">
                                            {{ $faktur->actionBy->name ?? '-' }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="cell-secondary">{{ $faktur->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="approval-buttons">
                                            @if ($faktur->status_faktur === 'CREDITED')
                                                <!-- Jika CREDITED, tampilkan UNCREDITED dan PENDING -->
                                                <button type="button"
                                                    class="btn-approval btn-uncredited {{ $isScoreBelow7 ? 'disabled' : '' }}"
                                                    data-id="{{ $faktur->id }}" data-status="UNCREDITED"
                                                    title="Set Uncredited" {{ $isScoreBelow7 ? 'disabled' : '' }}>
                                                    UNCREDITED
                                                </button>
                                                <button type="button"
                                                    class="btn-approval btn-pending {{ $isScoreBelow7 ? 'disabled' : '' }}"
                                                    data-id="{{ $faktur->id }}" data-status="PENDING"
                                                    title="Set Pending" {{ $isScoreBelow7 ? 'disabled' : '' }}>
                                                    PENDING
                                                </button>
                                            @elseif ($faktur->status_faktur === 'UNCREDITED')
                                                <!-- Jika UNCREDITED, tampilkan CREDITED dan PENDING -->
                                                <button type="button"
                                                    class="btn-approval btn-credited {{ $isScoreBelow7 ? 'disabled' : '' }}"
                                                    data-id="{{ $faktur->id }}" data-status="CREDITED"
                                                    title="Set Credited" {{ $isScoreBelow7 ? 'disabled' : '' }}>
                                                    CREDITED
                                                </button>
                                                <button type="button"
                                                    class="btn-approval btn-pending {{ $isScoreBelow7 ? 'disabled' : '' }}"
                                                    data-id="{{ $faktur->id }}" data-status="PENDING"
                                                    title="Set Pending" {{ $isScoreBelow7 ? 'disabled' : '' }}>
                                                    PENDING
                                                </button>
                                            @else
                                                <!-- Jika PENDING atau INVALID, tampilkan hanya CREDITED -->
                                                <button type="button"
                                                    class="btn-approval btn-credited {{ $isScoreBelow7 ? 'disabled' : '' }}"
                                                    data-id="{{ $faktur->id }}" data-status="CREDITED"
                                                    title="Set Credited" {{ $isScoreBelow7 ? 'disabled' : '' }}>
                                                    CREDITED
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="action-buttons">
                                            <button type="button" class="btn-icon-action btn-view"
                                                data-id="{{ $faktur->id }}" title="Lihat Detail">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>

                                            @if (!empty($faktur->approval_sign))
                                                <a href="{{ $faktur->approval_sign }}" target="_blank"
                                                    rel="noopener noreferrer" class="btn-icon-action btn-download"
                                                    title="Download Approval Sign">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M8 12l4 4m0 0l4-4m-4 4V4" />
                                                    </svg>
                                                </a>
                                            @endif

                                            <button type="button" class="btn-icon-action btn-delete"
                                                data-id="{{ $faktur->id }}" title="Hapus">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination and Per Page Controls -->
                <div class="table-footer">
                    <div class="per-page-control">
                        <label for="perPageSelect">Data per halaman:</label>
                        <div class="per-page-dropdown" id="perPageDropdown">
                            <button type="button" class="per-page-trigger" id="perPageSelect" aria-haspopup="listbox"
                                aria-expanded="false">
                                <span class="per-page-current"
                                    data-current>{{ request('per_page', 5) == 'all' ? 'All Data' : request('per_page', 5) }}</span>
                                <svg class="per-page-caret" width="12" height="12" viewBox="0 0 12 12"
                                    aria-hidden="true">
                                    <path fill="#9ca3af" d="M6 8L2 4h8z" />
                                </svg>
                            </button>
                            <ul class="per-page-menu" role="listbox" tabindex="-1">
                                <li role="option" data-value="5"
                                    class="per-page-option {{ request('per_page', 5) == 5 ? 'selected' : '' }}">5</li>
                                <li role="option" data-value="10"
                                    class="per-page-option {{ request('per_page') == 10 ? 'selected' : '' }}">10</li>
                                <li role="option" data-value="20"
                                    class="per-page-option {{ request('per_page') == 20 ? 'selected' : '' }}">20</li>
                                <li role="option" data-value="50"
                                    class="per-page-option {{ request('per_page') == 50 ? 'selected' : '' }}">50</li>
                                <li role="option" data-value="100"
                                    class="per-page-option {{ request('per_page') == 100 ? 'selected' : '' }}">100</li>
                                <li role="option" data-value="500"
                                    class="per-page-option {{ request('per_page') == 500 ? 'selected' : '' }}">500</li>
                                <li role="option" data-value="all"
                                    class="per-page-option {{ request('per_page') == 'all' ? 'selected' : '' }}">All Data
                                </li>
                            </ul>
                        </div>
                    </div>

                    @if ($fakturs->hasPages())
                        <div class="pagination-wrapper">
                            {{ $fakturs->links('vendor.pagination.custom') }}
                        </div>
                    @endif

                    <div class="showing-info">
                        @if (request('per_page') != 'all')
                            <span class="showing-text">
                                {{ $fakturs->firstItem() ?? 0 }} - {{ $fakturs->lastItem() ?? 0 }} dari
                                {{ $fakturs->total() }}
                            </span>
                        @else
                            <span class="showing-text">
                                {{ $fakturs->count() }} data
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="empty-state-title">Tidak ada faktur</h3>
                    <p class="empty-state-description">Mulai dengan mengupload faktur pertama Anda</p>
                    <a href="{{ route('faktur_in.upload') }}"
                        class="btn btn-primary {{ request()->routeIs('faktur_in.index', 'faktur_in.upload') ? 'active' : '' }}">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span>Upload Faktur</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Detail Modal -->
        <div id="detailModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content modal-large">
                <div class="modal-header">
                    <h2 class="modal-title">Detail Faktur</h2>
                    <button type="button" class="modal-close" onclick="closeDetailModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="detailContent"></div>
                </div>
            </div>
        </div>

        <!-- Change Status Modal -->
        <div id="statusModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Ubah Status Faktur</h2>
                    <button type="button" class="modal-close" onclick="closeStatusModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="statusForm">
                        <input type="hidden" id="statusFakturId" name="faktur_id">
                        <div class="form-group">
                            <label class="form-label">Pilih Status Baru</label>
                            <div class="status-options">
                                <label class="status-option">
                                    <input type="radio" name="status" value="CREDITED">
                                    <div class="status-option-content">
                                        <span class="status-badge status-credited">CREDITED</span>
                                        <p class="status-option-description">Status dari Coretax menunjukkan invoice
                                            valid
                                            dan telah dikreditkan</p>
                                    </div>
                                </label>
                                <label class="status-option">
                                    <input type="radio" name="status" value="UNCREDITED">
                                    <div class="status-option-content">
                                        <span class="status-badge status-uncredited">UNCREDITED</span>
                                        <p class="status-option-description">Status dari Coretax menunjukkan invoice
                                            valid
                                            tapi belum dikreditkan</p>
                                    </div>
                                </label>
                                <label class="status-option">
                                    <input type="radio" name="status" value="PENDING">
                                    <div class="status-option-content">
                                        <span class="status-badge status-pending">PENDING</span>
                                        <p class="status-option-description">Status dari Coretax menunjukkan INVALID
                                            atau
                                            belum divalidasi</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="submitStatusChange()">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Perbarui Status</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Hapus Faktur</h2>
                    <button type="button" class="modal-close" onclick="closeDeleteModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="delete-confirmation">
                        <svg class="delete-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <h3>Apakah Anda yakin?</h3>
                        <p>Tindakan ini tidak dapat dibatalkan. Faktur akan dihapus secara permanen.</p>
                        <input type="hidden" id="deleteFakturId">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Hapus</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Global thin scrollbar styling */
        html {
            scrollbar-width: thin;
            /* Firefox */
            scrollbar-color: #cbd5e1 transparent;
            /* thumb and track */
        }

        /* WebKit-based browsers (Chrome, Edge, Safari) */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        /* Table Footer Layout */
        .table-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #fff;
            border-top: 1px solid #e5e7eb;
            gap: 30px;
            flex-wrap: wrap;
            position: relative;
            overflow: visible;
        }

        .per-page-control {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 1000;
        }

        .per-page-control label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        /* Custom Per-Page Dropdown - Completely Rebuilt */
        .per-page-dropdown {
            position: relative;
            width: 120px;
        }

        .per-page-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: #ffffff;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
        }

        /* native filter selects remain unchanged */

        .per-page-trigger:hover {
            border-color: #6366f1;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        }

        .per-page-trigger:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .per-page-caret {
            flex-shrink: 0;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .per-page-dropdown.open .per-page-caret {
            transform: rotate(180deg);
        }

        /* Dropdown Menu with Smooth Animation */
        .per-page-menu {
            position: fixed;
            background: #ffffff;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 8px;
            margin: 0;
            list-style: none;
            z-index: 500;
            min-width: 120px;

            /* Animation properties */
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px) scale(0.95);
            transition: opacity 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                visibility 0s 0.25s;
            transform-origin: bottom center;
            pointer-events: none;
        }

        .per-page-dropdown.open .per-page-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            transition: opacity 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                visibility 0s 0s;
            pointer-events: auto;
        }

        /* Option Items */
        .per-page-option {
            list-style: none;
            padding: 0;
            margin: 0 0 6px 0;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 14px;
            color: #374151;
            font-weight: 500;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.2s ease;
            user-select: none;
        }

        .per-page-option:last-child {
            margin-bottom: 0;
        }

        .per-page-option:hover {
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            color: #6366f1;
            transform: scale(1.02);
        }

        .per-page-option.selected {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .per-page-option.selected:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            transform: scale(1.02);
        }

        .showing-info {
            display: flex;
            align-items: center;
        }

        .showing-text {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        /* Custom Pagination Styles */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
        }

        .custom-pagination {
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 12px;
            align-items: center;
        }

        .page-item {
            display: inline-block;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        /* Previous/Next Navigation Buttons */
        .page-nav {
            width: 40px;
            height: 40px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            color: #4f46e5;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-nav:hover:not(.page-item.disabled .page-nav) {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transform: translateY(-2px);
        }

        .page-item.disabled .page-nav {
            background-color: #fafafa;
            color: #d1d5db;
            border-color: #f3f4f6;
            cursor: not-allowed;
            box-shadow: none;
        }

        .page-item.disabled .page-nav:hover {
            transform: none;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            stroke-width: 2.5;
        }

        /* Go to Page Input */
        .page-input-wrapper {
            margin: 0;
        }

        .goto-page {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 40px;
            padding: 0 16px;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .goto-page:hover {
            background: linear-gradient(135deg, #f9fafb 0%, #ffffff 100%);
            border-color: #c7d2fe;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.12);
            transform: translateY(-1px);
        }

        .goto-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            white-space: nowrap;
        }

        .page-input {
            width: 50px;
            height: 28px;
            padding: 0 8px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            color: #1f2937;
            text-align: center;
            background-color: #ffffff;
            font-weight: 600;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-input:hover {
            background-color: #f9fafb;
            border-color: #c7d2fe;
        }

        .page-input:focus {
            outline: none;
            background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);
            color: #4f46e5;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .goto-separator {
            font-size: 15px;
            color: #d1d5db;
            font-weight: 300;
            margin: 0 -2px;
        }

        .goto-total {
            font-size: 14px;
            color: #1f2937;
            font-weight: 600;
            min-width: 20px;
            text-align: center;
        }

        /* Remove spinner arrows from number input */
        .page-input::-webkit-inner-spin-button,
        .page-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .page-input[type=number] {
            -moz-appearance: textfield;
        }

        /* Responsive Pagination */
        @media (max-width: 1024px) {
            .table-footer {
                justify-content: center;
                text-align: center;
            }

            .pagination-wrapper {
                order: -1;
                flex: 100%;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 768px) {
            .table-footer {
                padding: 15px;
                gap: 15px;
            }

            .pagination {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-nav {
                padding: 9px 16px;
            }

            .nav-icon {
                width: 16px;
                height: 16px;
            }

            .nav-text {
                font-size: 13px;
            }

            .per-page-control,
            .showing-info {
                font-size: 13px;
            }

            .page-input {
                width: 45px;
                height: 30px;
                font-size: 14px;
            }

            .goto-page {
                padding: 9px 16px;
                gap: 8px;
            }

            .goto-label,
            .goto-pages-label {
                font-size: 13px;
            }

            .goto-total {
                font-size: 14px;
            }

            .goto-separator {
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .table-footer {
                padding: 12px;
            }

            .pagination {
                gap: 10px;
            }

            .page-nav {
                padding: 8px 14px;
            }

            .nav-icon {
                width: 14px;
                height: 14px;
            }

            .nav-text {
                font-size: 12px;
            }

            .per-page-control label,
            .showing-text {
                font-size: 12px;
            }

            .per-page-select {
                padding: 6px 10px;
                font-size: 12px;
            }

            .page-input {
                width: 42px;
                height: 28px;
                font-size: 13px;
            }

            .goto-page {
                padding: 8px 14px;
                gap: 7px;
            }

            .goto-label,
            .goto-pages-label {
                font-size: 12px;
            }

            .goto-total {
                font-size: 13px;
            }

            .goto-separator {
                font-size: 14px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('js/fakturs.js') }}"></script>
    <script>
        // Enhanced dropdown with smooth animations and fixed positioning
        (function() {
            const dropdown = document.getElementById('perPageDropdown');
            if (!dropdown) {
                console.error('Dropdown element not found');
                return;
            }

            const trigger = dropdown.querySelector('.per-page-trigger');
            const current = dropdown.querySelector('[data-current]');
            const menu = dropdown.querySelector('.per-page-menu');
            const options = dropdown.querySelectorAll('.per-page-option');

            if (!trigger || !menu) {
                console.error('Dropdown elements missing');
                return;
            }

            console.log('Dropdown initialized');

            function positionMenu() {
                const rect = trigger.getBoundingClientRect();
                const menuHeight = 350; // fixed estimate for consistency

                // Calculate position above trigger
                const top = rect.top - menuHeight - 8;
                const left = rect.left;
                const width = rect.width;

                // Apply fixed positioning
                menu.style.left = left + 'px';
                menu.style.top = Math.max(10, top) + 'px';
                menu.style.width = width + 'px';
            }

            function open() {
                console.log('Opening dropdown');
                // Position first
                menu.style.position = 'fixed';
                positionMenu();
                // Force visible state immediately to avoid CSS race conditions
                menu.style.opacity = '1';
                menu.style.visibility = 'visible';
                menu.style.pointerEvents = 'auto';

                // Add open class for animation styles
                dropdown.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');

                // Prevent body scroll
                document.body.style.overflow = 'hidden';
            }

            function close() {
                console.log('Closing dropdown');
                dropdown.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
                // Hide panel explicitly
                menu.style.opacity = '';
                menu.style.visibility = '';
                menu.style.pointerEvents = '';
                // Re-enable body scroll
                document.body.style.overflow = '';
            }

            function changePerPage(perPage) {
                const url = new URL(window.location.href);
                url.searchParams.set('per_page', perPage);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            }

            // Toggle dropdown
            trigger.addEventListener('click', (e) => {
                console.log('Trigger clicked');
                e.preventDefault();
                e.stopPropagation();
                const isOpen = dropdown.classList.contains('open');
                if (isOpen) {
                    close();
                } else {
                    open();
                }
            });

            // Handle option selection
            options.forEach(opt => {
                opt.addEventListener('click', (e) => {
                    console.log('Option clicked:', opt.getAttribute('data-value'));
                    e.preventDefault();
                    e.stopPropagation();
                    const value = opt.getAttribute('data-value');

                    // Update display
                    if (current) {
                        current.textContent = value === 'all' ? 'All Data' : value;
                    }

                    // Update selected state
                    options.forEach(o => o.classList.remove('selected'));
                    opt.classList.add('selected');

                    // Close and navigate
                    close();
                    setTimeout(() => changePerPage(value), 200);
                });
            });

            // Close on outside click
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    close();
                }
            });

            // Close on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && dropdown.classList.contains('open')) {
                    close();
                }
            });

            // Reposition on window resize
            let resizeTimeout;
            window.addEventListener('resize', () => {
                if (dropdown.classList.contains('open')) {
                    clearTimeout(resizeTimeout);
                    resizeTimeout = setTimeout(() => {
                        positionMenu();
                    }, 100);
                }
            });

            // Reposition on scroll
            let scrollTimeout;
            window.addEventListener('scroll', () => {
                if (dropdown.classList.contains('open')) {
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        positionMenu();
                    }, 10);
                }
            }, true);
        })();

        // Status & Validasi restored to native selects

        // Note: Status & Validasi filters use native selects as requested

        // Custom Filter Dropdown Handler
        (function() {
            const filterDropdowns = document.querySelectorAll('[data-filter]');

            function closeAll() {
                filterDropdowns.forEach(dropdown => {
                    dropdown.classList.remove('open');
                });
            }

            function closeDropdown(el) {
                el.classList.remove('open');
            }

            function positionMenu(trigger, menu) {
                const triggerRect = trigger.getBoundingClientRect();
                const menuHeight = Math.min(300, menu.scrollHeight);

                let top = triggerRect.bottom + 8; // 8px gap below trigger
                let left = triggerRect.left;
                let width = triggerRect.width;

                // Check if menu goes below viewport, position above if needed
                if (top + menuHeight > window.innerHeight - 20) {
                    top = triggerRect.top - menuHeight - 8;
                }

                menu.style.left = left + 'px';
                menu.style.top = top + 'px';
                menu.style.width = width + 'px';
            }

            filterDropdowns.forEach(dropdown => {
                const trigger = dropdown.querySelector('[data-trigger]');
                const menu = dropdown.querySelector('[data-menu]');
                const options = dropdown.querySelectorAll('[data-value]');
                const input = dropdown.querySelector('[data-input]');
                const triggerText = trigger.querySelector('span');

                // Initialize with stored value
                if (input && input.value) {
                    options.forEach(opt => {
                        if (opt.getAttribute('data-value') === input.value) {
                            opt.setAttribute('data-selected', 'true');
                            triggerText.textContent = opt.getAttribute('data-text');
                        } else {
                            opt.setAttribute('data-selected', 'false');
                        }
                    });
                } else {
                    // Set first option as selected if no value
                    if (options[0]) {
                        options[0].setAttribute('data-selected', 'true');
                    }
                }

                // Toggle dropdown
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();

                    const isOpen = dropdown.classList.contains('open');
                    closeAll();

                    if (!isOpen) {
                        dropdown.classList.add('open');
                        // Position menu after adding open class
                        setTimeout(() => {
                            positionMenu(trigger, menu);
                        }, 0);
                    }
                });

                // Handle option selection
                options.forEach(option => {
                    option.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();

                        // Update hidden input
                        if (input) {
                            input.value = option.getAttribute('data-value');
                        }

                        // Update selected state
                        options.forEach(opt => {
                            opt.setAttribute('data-selected', opt === option ? 'true' :
                                'false');
                        });

                        // Update button text
                        triggerText.textContent = option.getAttribute('data-text');

                        // Close dropdown
                        closeDropdown(dropdown);
                    });
                });

                // Close on click outside
                document.addEventListener('click', (e) => {
                    if (!dropdown.contains(e.target) && !menu.contains(e.target)) {
                        closeDropdown(dropdown);
                    }
                });

                //  Close on Escape
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && dropdown.classList.contains('open')) {
                        closeAll();
                    }
                });

                // Reposition on scroll and resize
                window.addEventListener('scroll', () => {
                    if (dropdown.classList.contains('open')) {
                        positionMenu(trigger, menu);
                    }
                }, true);

                window.addEventListener('resize', () => {
                    if (dropdown.classList.contains('open')) {
                        positionMenu(trigger, menu);
                    }
                });
            });
        })();
    </script>
@endpush
