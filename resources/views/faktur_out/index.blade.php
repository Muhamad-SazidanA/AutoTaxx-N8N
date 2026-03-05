@extends('layouts.app')

@section('title', 'Data Faktur - AutoTax')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faktur_out/index.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/faktur_out/statistics-table.css') }}?v={{ time() }}">
    <style>
        /* Enhanced Dashboard Styling */
        /* Enhanced Dashboard Styling - Split Header */
        .page-header {
            background: transparent;
            padding: 0;
            padding-right: 2px;
            /* Prevent edge-case scrolling */
            border: none;
            box-shadow: none;
            margin-bottom: -1px;
            /* Slight overlap to connect tab */
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            position: relative;
            z-index: 10;
            overflow: visible;
            /* Allow tab overlap, prevent internal scrollbars */
        }

        .header-tab {
            background: #002070;
            padding: 0.5rem 1.25rem;
            /* Slimmer padding */
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            /* Strong downward shadow */
            /* Ensure text inside is white */
            color: #ffffff;
            height: 42px;
            /* Fixed height for consistency */
            box-sizing: border-box;
        }

        .header-tab .page-title {
            margin-bottom: 0;
        }

        .page-title {
            color: #ffffff;
            font-size: 0.95rem;
            /* Slightly smaller for slimmer look */
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            /* Increased spacing for balance */
            line-height: 1;
            /* Ensure centering */
        }

        /* Header Button - Blue Action Style (Standalone) */
        /* Header Button - Tab Style (Right) */
        .btn-header-action {
            background: linear-gradient(45deg, #002276, #0044cc, #002276);
            background-size: 200% auto;
            background-position: 0% 50%;
            color: #ffffff;
            border: none;
            padding: 0.5rem 1.25rem;
            /* Match header-tab padding */
            font-size: 0.8125rem;
            /* Slightly smaller text */
            border-radius: 12px 12px 0 0;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: background-position 0.5s ease;
            text-decoration: none;
            margin-bottom: -1px;
            /* Align flush with bottom, overlapping border */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            /* Strong downward shadow */
            height: 42px;
            /* Fixed height for consistency */
            box-sizing: border-box;
            overflow: hidden;
            /* Prevent scrollbar artifacts */
            white-space: nowrap;
            /* Ensure text doesn't wrap */
            cursor: pointer;
        }

        .btn-header-action:hover {
            background-position: 100% 50%;
        }

        .btn-header-action:active {
            background-position: 0% 50%;
            /* Reset or specific active state */
        }

        .btn-header-action svg {
            width: 18px;
            height: 18px;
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
            border-color: #002276;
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
            border-color: #002276;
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
            color: #002276;
            transform: translateX(2px);
        }

        .filter-option[data-selected="true"] {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .filter-option[data-selected="true"]:hover {
            background: linear-gradient(135deg, #002070 0%, #4338ca 100%);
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
            background: linear-gradient(135deg, #002276 0%, #059669 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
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

        .data-table-container {
            background: #ffffff;
            /* Top-left is 0 for tab connection, others rounded */
            border-radius: 0 12px 12px 12px;
            border: 1px solid #e5e7eb;
            /* border-top: none; -- Removed this so we have a border where the tab isn't */
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            /* Important: z-index lower than header tab to allow overlap */
            position: relative;
            z-index: 1;
        }

        /* Tab Navigation */
        .table-tabs {
            display: flex;
            align-items: center;
            gap: 0;
            padding: 0 0.5rem;
            /* Smaller padding when sidebar open */
            border-bottom: 1px solid #e5e7eb;
            background: #fafbfc;
            flex-wrap: nowrap;
        }

        /* More padding when sidebar is collapsed */
        .sidebar-collapsed .table-tabs {
            padding: 0 1rem;
        }

        .table-tab {
            padding: 0.875rem 0.5rem;
            /* Smaller padding when sidebar open */
            font-size: 0.75rem;
            /* Smaller font when sidebar open */
            font-weight: 500;
            color: #6b7280;
            background: transparent;
            border: none;
            cursor: pointer;
            position: relative;
            transition: color 0.2s ease, padding 0.3s ease, font-size 0.3s ease;
            /* Smooth transition */
            white-space: nowrap;
        }

        /* Restore padding and font size when sidebar is collapsed for a wider view */
        .sidebar-collapsed .table-tab {
            padding: 0.875rem 1.25rem;
            font-size: 0.8125rem;
        }

        /* Tab count - smaller when sidebar open */
        .table-tab .tab-count {
            font-size: 0.7rem;
        }

        .sidebar-collapsed .table-tab .tab-count {
            font-size: inherit;
        }

        .table-tab:hover {
            color: #002070;
        }

        .table-tab.active {
            color: #002070;
            font-weight: 600;
        }

        .table-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #002070;
        }

        .table-controls {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            /* Smaller gap when sidebar open */
            margin-left: auto;
            padding: 0.5rem 0;
            flex-shrink: 0;
        }

        .sidebar-collapsed .table-controls {
            gap: 0.5rem;
        }

        .table-control-btn {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.4rem 0.5rem;
            /* Smaller when sidebar open */
            font-size: 0.75rem;
            font-weight: 500;
            color: #374151;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar-collapsed .table-control-btn {
            padding: 0.5rem 0.75rem;
            font-size: 0.8125rem;
            gap: 0.375rem;
        }

        .table-control-btn:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
        }

        .table-control-btn svg {
            width: 14px;
            height: 14px;
        }

        .sidebar-collapsed .table-control-btn svg {
            width: 16px;
            height: 16px;
        }

        .refresh-btn {
            padding: 0.4rem;
        }

        .sidebar-collapsed .refresh-btn {
            padding: 0.5rem;
        }

        .refresh-btn.spinning svg {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .table-search {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.5rem;
            /* Smaller when sidebar open */
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            min-width: 100px;
            /* Smaller min-width when sidebar open */
            max-width: 140px;
            transition: all 0.3s ease;
        }

        .sidebar-collapsed .table-search {
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            min-width: 180px;
            max-width: none;
        }

        .table-search svg {
            width: 14px;
            height: 14px;
            color: #9ca3af;
            flex-shrink: 0;
        }

        .sidebar-collapsed .table-search svg {
            width: 16px;
            height: 16px;
        }

        .table-search-input {
            border: none;
            outline: none;
            font-size: 0.75rem;
            width: 100%;
            background: transparent;
        }

        .sidebar-collapsed .table-search-input {
            font-size: 0.8125rem;
        }

        .table-search-input::placeholder {
            color: #9ca3af;
        }

        /* Table Scroll Wrapper */
        .table-scroll-wrapper {
            overflow-x: auto;
            overflow-y: visible;
            width: 100%;
            box-sizing: border-box;
        }

        .table-scroll-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .table-scroll-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .table-scroll-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        /* Data Table */
        .data-table {
            width: auto;
            border-collapse: collapse;
            font-size: 0.8125rem;
            min-width: 100%;
        }

        .data-table thead {
            background: #fafbfc;
            border-bottom: 1px solid #e5e7eb;
        }

        .data-table thead tr {
            position: relative;
        }

        .data-table th {
            padding: 0.875rem 1rem;
            text-align: center;
            font-size: 0.6875rem;
            font-weight: 700;
            color: #6b7280;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #fafbfc;
            vertical-align: middle;
        }

        /* Sticky columns in header */
        .data-table thead th.sticky-col {
            position: sticky;
            top: 0;
            z-index: 12;
            background: #fafbfc;
        }

        .data-table thead th.col-checkbox {
            padding: 0.875rem 0.5rem 0.875rem 1rem;
        }

        .data-table thead th.sticky-col-end {
            position: sticky;
            top: 0;
            z-index: 12;
            background: #fafbfc;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.15s ease;
        }

        .data-table tbody tr:hover {
            background: #f9fafb;
        }

        .data-table td {
            padding: 0.875rem 1rem;
            color: #374151;
            white-space: nowrap;
            text-align: center;
            /* Ensure content is vertically centered across rows */
            vertical-align: middle;
        }

        /* Consistent styling for all sticky columns */
        .data-table .sticky-col {
            padding: 0.875rem 0.5rem;
        }

        .data-table .col-checkbox {
            padding: 2rem 0.875rem 2rem 1.5rem;
            text-align: center;
            width: 52px;
            min-width: 52px;
        }

        /* Header checkbox cell */
        .data-table thead .col-checkbox {
            padding: 1rem 1rem;
        }

        /* Sticky Columns - Left Side */
        .sticky-col {
            position: sticky;
            background: #ffffff;
            z-index: 2;
        }

        .data-table tbody tr:hover .sticky-col {
            background: #f9fafb;
        }

        .col-checkbox {
            position: sticky;
            left: 0;
            width: 52px;
            min-width: 52px;
        }

        .data-table thead .col-checkbox {
            left: 0;
            z-index: 22;
        }

        .data-table tbody .col-checkbox {
            position: sticky;
            left: 0;
            z-index: 13;
            vertical-align: middle;
        }

        /* Row number/checkbox cell */
        .checkbox-cell {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 14px;
            height: 14px;
            vertical-align: middle;
        }

        .row-number {
            font-size: 0.75rem;
            color: #6b7280;
            font-weight: 500;
            transition: opacity 0.15s ease;
            line-height: 1;
        }

        .checkbox-cell .custom-checkbox {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 2px;
            cursor: pointer;
            accent-color: #002070;
            opacity: 0;
            transition: opacity 0.15s ease;
        }

        .data-table tbody tr:hover .row-number {
            opacity: 0;
        }

        .data-table tbody tr:hover .checkbox-cell .custom-checkbox {
            opacity: 1;
        }

        .checkbox-cell .custom-checkbox:checked {
            opacity: 1;
        }

        .checkbox-cell .custom-checkbox:checked+.row-number {
            opacity: 0;
        }

        /* Header checkbox: always visible with proper styling */
        .data-table thead .custom-checkbox {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            cursor: pointer;
            accent-color: #002070;
            opacity: 1 !important;
            position: relative !important;
        }

        .col-faktur {
            position: sticky;
            left: 52px;
            width: 150px;
            min-width: 150px;
        }

        .data-table thead .col-faktur {
            left: 52px;
            z-index: 20;
        }

        .data-table tbody .col-faktur {
            position: sticky;
            left: 52px;
            z-index: 11;
        }

        .col-status {
            position: sticky;
            left: 202px;
            width: 100px;
            min-width: 100px;
        }

        .data-table thead .col-status {
            left: 202px;
            z-index: 19;
        }

        .data-table tbody .col-status {
            position: sticky;
            left: 202px;
            z-index: 10;
        }

        /* Shadow for last sticky column on left */
        .col-status::after {
            content: '';
            position: absolute;
            top: 0;
            right: -10px;
            bottom: 0;
            width: 10px;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.04), transparent);
            pointer-events: none;
        }

        /* Selection Counter */
        .selection-counter {
            display: none;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .selection-counter.show {
            display: flex;
        }

        .selection-counter span {
            font-weight: 600;
            color: #002070;
        }

        /* Sticky Column - Right Side (Aksi) */
        .sticky-col-end {
            position: sticky;
            right: 0;
            background: #ffffff;
            z-index: 2;
            width: 70px;
            min-width: 70px;
        }

        .data-table tbody tr:hover .sticky-col-end {
            background: #f9fafb;
        }

        .data-table tbody .sticky-col-end {
            position: sticky;
            right: 0;
            z-index: 2;
        }

        .sticky-col-end::before {
            content: '';
            position: absolute;
            top: 0;
            left: -10px;
            bottom: 0;
            width: 10px;
            background: linear-gradient(to left, rgba(0, 0, 0, 0.08), transparent);
            pointer-events: none;
        }

        .col-action {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .data-table thead .col-action {
            position: sticky;
            right: 0;
            top: 0;
            z-index: 13;
        }

        /* Scrollable columns */
        .scrollable-col {
            min-width: 140px;
            text-align: center;
        }

        /* Name column - allow full text display */
        .col-nama {
            min-width: 200px;
            max-width: none !important;
            white-space: nowrap !important;
            text-align: left;
            overflow: visible !important;
            text-overflow: clip !important;
        }

        /* Date column - ensure center alignment */
        .col-tanggal {
            text-align: center !important;
        }

        /* Cell Styles */
        .cell-faktur {
            font-weight: 600;
            color: #1f2937;
            display: block;
            text-align: center;
        }

        /* Status Pill */
        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.625rem;
            font-size: 0.6875rem;
            font-weight: 600;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            /* Normalize line-height to avoid baseline misalignment */
            line-height: 1;
        }

        .status-pill.status-draft {
            background: #f3f4f6;
            color: #6b7280;
        }

        .status-pill.status-uploaded {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pill.status-credited {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pill.status-pending {
            background: #f3f4f6;
            color: #6b7280;
        }

        .status-pill.status-uncredited {
            background: #fef3c7;
            color: #92400e;
        }

        /* Score Pill */
        .score-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 4px;
        }

        .score-pill.score-perfect {
            background: #d1fae5;
            color: #065f46;
        }

        .score-pill.score-partial {
            background: #fef3c7;
            color: #b45309;
        }

        /* Approval Actions */
        .approval-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            flex-wrap: wrap;
            min-width: 140px;
        }

        .approval-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.625rem;
            font-weight: 600;
            border: 1px solid;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.15s ease;
            text-transform: uppercase;
        }

        .approval-btn.btn-credited {
            background: #ecfdf5;
            border-color: #6ee7b7;
            color: #059669;
        }

        .approval-btn.btn-credited:hover:not(:disabled):not(.disabled) {
            background: #d1fae5;
        }

        .approval-btn.btn-uncredited {
            background: #fffbeb;
            border-color: #fcd34d;
            color: #d97706;
        }

        .approval-btn.btn-uncredited:hover:not(:disabled):not(.disabled) {
            background: #fef3c7;
        }

        .approval-btn.btn-pending {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: #6b7280;
        }

        .approval-btn.btn-pending:hover:not(:disabled):not(.disabled) {
            background: #e5e7eb;
        }

        .approval-btn:disabled,
        .approval-btn.disabled {
            opacity: 1;
            background-color: #f3f4f6;
            color: #9ca3af;
            border-color: #e5e7eb;
            cursor: not-allowed;
            pointer-events: none;
            box-shadow: none;
        }

        /* Action Menu */
        .col-action {
            position: relative;
            overflow: visible !important;
        }

        .action-menu-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            border-radius: 6px;
            cursor: pointer;
            color: #9ca3af;
            transition: all 0.15s ease;
            margin: 0 auto;
        }

        .action-menu-btn:hover {
            background: #f3f4f6;
            color: #4b5563;
        }

        .action-dropdown {
            position: absolute;
            top: 100%;
            right: 0.5rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 160px;
            z-index: 100;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.15s ease;
        }

        .action-dropdown {
            position: absolute;
            top: 100%;
            right: 0.5rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 150px;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.15s ease;
        }

        .action-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .action-dropdown-item:first-child {
            border-radius: 8px 8px 0 0;
        }

        .action-dropdown-item:last-child {
            border-radius: 0 0 8px 8px;
        }

        .action-dropdown-item:hover {
            background: #f3f4f6;
        }

        .action-dropdown-item svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .action-dropdown-item.danger {
            color: #dc2626;
        }

        .action-dropdown-item.danger:hover {
            background: #fef2f2;
        }

        /* Download Dropdown */
        .download-dropdown-wrapper {
            position: relative;
            display: inline-block;
        }

        .download-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-4px);
            transition: all 0.15s ease;
        }

        .download-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(4px);
        }

        .download-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 12px;
            border: none;
            background: transparent;
            font-size: 0.8125rem;
            color: #374151;
            cursor: pointer;
            transition: background 0.1s;
            white-space: nowrap;
        }

        .download-dropdown-item:first-child {
            border-radius: 8px 8px 0 0;
        }

        .download-dropdown-item:last-child {
            border-radius: 0 0 8px 8px;
        }

        .download-dropdown-item:hover {
            background: #f3f4f6;
        }

        .download-dropdown-item svg {
            flex-shrink: 0;
            color: #6b7280;
        }

        /* Custom Checkbox */
        .custom-checkbox {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            cursor: pointer;
            accent-color: #002070;
        }

        /* Align checkbox in center of cell */
        .col-checkbox {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Table Footer - Floating Bottom Right */
        .table-footer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(229, 231, 235, 0.6);
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08), 0 1px 4px rgba(0, 0, 0, 0.04);
            font-size: 0.8125rem;
            z-index: 900;
            gap: 1.25rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .table-footer:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        /* Add bottom spacing so table content isn't hidden behind floating bar */
        .container {
            padding-bottom: 80px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .table-tabs {
                flex-wrap: wrap;
                gap: 0;
            }

            .table-controls {
                width: 100%;
                margin-top: 0.5rem;
                padding-top: 0.5rem;
                border-top: 1px solid #e5e7eb;
            }

            .table-search {
                flex: 1;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="header-tab">
                <h1 class="page-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Daftar Faktur Pajak Keluaran
                </h1>
            </div>
            <a href="{{ route('faktur_out.upload') }}" class="btn-header-action" style="font-weight: 700;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="stroke-width: 3;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Upload Data Faktur</span>
            </a>
        </div>
        <!-- Data Table -->
        <div class="data-table-container">
            <!-- Tab Navigation -->
            <div class="table-tabs">
                <button type="button" class="table-tab active" data-filter="all">
                    All Files <span class="tab-count">({{ $totalCount }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="draft">
                    Draft <span class="tab-count">({{ $draftCount }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="uploaded">
                    Uploaded <span class="tab-count">({{ $uploadedCount }})</span>
                </button>

                <!-- Right side controls -->
                <div class="table-controls">
                    <button type="button" class="table-control-btn refresh-btn" title="Refresh">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                    <div class="table-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" placeholder="Search" class="table-search-input">
                    </div>
                    <button type="button" class="table-control-btn columns-btn" title="Columns">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                    </button>
                </div>
            </div>

            @if ($fakturs->count() > 0)
                <!-- Table with sticky columns -->
                <div class="table-scroll-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <!-- Fixed columns (left) - Checkbox/No, No Faktur, Status -->
                                <th class="sticky-col col-checkbox">
                                    <input type="checkbox" id="selectAll" class="custom-checkbox">
                                </th>
                                <th class="sticky-col col-faktur">No Faktur</th>
                                <th class="sticky-col col-status">Status</th>

                                <!-- Scrollable columns -->
                                <th class="scrollable-col">NPWP</th>
                                <th class="scrollable-col">NIKTU</th>
                                <th class="scrollable-col col-nama">Nama</th>
                                <th class="scrollable-col col-tanggal">Tanggal Faktur</th>
                                <th class="scrollable-col">DPP</th>
                                <th class="scrollable-col">DPP Nilai Lain</th>
                                <th class="scrollable-col">PPN</th>
                                <th class="scrollable-col">PPnBM</th>
                                <th class="scrollable-col">Penandaan Tangan</th>
                                <th class="scrollable-col">Ubah Status</th>
                                <th class="scrollable-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fakturs as $index => $faktur)
                                @php
                                    $statusClass = strtolower($faktur->status_faktur);
                                @endphp
                                <tr data-status="{{ $statusClass }}">
                                    <!-- Fixed columns (left) - Checkbox/No, No Faktur, Status -->
                                    <td class="sticky-col col-checkbox">
                                        <div class="checkbox-cell">
                                            <input type="checkbox" class="faktur-checkbox custom-checkbox"
                                                value="{{ $faktur->id }}">
                                            <span class="row-number">{{ $fakturs->firstItem() + $index }}</span>
                                        </div>
                                    </td>
                                    <td class="sticky-col col-faktur">
                                        <span class="cell-faktur">{{ $faktur->nomor_faktur ?? '-' }}</span>
                                    </td>
                                    <td class="sticky-col col-status">
                                        <span
                                            class="status-pill status-{{ $statusClass }}">{{ $faktur->status_faktur }}</span>
                                    </td>

                                    <!-- Scrollable columns -->
                                    <td class="scrollable-col">{{ $faktur->npwp_pembeli ?? '-' }}</td>
                                    <td class="scrollable-col">{{ $faktur->tku_pembeli ?? '-' }}</td>
                                    <td class="scrollable-col col-nama">{{ $faktur->nama_pembeli ?? '-' }}</td>
                                    <td class="scrollable-col col-tanggal">
                                        {{ $faktur->tanggal_faktur ? \Carbon\Carbon::parse($faktur->tanggal_faktur)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="scrollable-col">Rp
                                        {{ number_format($faktur->total_dpp ?? 0, 0, ',', '.') }}</td>
                                    <td class="scrollable-col">Rp
                                        {{ number_format($faktur->total_dpp_lain ?? 0, 0, ',', '.') }}</td>
                                    <td class="scrollable-col">Rp
                                        {{ number_format($faktur->total_ppn ?? 0, 0, ',', '.') }}</td>
                                    <td class="scrollable-col">Rp
                                        {{ number_format($faktur->total_ppnbm ?? 0, 0, ',', '.') }}</td>
                                    <td class="scrollable-col">{{ $faktur->npwp_nik_penandatangan ?? '-' }}</td>
                                    <td class="scrollable-col">
                                        <div class="approval-actions">
                                            @if ($faktur->status_faktur === 'DRAFT')
                                                <button type="button" class="approval-btn btn-credited btn-approval"
                                                    data-id="{{ $faktur->id }}" data-status="UPLOADED">UPLOAD</button>
                                            @elseif ($faktur->status_faktur === 'UPLOADED')
                                                <button type="button" class="approval-btn btn-uncredited btn-approval"
                                                    data-id="{{ $faktur->id }}" data-status="DRAFT">CANCEL</button>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="text-align: center;">
                                        <div class="action-buttons">
                                            {{-- Edit / Detail --}}
                                            <button type="button" class="btn-icon-action btn-view"
                                                data-id="{{ $faktur->id }}" title="Edit / Detail">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            {{-- Download dropdown --}}
                                            <div class="download-dropdown-wrapper"
                                                style="position: relative; display: inline-block;">
                                                <button type="button" class="btn-icon-action btn-download-toggle"
                                                    data-id="{{ $faktur->id }}" title="Download">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M8 12l4 4m0 0l4-4m-4 4V4" />
                                                    </svg>
                                                </button>
                                                <div class="download-dropdown" id="downloadDropdown-{{ $faktur->id }}">
                                                    <button type="button"
                                                        class="download-dropdown-item btn-download-invoice"
                                                        data-id="{{ $faktur->id }}">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            style="width:16px;height:16px;">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                        <span>Download Invoice</span>
                                                    </button>
                                                    <button type="button"
                                                        class="download-dropdown-item btn-download-faktur"
                                                        data-id="{{ $faktur->id }}">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            style="width:16px;height:16px;">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                        </svg>
                                                        <span>Download Faktur</span>
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- Delete --}}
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
                    <div class="table-footer-left" style="display: flex; align-items: center; gap: 1rem;">
                        <!-- Selection Counter -->
                        <div class="selection-counter" id="selectionCounter">
                            <span id="selectionCount">0</span> file selected
                        </div>

                        <div class="per-page-control">
                            <label for="perPageSelect">Data per halaman:</label>
                            <div class="per-page-dropdown" id="perPageDropdown">
                                <button type="button" class="per-page-trigger" id="perPageSelect"
                                    aria-haspopup="listbox" aria-expanded="false">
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
                                        class="per-page-option {{ request('per_page') == 100 ? 'selected' : '' }}">100
                                    </li>
                                    <li role="option" data-value="500"
                                        class="per-page-option {{ request('per_page') == 500 ? 'selected' : '' }}">500
                                    </li>
                                    <li role="option" data-value="all"
                                        class="per-page-option {{ request('per_page') == 'all' ? 'selected' : '' }}">All
                                        Data
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="table-footer-divider"></div>

                    <div class="table-footer-right" style="display: flex; align-items: center; gap: 1.5rem;">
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

                        @if ($fakturs->hasPages())
                            <div class="custom-pagination">
                                {{-- Previous Page Link --}}
                                @if ($fakturs->onFirstPage())
                                    <button class="page-nav disabled" disabled aria-label="@lang('pagination.previous')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>
                                @else
                                    <a href="{{ $fakturs->previousPageUrl() }}" class="page-nav"
                                        aria-label="@lang('pagination.previous')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </a>
                                @endif

                                {{-- Next Page Link --}}
                                @if ($fakturs->hasMorePages())
                                    <a href="{{ $fakturs->nextPageUrl() }}" class="page-nav"
                                        aria-label="@lang('pagination.next')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @else
                                    <button class="page-nav disabled" disabled aria-label="@lang('pagination.next')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Close floating bar button -->
                    <button type="button" class="footer-close-btn" id="footerCloseBtn" title="Sembunyikan">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M2 2l8 8M10 2l-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            @else
                <div class="empty-state">
                    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="empty-state-title">Tidak ada faktur</h3>
                    <p class="empty-state-description">Mulai dengan mengupload faktur pertama Anda</p>
                    <a href="{{ route('faktur_out.upload') }}"
                        class="btn btn-primary {{ request()->routeIs('faktur_out.index', 'faktur_out.upload') ? 'active' : '' }}">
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
                        <div style="width: 24px; height: 24px;">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                style="width: 100%; height: 100%;">
                                <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                                <line x1="6" y1="18" x2="18" y2="6" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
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
                        <div style="width: 24px; height: 24px;">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                style="width: 100%; height: 100%;">
                                <line x1="6" y1="6" x2="18" y2="18" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                                <line x1="6" y1="18" x2="18" y2="6" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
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

        /* Table Footer Layout - Floating Override */
        .table-footer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(229, 231, 235, 0.6);
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08), 0 1px 4px rgba(0, 0, 0, 0.04);
            gap: 20px;
            flex-wrap: nowrap;
            overflow: visible;
            z-index: 900;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .table-footer.footer-hidden {
            transform: translateX(calc(100% + 40px));
            opacity: 0;
            pointer-events: none;
        }

        .footer-close-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border: none;
            background: transparent;
            border-radius: 6px;
            color: #9ca3af;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.2s, color 0.2s;
            padding: 0;
            margin-left: 2px;
        }

        .footer-close-btn:hover {
            background: rgba(0, 0, 0, 0.07);
            color: #374151;
        }

        .footer-reopen-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 900;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(229, 231, 235, 0.6);
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            padding: 8px 14px;
            font-size: 12px;
            color: #374151;
            cursor: pointer;
            display: none;
            align-items: center;
            gap: 6px;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .footer-reopen-btn:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.13);
            transform: translateY(-1px);
        }

        .table-footer-divider {
            width: 1px;
            height: 24px;
            background: linear-gradient(to bottom, transparent, #d1d5db, transparent);
            flex-shrink: 0;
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
            border-color: #002276;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);
        }

        .per-page-trigger:focus {
            border-color: #002276;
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
            color: #002276;
            transform: scale(1.02);
        }

        .per-page-option.selected {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }

        .per-page-option.selected:hover {
            background: linear-gradient(135deg, #002070 0%, #4338ca 100%);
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
            gap: 12px;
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
            background: #ffffff;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
        }

        .page-nav::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 34, 118, 0.05) 0%, rgba(0, 32, 112, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .page-nav:hover:not(.disabled) {
            background: linear-gradient(135deg, #002276 0%, #001f66 100%);
            color: #ffffff;
            border-color: #002070;
            box-shadow: 0 8px 16px rgba(0, 32, 112, 0.2), 0 4px 8px rgba(0, 32, 112, 0.15);
            transform: translateY(-2px);
        }

        .page-nav:hover:not(.disabled)::before {
            opacity: 1;
        }

        .page-nav:active:not(.disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 32, 112, 0.15), 0 2px 4px rgba(0, 32, 112, 0.1);
        }

        .page-nav.disabled,
        .page-nav:disabled {
            background: #f8fafc;
            color: #cbd5e1;
            border: 1.5px solid #e2e8f0;
            cursor: not-allowed;
            pointer-events: none;
            box-shadow: none;
            opacity: 0.65;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            stroke-width: 2.5;
            position: relative;
            z-index: 1;
            transition: transform 0.25s ease;
        }

        .page-nav:hover:not(.disabled) .nav-icon {
            transform: scale(1.1);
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
            color: #002070;
            border-color: #002276;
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
    <script src="{{ asset('js/faktur_out/fakturs.js') }}"></script>
    <script>
        (function() {
            document.addEventListener('click', function(e) {
                // Close all action dropdowns when clicking outside
                if (!e.target.closest('.action-menu-btn') && !e.target.closest('.action-dropdown')) {
                    document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                }
                // Close all download dropdowns when clicking outside
                if (!e.target.closest('.btn-download-toggle') && !e.target.closest('.download-dropdown')) {
                    document.querySelectorAll('.download-dropdown.show').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                }
            });

            // Toggle action dropdown
            document.querySelectorAll('.action-menu-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const dropdown = this.nextElementSibling;

                    // Close all other dropdowns
                    document.querySelectorAll('.action-dropdown.show').forEach(d => {
                        if (d !== dropdown) d.classList.remove('show');
                    });

                    // Toggle current dropdown
                    dropdown.classList.toggle('show');
                });
            });

            // Toggle download dropdown
            document.querySelectorAll('.btn-download-toggle').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const id = this.dataset.id;
                    const dropdown = document.getElementById('downloadDropdown-' + id);
                    if (!dropdown) return;

                    // Close all other download dropdowns
                    document.querySelectorAll('.download-dropdown.show').forEach(d => {
                        if (d !== dropdown) d.classList.remove('show');
                    });

                    dropdown.classList.toggle('show');
                });
            });
        })();

        // Tab Filter Handler
        (function() {
            const tabs = document.querySelectorAll('.table-tab');
            const rows = document.querySelectorAll('.data-table tbody tr');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.dataset.filter;

                    // Filter rows
                    rows.forEach(row => {
                        const status = row.dataset.status;

                        if (filter === 'all') {
                            row.style.display = '';
                        } else if (filter === status) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    // Renumber visible rows after filtering
                    renumberVisibleRows();

                    // Update tab counts after filtering (optional)
                    updateTabCounts();
                });
            });

            function renumberVisibleRows() {
                // Find all visible rows and update their .row-number
                let visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
                visibleRows.forEach((row, idx) => {
                    let numberCell = row.querySelector('.row-number');
                    if (numberCell) {
                        numberCell.textContent = (idx + 1).toString();
                    }
                });
            }

            function updateTabCounts() {
                let draft = 0,
                    uploaded = 0;

                rows.forEach(row => {
                    const status = row.dataset.status;

                    if (status === 'draft') draft++;
                    else if (status === 'uploaded') uploaded++;
                });

                // Update count displays if they exist
                const draftTab = document.querySelector('[data-filter="draft"] .tab-count');
                const uploadedTab = document.querySelector('[data-filter="uploaded"] .tab-count');

                if (draftTab) draftTab.textContent = `(${draft})`;
                if (uploadedTab) uploadedTab.textContent = `(${uploaded})`;
            }
        })();

        // Table Search Handler
        (function() {
            const searchInput = document.querySelector('.table-search-input');
            if (!searchInput) return;

            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const query = this.value.toLowerCase().trim();
                    const rows = document.querySelectorAll('.data-table tbody tr');

                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (query === '' || text.includes(query)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                    // Renumber visible rows after search
                    (function renumberVisibleRows() {
                        let visibleRows = Array.from(rows).filter(row => row.style.display !==
                            'none');
                        visibleRows.forEach((row, idx) => {
                            let numberCell = row.querySelector('.row-number');
                            if (numberCell) {
                                numberCell.textContent = (idx + 1).toString();
                            }
                        });
                    })();
                }, 300);
            });
        })();

        // Refresh Button Handler
        (function() {
            const refreshBtn = document.querySelector('.refresh-btn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    this.classList.add('spinning');
                    window.location.reload();
                });
            }
        })();

        // Select All Checkbox
        (function() {
            const selectAllCheckbox = document.querySelector('.data-table thead .custom-checkbox');
            const rowCheckboxes = document.querySelectorAll('.data-table tbody .faktur-checkbox');
            const selectionCounter = document.getElementById('selectionCounter');
            const selectionCount = document.getElementById('selectionCount');

            // Function to get visible row checkboxes
            function getVisibleRowCheckboxes() {
                return Array.from(document.querySelectorAll('.data-table tbody .faktur-checkbox')).filter(cb => {
                    const row = cb.closest('tr');
                    return row && row.style.display !== 'none';
                });
            }

            function updateSelectionCounter() {
                // Count only visible checked checkboxes
                const visibleCheckedCount = getVisibleRowCheckboxes().filter(cb => cb.checked).length;

                if (selectionCounter && selectionCount) {
                    selectionCount.textContent = visibleCheckedCount;
                    if (visibleCheckedCount > 0) {
                        selectionCounter.classList.add('show');
                    } else {
                        selectionCounter.classList.remove('show');
                    }
                }
            }

            function updateSelectAllState() {
                if (!selectAllCheckbox) return;

                const visibleCheckboxes = getVisibleRowCheckboxes();

                if (visibleCheckboxes.length === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                    return;
                }

                const allChecked = visibleCheckboxes.every(cb => cb.checked);
                const someChecked = visibleCheckboxes.some(cb => cb.checked);

                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    getVisibleRowCheckboxes().forEach(checkbox => {
                        checkbox.checked = isChecked;
                    });
                    updateSelectionCounter();
                });
            }

            // Add change event to individual checkboxes
            rowCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateSelectionCounter();
                    updateSelectAllState();
                });
            });

            // Hooks for Filter and Search updates
            const filterTabs = document.querySelectorAll('.table-tab');
            filterTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    setTimeout(() => {
                        updateSelectionCounter();
                        updateSelectAllState();
                    }, 10);
                });
            });

            const searchInput = document.querySelector('.table-search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    setTimeout(() => {
                        updateSelectionCounter();
                        updateSelectAllState();
                    }, 350);
                });
            }

            // Initial update
            updateSelectAllState();
        })();

        // ========================================
        // END DATA TABLE FUNCTIONALITY
        // ========================================

        // Move floating footer outside data-table-container + close/reopen logic
        (function() {
            const tableFooter = document.querySelector('.table-footer');
            if (!tableFooter) return;

            document.body.appendChild(tableFooter);

            const closeBtn = document.getElementById('footerCloseBtn');
            if (!closeBtn) return;

            const reopenBtn = document.createElement('button');
            reopenBtn.type = 'button';
            reopenBtn.className = 'footer-reopen-btn';
            reopenBtn.id = 'footerReopenBtn';
            reopenBtn.title = 'Tampilkan pagination';
            reopenBtn.innerHTML =
                '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">' +
                    '<rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2"/>' +
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8M8 16h5"/>' +
                '</svg>' +
                '<span style="font-size:12px;color:#374151;">Pagination</span>';
            document.body.appendChild(reopenBtn);

            closeBtn.addEventListener('click', function() {
                tableFooter.classList.add('footer-hidden');
                setTimeout(function() {
                    reopenBtn.style.display = 'flex';
                }, 280);
            });

            reopenBtn.addEventListener('click', function() {
                reopenBtn.style.display = 'none';
                tableFooter.classList.remove('footer-hidden');
            });
        })();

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

            // Remember original parent so we can restore menu on close
            const menuOriginalParent = menu.parentNode;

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
                // Move menu to body to escape backdrop-filter containing block
                menu.style.position = 'fixed';
                document.body.appendChild(menu);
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
                // Restore menu to its original parent inside the dropdown
                menuOriginalParent.appendChild(menu);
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
            // Also check menu itself since it's moved to body when open
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target) && !menu.contains(e.target)) {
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

                // Skip elements that don't have proper dropdown structure
                if (!trigger || !menu || !options.length) {
                    return;
                }

                const triggerText = trigger.querySelector('span') || trigger;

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
