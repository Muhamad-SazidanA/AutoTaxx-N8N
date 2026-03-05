@extends('layouts.app')

@section('title', 'Data User - AutoTax')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <style>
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
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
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
            overflow-y: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        .table-scroll-wrapper::-webkit-scrollbar {
            height: 6px;
            width: 6px;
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
            padding: 2rem 1rem 2rem 1.5rem;
            text-align: center;
            width: 50px;
            min-width: 50px;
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
            z-index: 10;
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

        .col-nama {
            position: sticky;
            left: 52px;
            width: 150px;
            min-width: 150px;
        }

        .data-table thead .col-nama {
            left: 52px;
            z-index: 20;
        }

        .data-table tbody .col-nama {
            position: sticky;
            left: 52px;
            z-index: 11;
        }

        .col-role {
            position: sticky;
            left: 202px;
            width: 100px;
            min-width: 100px;
        }

        .data-table thead .col-role {
            left: 202px;
            z-index: 19;
        }

        .data-table tbody .col-role {
            position: sticky;
            left: 202px;
            z-index: 10;
        }

        /* Shadow for last sticky column on left */
        .col-role::after {
            content: '';
            position: absolute;
            top: 0;
            right: -10px;
            bottom: 0;
            width: 10px;
            pointer-events: none;
        }

        /* --- STICKY COLUMNS FOR DATA FAKTUR TABLE --- */

        /* Col Faktur (2nd column) */
        .col-faktur {
            position: sticky;
            left: 52px;
            width: 160px;
            min-width: 160px;
            z-index: 10;
        }

        .data-table thead .col-faktur {
            left: 52px;
            z-index: 20;
        }

        .data-table tbody .col-faktur {
            left: 52px;
            z-index: 11;
            background: #ffffff;
        }

        .data-table tbody tr:hover .col-faktur {
            background: #f9fafb;
        }

        /* Col Jenis Faktur (3rd column) */
        .col-jenisfaktur {
            position: sticky;
            left: 212px;
            /* 52 + 160 */
            width: 120px;
            min-width: 120px;
            z-index: 10;
        }

        .data-table thead .col-jenisfaktur {
            left: 212px;
            z-index: 20;
        }

        .data-table tbody .col-jenisfaktur {
            left: 212px;
            z-index: 11;
            background: #ffffff;
        }

        .data-table tbody tr:hover .col-jenisfaktur {
            background: #f9fafb;
        }

        /* Shadow for Jenis Faktur (Last Frozen) - REMOVED, moving to Status */
        .col-jenisfaktur::after {
            content: none;
        }

        /* Col Status (4th column) */
        .col-status {
            position: sticky;
            left: 332px;
            /* 212 + 120 */
            width: 120px;
            min-width: 120px;
            z-index: 10;
        }

        .data-table thead .col-status {
            left: 332px;
            z-index: 20;
        }

        .data-table tbody .col-status {
            left: 332px;
            z-index: 11;
            background: #ffffff;
        }

        .data-table tbody tr:hover .col-status {
            background: #f9fafb;
        }

        /* Shadow for Status (New Last Frozen) */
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

        /* Cell Styles */
        .cell-faktur {
            font-weight: 600;
            color: #1f2937;
            display: block;
            text-align: center;
        }

        .cell-nama {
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
            line-height: 1;
        }

        .status-pill.status-admin {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #4decb7ff;
        }

        .status-pill.status-user {
            background: #f3f4f6;
            color: #6b7280;
            border: 1px solid #babcc2ff;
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

        /* Table Footer */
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

        /* Modal Per Page Dropdown (Isolated) */
        .modal-pp-dropdown {
            position: relative;
            display: inline-block;
        }

        .modal-pp-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            /* Align text and caret */
            gap: 6px;
            padding: 6px 12px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            color: #374151;
            transition: all 0.15s ease;
            position: relative;
            z-index: 10;
            min-width: 80px;
            /* Extend width to align with menu */
        }

        .modal-pp-trigger:hover {
            border-color: #d1d5db;
            background: #f9fafb;
        }

        .modal-pp-trigger.active {
            border-color: #002276;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
            background: white;
        }

        .modal-pp-menu {
            position: fixed;
            /* Fixed to escape modal overflow */
            /* Coordinates handled by JS */
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            /* Slightly smaller radius */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            padding: 4px;
            z-index: 9999;
            list-style: none;
            display: none;
            /* Default hidden */
            max-height: 400px;
            /* Increased to fit 7 items without scrollbar */
            overflow-y: auto;
        }

        .modal-pp-menu li {
            padding: 6px 10px;
            /* Smaller padding */
            cursor: pointer;
            transition: all 0.2s ease;
            color: #374151;
            font-size: 12px;
            /* Smaller font */
            text-align: center;
            border-radius: 6px;
            margin-bottom: 2px;
            font-weight: 500;
        }

        .modal-pp-menu li:last-child {
            margin-bottom: 0;
        }

        .modal-pp-menu li:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .modal-pp-menu li.selected {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }

        .modal-pp-menu li.selected:hover {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: white;
        }

        .modal-pp-dropdown ::-webkit-scrollbar {
            width: 4px;
        }

        .modal-pp-dropdown ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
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

        /* Override for User Detail Modal Tables - Normal Text for 'No' Column */
        #UserDataModal .data-table .col-checkbox,
        #UserDataModal .data-table thead .col-checkbox {
            padding: 0.875rem 1rem !important;
            height: auto !important;
            pointer-events: none !important;
            /* Disable interaction/hover */
        }

        /* Ensure row number inside modal never changes opacity on hover */
        #UserDataModal .data-table tbody tr:hover .row-number {
            opacity: 1 !important;
        }

        /* Custom Pagination Styles */
        .showing-text {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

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

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="header-tab">
                <h1 class="page-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Kelola User
                </h1>
            </div>
            <button type="button" onclick="openAddUserModal()" class="btn-header-action" style="font-weight: 700;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="stroke-width: 3;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah User</span>
            </button>
        </div>
        <!-- Data Table -->
        <div class="data-table-container">
            <!-- Tab Navigation -->
            <div class="table-tabs main-table-tabs">
                <button type="button" class="table-tab active" data-filter="all">
                    All Users <span class="tab-count">({{ $users->total() }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="admin">
                    Admin <span class="tab-count">({{ $adminCount ?? 0 }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="user">
                    User <span class="tab-count">({{ $userCount ?? 0 }})</span>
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

            @if ($users->count() > 0)
                <!-- Table with sticky columns -->
                <div class="table-scroll-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="sticky-col col-checkbox">
                                    <input type="checkbox" id="selectAll" class="custom-checkbox">
                                </th>
                                <th class="sticky-col col-nama">Nama</th>
                                <th class="sticky-col col-role">Role</th>

                                <!-- Scrollable columns -->
                                <th class="scrollable-col">Email</th>
                                <th class="scrollable-col">Telepon</th>
                                <th class="scrollable-col">Create</th>
                                <th class="scrollable-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            @foreach ($users as $index => $user)
                                <tr data-role="{{ strtolower($user->role) }}">
                                    <!-- Fixed columns (left) - Checkbox/No, No Faktur, Status -->
                                    <td class="sticky-col col-checkbox">
                                        <div class="checkbox-cell">
                                            <input type="checkbox" class="user-checkbox custom-checkbox"
                                                value="{{ $user->id }}">
                                            <span class="row-number">{{ $users->firstItem() + $index }}</span>
                                        </div>
                                    </td>
                                    <td class="sticky-col col-nama">
                                        <span class="cell-nama">{{ $user->name }}</span>
                                    </td>
                                    <td class="sticky-col col-role">
                                        <span class="status-pill status-{{ $user->role === 'admin' ? 'admin' : 'user' }}">
                                            {{ strtoupper($user->role) }}
                                        </span>
                                    </td>

                                    <!-- Scrollable columns -->
                                    <td class="scrollable-col">{{ $user->email }}</td>
                                    <td class="scrollable-col">{{ $user->phone ?: '-' }}</td>
                                    <td class="scrollable-col">{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td style="text-align: center;">
                                        <div class="action-buttons">
                                            @if ($user->role !== 'admin')
                                                <button type="button" class="btn-icon-action btn-view-user"
                                                    onclick="viewUserData({{ $user->id }}, '{{ $user->name }}')"
                                                    title="Lihat Data User">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </button>
                                                <button type="button" class="btn-icon-action btn-status"
                                                    onclick="editUser({{ $user->id }})" title="Edit User">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            @endif
                                            @if ($user->role !== 'admin' && $user->id !== auth()->id())
                                                <button type="button" class="btn-icon-action btn-delete-user"
                                                    onclick="openDeleteUserModal({{ $user->id }})"
                                                    title="Hapus User">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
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
                    </div>

                    <div class="table-footer-divider"></div>

                    <div class="table-footer-right" style="display: flex; align-items: center; gap: 1.5rem;">
                        <div class="showing-info">
                            @if (request('per_page') != 'all')
                                <span class="showing-text">
                                    {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari
                                    {{ $users->total() }}
                                </span>
                            @else
                                <span class="showing-text">
                                    {{ $users->count() }} data
                                </span>
                            @endif
                        </div>

                        @if ($users->hasPages())
                            <div class="custom-pagination">
                                {{-- Previous Page Link --}}
                                @if ($users->onFirstPage())
                                    <button class="page-nav disabled" disabled aria-label="@lang('pagination.previous')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>
                                @else
                                    <a href="{{ $users->previousPageUrl() }}" class="page-nav"
                                        aria-label="@lang('pagination.previous')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </a>
                                @endif

                                {{-- Next Page Link --}}
                                @if ($users->hasMorePages())
                                    <a href="{{ $users->nextPageUrl() }}" class="page-nav" aria-label="@lang('pagination.next')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @else
                                    <button class="page-nav disabled" disabled aria-label="@lang('pagination.next')">
                                        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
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
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <h3 class="empty-state-title">Tidak ada user</h3>
                    <p class="empty-state-description">Belum ada user terdaftar</p>
                </div>
            @endif
        </div>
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
                    <form id="addUserForm" action="{{ route('admin.users.create') }}" method="POST" novalidate>
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nama Depan</label>
                                <input type="text" name="first_name" id="add_first_name" class="form-input" placeholder="Firstname"
                                    required>
                                <small class="form-error" id="add_first_name_error"></small>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Belakang</label>
                                <input type="text" name="last_name" id="add_last_name" class="form-input" placeholder="Lastname"
                                    required>
                                <small class="form-error" id="add_last_name_error"></small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="add_email" class="form-input" placeholder="Email"
                                required>
                            <small class="form-error" id="add_email_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nomor Telepon (Opsional)</label>
                            <input type="text" name="phone" id="add_phone" class="form-input"
                                placeholder="Masukkan nomor telepon">
                            <small class="form-error" id="add_phone_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="add_password" class="form-input"
                                placeholder="Password" required>
                            <small class="form-error" id="add_password_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="add_password_confirmation"
                                class="form-input" placeholder="Confirm password" required>
                            <small class="form-error" id="add_password_confirmation_error"></small>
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

        <!-- Detail User Modal -->
        <div id="UserDataModal" class="modal hidden">
            <div class="modal-overlay"></div>
            <div class="modal-content modal-fullscreen">
                <div class="modal-header"
                    style="flex-direction: column; padding-bottom: 0; gap: 1rem; border-bottom: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        <h2 class="modal-title">Detail User: <span id="userDataModalName"></span></h2>
                        <button type="button" class="modal-close" onclick="closeUserDataModal()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="user-data-tabs" style="width: 100%;">
                        <button type="button" id="tabFakturs" class="user-data-tab-button active"
                            onclick="switchUserDataTab('fakturs')">
                            Data Faktur <span id="fakturTabCount" class="tab-count">(0)</span>
                        </button>
                        <button type="button" id="tabActivity" class="user-data-tab-button"
                            onclick="switchUserDataTab('activity')">
                            Log Aktivitas <span id="activityTabCount" class="tab-count">(0)</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">

                    <div id="userDataContent" class="hidden">
                        <!-- Tab: Data Faktur -->
                        <div id="userData_tab_fakturs" class="user-data-tab-panel">
                            <div class="data-table-container">
                                <!-- Tab Navigation -->
                                <div class="table-tabs">
                                    <button type="button" class="table-tab faktur-filter active" data-filter="all">
                                        All Files <span id="fakturAllCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab faktur-filter" data-filter="credited">
                                        Credited <span id="fakturCreditedCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab faktur-filter" data-filter="pending">
                                        Pending <span id="fakturPendingCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab faktur-filter" data-filter="uncredited">
                                        Uncredited <span id="fakturUncreditedCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab faktur-filter" data-filter="valid">
                                        Valid <span id="fakturValidCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab faktur-filter" data-filter="invalid">
                                        Invalid <span id="fakturInvalidCount" class="tab-count">(0)</span>
                                    </button>

                                    <!-- Right side controls -->
                                    <div class="table-controls">
                                        <button type="button" class="table-control-btn refresh-btn"
                                            onclick="refreshFakturData()" title="Refresh">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </button>
                                        <div class="table-search">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <input type="text" id="fakturSearchInput" placeholder="Search"
                                                class="table-search-input">
                                        </div>
                                    </div>
                                </div>

                                <div id="fakturTableWrapper">
                                    <div class="table-scroll-wrapper">
                                        <table class="data-table">
                                            <thead>
                                                <tr>
                                                    <th class="sticky-col col-checkbox">
                                                        No
                                                    </th>
                                                    <th class="sticky-col col-faktur">No Faktur</th>
                                                    <th class="sticky-col col-jenisfaktur">Jenis Faktur</th>
                                                    <th class="sticky-col col-status">Status</th>
                                                    <th class="scrollable-col">Nama Penjual</th>
                                                    <th class="scrollable-col">NPWP Penjual</th>
                                                    <th class="scrollable-col">Tanggal Faktur</th>
                                                    <th class="scrollable-col">Harga Jual</th>
                                                    <th class="scrollable-col">PPN</th>
                                                    <th class="scrollable-col">Score</th>
                                                    <th class="scrollable-col">Tanggal Compare</th>

                                                </tr>
                                            </thead>
                                            <tbody id="userData_tableBody">
                                                <!-- Data faktur akan diisi oleh JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination Info -->
                                    <!-- Pagination Info & Controls -->
                                    <div class="table-footer">
                                        <div class="per-page-control">
                                            <label>Data per halaman:</label>
                                            <div class="modal-pp-dropdown">
                                                <button type="button" class="modal-pp-trigger" id="fakturPerPageTrigger"
                                                    onclick="window.manualToggleFakturMenu(event)">
                                                    <span class="per-page-current" id="fakturPerPageText">5</span>
                                                    <svg class="per-page-caret" width="12" height="12"
                                                        viewBox="0 0 12 12">
                                                        <path fill="#9ca3af" d="M6 8L2 4h8z" />
                                                    </svg>
                                                </button>
                                                <ul class="modal-pp-menu" id="fakturPerPageMenu" style="display:none;">
                                                    <li onclick="window.setModalPerPage('faktur', 5, this)"
                                                        class="selected">5</li>
                                                    <li onclick="window.setModalPerPage('faktur', 10, this)">10</li>
                                                    <li onclick="window.setModalPerPage('faktur', 20, this)">20</li>
                                                    <li onclick="window.setModalPerPage('faktur', 50, this)">50</li>
                                                    <li onclick="window.setModalPerPage('faktur', 100, this)">100</li>
                                                    <li onclick="window.setModalPerPage('faktur', 500, this)">500</li>
                                                    <li onclick="window.setModalPerPage('faktur', 'all', this)">All Data
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showing-info">
                                            <span id="fakturShowingInfo" class="showing-text">0 data</span>
                                        </div>

                                        <div class="pagination-wrapper" id="fakturPaginationControls"
                                            style="display:flex; gap:0.5rem;">
                                            <!-- Pagination Buttons -->
                                        </div>
                                    </div>
                                </div>

                                <div id="fakturEmptyState" class="empty-state hidden">
                                    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h3 class="empty-state-title">Tidak ada faktur</h3>
                                    <p class="empty-state-description">User Belum Meng-Upload Data</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Log Aktivitas -->
                        <div id="userData_tab_activity" class="user-data-tab-panel hidden">
                            <div class="data-table-container">
                                <!-- Tab Navigation -->
                                <div class="table-tabs">
                                    <button type="button" class="table-tab activity-filter active" data-filter="all">
                                        All Logs <span id="activityAllCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab activity-filter" data-period="1">
                                        1 Hari Terakhir <span id="activity1dayCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab activity-filter" data-period="3">
                                        3 Hari Terakhir <span id="activity3dayCount" class="tab-count">(0)</span>
                                    </button>
                                    <button type="button" class="table-tab activity-filter" data-period="7">
                                        7 Hari Terakhir <span id="activity7dayCount" class="tab-count">(0)</span>
                                    </button>

                                    <!-- Right side controls -->
                                    <div class="table-controls">
                                        <button type="button" class="table-control-btn refresh-btn"
                                            onclick="refreshActivityData()" title="Refresh">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </button>
                                        <div class="table-search">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            <input type="text" id="activitySearchInput" placeholder="Search"
                                                class="table-search-input">
                                        </div>
                                    </div>
                                </div>

                                <div id="activityTableWrapper">
                                    <div class="table-scroll-wrapper">
                                        <table class="data-table">
                                            <thead>
                                                <tr>
                                                    <th class="scrollable-col" style="width: 50px; min-width: 50px;">
                                                        No
                                                    </th>
                                                    <th class="scrollable-col">Aksi</th>
                                                    <th class="scrollable-col">Deskripsi</th>
                                                    <th class="scrollable-col">Waktu</th>
                                                    <th class="scrollable-col">IP Address</th>
                                                    <th class="scrollable-col">Perangkat</th>
                                                </tr>
                                            </thead>
                                            <tbody id="activity_tableBody">
                                                <!-- Data activity akan diisi oleh JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination Info -->
                                    <!-- Pagination Info & Controls -->
                                    <div class="table-footer">
                                        <div class="per-page-control">
                                            <label>Data per halaman:</label>
                                            <div class="modal-pp-dropdown">
                                                <button type="button" class="modal-pp-trigger"
                                                    id="activityPerPageTrigger"
                                                    onclick="window.manualToggleActivityMenu(event)">
                                                    <span class="per-page-current" id="activityPerPageText">5</span>
                                                    <svg class="per-page-caret" width="12" height="12"
                                                        viewBox="0 0 12 12">
                                                        <path fill="#9ca3af" d="M6 8L2 4h8z" />
                                                    </svg>
                                                </button>
                                                <ul class="modal-pp-menu" id="activityPerPageMenu" style="display:none;">
                                                    <li onclick="window.setModalPerPage('activity', 5, this)"
                                                        class="selected">5</li>
                                                    <li onclick="window.setModalPerPage('activity', 10, this)">10</li>
                                                    <li onclick="window.setModalPerPage('activity', 20, this)">20</li>
                                                    <li onclick="window.setModalPerPage('activity', 50, this)">50</li>
                                                    <li onclick="window.setModalPerPage('activity', 100, this)">100</li>
                                                    <li onclick="window.setModalPerPage('activity', 500, this)">500</li>
                                                    <li onclick="window.setModalPerPage('activity', 'all', this)">All Data
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showing-info">
                                            <span id="activityShowingInfo" class="showing-text">0 data</span>
                                        </div>

                                        <div class="pagination-wrapper" id="activityPaginationControls"
                                            style="display:flex; gap:0.5rem;">
                                            <!-- Pagination Buttons -->
                                        </div>
                                    </div>
                                </div>

                                <div id="activityEmptyState" class="empty-state hidden">
                                    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h3 class="empty-state-title">Tidak ada Log Aktivitas</h3>
                                    <p class="empty-state-description">User Belum Melakukan Aktivitas</p>
                                </div>
                            </div>
                        </div>
                    </div>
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
                    <form id="editUserForm" method="POST" novalidate>
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="editUserId" name="user_id">
                        <input type="hidden" id="edit_name" name="name">

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="edit_first_name">Nama Depan</label>
                                <input type="text" id="edit_first_name" name="first_name" class="form-input"
                                    placeholder="Firstname" required>
                                <small class="form-error" id="edit_first_name_error"></small>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="edit_last_name">Nama Belakang</label>
                                <input type="text" id="edit_last_name" name="last_name" class="form-input"
                                    placeholder="Lastname" required>
                                <small class="form-error" id="edit_last_name_error"></small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_email">Email</label>
                            <input type="email" id="edit_email" name="email" class="form-input" placeholder="Email"
                                required>
                            <small class="form-error" id="edit_email_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_phone">No. Telepon (Opsional)</label>
                            <input type="text" id="edit_phone" name="phone" class="form-input"
                                placeholder="Masukkan nomor telepon">
                            <small class="form-error" id="edit_phone_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_password">Password Baru (Kosongkan jika tidak ingin
                                mengubah)</label>
                            <input type="password" id="edit_password" name="password" class="form-input"
                                placeholder="Password">
                            <small class="form-error" id="edit_password_error"></small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="edit_password_confirmation">Konfirmasi Password</label>
                            <input type="password" id="edit_password_confirmation" name="password_confirmation"
                                class="form-input" placeholder="Confirm password">
                            <small class="form-error" id="edit_password_confirmation_error"></small>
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
    </div>
@endsection

@push('styles')
    <style>
        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            box-sizing: border-box;
        }

        .modal.hidden {
            display: none;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            z-index: 10001;
            backdrop-filter: blur(2px);
        }

        .modal-content {
            position: relative;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow: auto;
            z-index: 10002;
            margin: auto;
        }

        /* Full screen modal for user data */
        .modal-content.modal-fullscreen {
            max-width: 90vw;
            width: 90vw;
            max-height: 90vh;
            height: 90vh;
            border-radius: 0;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .modal-content.modal-large {
            max-width: 1200px;
            width: 95%;
            max-height: 90vh;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 1.75rem;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
            background: #ffffff;
        }

        .modal-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
            letter-spacing: -0.02em;
        }

        .modal-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: #9ca3af;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .modal-close svg {
            width: 22px;
            height: 22px;
        }

        .modal-body {
            padding: 1.75rem;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        .modal-fullscreen .modal-body {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            max-height: none;
        }

        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.875rem;
            padding: 1.25rem 1.75rem;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .modal-footer .btn {
            min-width: 120px;
            height: 44px;
            font-size: 0.9375rem;
            font-weight: 600;
            padding: 0 1.5rem;
        }

        .modal-footer .btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1.5px solid #d1d5db;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .modal-footer .btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .modal-footer .btn-primary {
            box-shadow: 0 2px 8px rgba(0, 34, 118, 0.25);
        }

        .modal-footer .btn-primary:hover {
            box-shadow: 0 4px 12px rgba(0, 34, 118, 0.35);
        }

        /* Modal Large for User Data */
        .modal-large {
            max-width: 1200px;
            width: 95%;
        }

        .modal-large .modal-body {
            padding: 0;
        }

        /* Action Badge */
        .action-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            background: #e0e7ff;
            color: #3730a3;
            border-radius: 4px;
        }

        /* Loader */
        .loader {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f4f6;
            border-top-color: #002070;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* User Data Tabs */
        .user-data-tabs {
            display: flex;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1rem;
        }

        .user-data-tab-button {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
            background: transparent;
            border: none;
            cursor: pointer;
            position: relative;
            transition: color 0.2s ease;
        }

        .user-data-tab-button:hover {
            color: #002070;
        }

        .user-data-tab-button.active {
            color: #002070;
            font-weight: 600;
        }

        .user-data-tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #002070;
        }

        .user-data-tab-panel {
            padding: 0 1.5rem 1.5rem;
        }

        .user-data-tab-panel.hidden {
            display: none;
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
            text-align: center;
        }

        .empty-state.hidden {
            display: none;
        }

        .empty-state-icon {
            width: 64px;
            height: 64px;
            color: #d1d5db;
            margin-bottom: 1rem;
        }

        .empty-state-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
            margin: 0 0 0.5rem;
        }

        .empty-state-description {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
        }

        /* Form Styles */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 0.5rem;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.375rem;
        }

        .form-input,
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.9375rem;
            color: #1f2937;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .form-input:focus,
        .form-control:focus {
            outline: none;
            border-color: #002276;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background: #ffffff;
        }

        /* Form Error Styles */
        .form-error {
            display: block;
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 0.375rem;
            line-height: 1rem;
        }

        .form-error:empty {
            display: none;
            margin-top: 0;
        }

        .form-input.error,
        .form-control.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .form-input.error:focus,
        .form-control.error:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #002070 0%, #4338ca 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);
        }

        /* Delete Confirmation */
        .delete-confirmation {
            text-align: center;
            padding: 1rem;
        }

        .delete-icon {
            width: 64px;
            height: 64px;
            color: #f59e0b;
            margin-bottom: 1rem;
        }

        .delete-confirmation h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 0.5rem;
        }

        .delete-confirmation p {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-icon-action {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            border-radius: 6px;
            cursor: pointer;
            color: #6b7280;
            transition: all 0.2s ease;
        }

        .btn-icon-action:hover {
            background: #f3f4f6;
        }

        .btn-icon-action svg {
            width: 18px;
            height: 18px;
        }

        .btn-view-user:hover {
            color: #002276;
        }

        .btn-status:hover {
            color: #f59e0b;
        }

        .btn-delete-user:hover {
            color: #ef4444;
            background: #fef2f2;
        }

        /* Loader */
        .loader {
            width: 40px;
            height: 40px;
            border: 3px solid #e5e7eb;
            border-top-color: #002276;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Unified Loading Popup Styles */
        .animated-popup.swal2-popup {
            padding: 2.5rem 3rem;
            border-radius: 16px;
            width: 560px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .animated-popup .swal2-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
        }

        .animated-popup .swal2-html-container {
            font-size: 1rem;
            color: #6b7280;
            margin: 0;
        }

        .animated-popup .custom-loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 1.5rem;
        }

        /* Custom Icon Styles - Remove Default SweetAlert2 Icon Styling */
        .animated-popup .swal2-icon-custom {
            border: none !important;
            margin: 1.5rem auto 1rem !important;
            padding: 0 !important;
            width: auto !important;
            height: auto !important;
            background: transparent !important;
        }

        .animated-popup .swal2-icon-custom::before,
        .animated-popup .swal2-icon-custom::after {
            display: none !important;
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

        /* Ensure modals are not affected by sidebar state */
        .modal,
        .modal-overlay,
        .modal-content {
            /* Force modals to ignore any parent transformations or positioning */
            transform: none !important;
        }

        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden;
        }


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
            color: #002070;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-nav:hover:not(.page-item.disabled .page-nav) {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: #ffffff;
            border-color: #002070;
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
    <script>
        // Custom icon SVG constants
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

        // Show session flash messages
        @if (session('success'))
            Swal.fire({
                iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                customClass: {
                    popup: 'animated-popup',
                    icon: 'swal2-icon-custom'
                }
            }).then(() => {
                // Reload page to show new user
                location.reload();
            });
        @endif

        @if (session('error'))
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: 'Gagal!',
                text: '{{ session('error') }}',
                customClass: {
                    popup: 'animated-popup',
                    icon: 'swal2-icon-custom'
                }
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                iconHtml: CUSTOM_ERROR_ICON_SVG,
                title: 'Gagal!',
                html: '<ul style="text-align: left; padding-left: 20px;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                customClass: {
                    popup: 'animated-popup',
                    icon: 'swal2-icon-custom'
                }
            });
        @endif

        (function() {
            document.addEventListener('click', function(e) {
                // Close all dropdowns when clicking outside
                if (!e.target.closest('.action-menu-btn') && !e.target.closest('.action-dropdown')) {
                    document.querySelectorAll('.action-dropdown.show').forEach(dropdown => {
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
        })();

        // Tab Filter Handler
        (function() {
            const tabs = document.querySelectorAll('.main-table-tabs > .table-tab');
            const rows = document.querySelectorAll('#users-table-body tr');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.dataset.filter;

                    // Filter rows by role
                    rows.forEach(row => {
                        const role = row.dataset.role;

                        if (filter === 'all') {
                            row.style.display = '';
                        } else if (filter === role) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    // Renumber visible rows after filtering
                    renumberVisibleRows();

                    // Update tab counts after filtering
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
                let adminCount = 0,
                    userCount = 0;

                rows.forEach(row => {
                    const role = row.dataset.role;

                    if (role === 'admin') adminCount++;
                    else if (role === 'user') userCount++;
                });

                // Update count displays if they exist
                const adminTab = document.querySelector('[data-filter="admin"] .tab-count');
                const userTab = document.querySelector('[data-filter="user"] .tab-count');
                const allTab = document.querySelector('[data-filter="all"] .tab-count');

                if (adminTab) adminTab.textContent = `(${adminCount})`;
                if (userTab) userTab.textContent = `(${userCount})`;
                if (allTab) allTab.textContent = `(${adminCount + userCount})`;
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
            const rowCheckboxes = document.querySelectorAll('.data-table tbody .user-checkbox');
            const selectionCounter = document.getElementById('selectionCounter');
            const selectionCount = document.getElementById('selectionCount');

            function updateSelectionCounter() {
                const checkedCount = document.querySelectorAll('.data-table tbody .user-checkbox:checked').length;
                if (checkedCount > 0) {
                    selectionCount.textContent = checkedCount;
                    selectionCounter.classList.add('show');
                } else {
                    selectionCounter.classList.remove('show');
                }
            }

            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateSelectionCounter();
                });
            }

            // Add change event to individual checkboxes
            rowCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    // Update select all checkbox state
                    const allChecked = document.querySelectorAll('.data-table tbody .user-checkbox')
                        .length;
                    const checkedCount = document.querySelectorAll(
                        '.data-table tbody .user-checkbox:checked').length;

                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = checkedCount === allChecked;
                        selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < allChecked;
                    }

                    updateSelectionCounter();
                });
            });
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

        // ========================================
        // USER MODAL FUNCTIONS
        // ========================================

        // Store current user data for filtering
        let currentUserFakturs = [];
        let currentUserActivities = [];
        let currentUserId = null;

        // Format number helper
        function formatNumber(num) {
            if (!num) return '0';
            return parseInt(num).toLocaleString('id-ID');
        }

        // Format date helper
        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // View User Data Modal
        function viewUserData(userId, userName) {
            currentUserId = userId;
            const modal = document.getElementById('UserDataModal');
            const modalName = document.getElementById('userDataModalName');
            const content = document.getElementById('userDataContent');

            if (modalName) modalName.textContent = userName;
            // Ensure content is visible immediately since we load before showing modal
            if (content) content.classList.remove('hidden');

            // Reset to fakturs tab
            switchUserDataTab('fakturs');

            // Show loading popup with custom styling
            Swal.fire({
                title: "Memuat Data...",
                html: `
                    <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang mengambil detail user</p>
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
                showCancelButton: false,
                customClass: {
                    popup: "animated-popup",
                },
            });

            // Fetch user data via AJAX
            fetch(`/admin/users/${userId}/data`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    Swal.close(); // Close loading popup

                    // Check if request was successful
                    if (!data.success) {
                        throw new Error(data.message || 'Gagal memuat data');
                    }

                    // Open modal only after successful data load
                    modal.classList.remove('hidden');
                    document.body.classList.add('modal-open');

                    // Store data for filtering
                    currentUserFakturs = data.fakturs || [];
                    currentUserActivities = data.activities || [];

                    // Update tab counts
                    document.getElementById('fakturTabCount').textContent = `(${currentUserFakturs.length})`;
                    document.getElementById('activityTabCount').textContent = `(${currentUserActivities.length})`;

                    // Calculate faktur stats
                    const fakturStats = {
                        all: currentUserFakturs.length,
                        credited: currentUserFakturs.filter(f => f.status_faktur === 'CREDITED').length,
                        pending: currentUserFakturs.filter(f => ['PENDING', 'INVALID'].includes(f.status_faktur))
                            .length,
                        uncredited: currentUserFakturs.filter(f => f.status_faktur === 'UNCREDITED').length,
                        valid: currentUserFakturs.filter(f => f.score === '7/7').length,
                        invalid: currentUserFakturs.filter(f => f.score !== '7/7').length
                    };

                    // Update faktur filter counts
                    document.getElementById('fakturAllCount').textContent = `(${fakturStats.all})`;
                    document.getElementById('fakturCreditedCount').textContent = `(${fakturStats.credited})`;
                    document.getElementById('fakturPendingCount').textContent = `(${fakturStats.pending})`;
                    document.getElementById('fakturUncreditedCount').textContent = `(${fakturStats.uncredited})`;
                    document.getElementById('fakturValidCount').textContent = `(${fakturStats.valid})`;
                    document.getElementById('fakturInvalidCount').textContent = `(${fakturStats.invalid})`;

                    // Calculate activity stats by days
                    const now = new Date();
                    const oneDay = 24 * 60 * 60 * 1000;
                    const activityStats = {
                        all: currentUserActivities.length,
                        day1: currentUserActivities.filter(a => (now - new Date(a.created_at)) <= oneDay).length,
                        day3: currentUserActivities.filter(a => (now - new Date(a.created_at)) <= (3 * oneDay))
                            .length,
                        day7: currentUserActivities.filter(a => (now - new Date(a.created_at)) <= (7 * oneDay))
                            .length
                    };

                    // Update activity filter counts
                    document.getElementById('activityAllCount').textContent = `(${activityStats.all})`;
                    document.getElementById('activity1dayCount').textContent = `(${activityStats.day1})`;
                    document.getElementById('activity3dayCount').textContent = `(${activityStats.day3})`;
                    document.getElementById('activity7dayCount').textContent = `(${activityStats.day7})`;

                    // Render tables
                    renderFakturTable(currentUserFakturs);
                    renderActivityTable(currentUserActivities);
                })
                .catch(error => {
                    console.error('Error fetching user data:', error);
                    Swal.fire({
                        iconHtml: CUSTOM_ERROR_ICON_SVG,
                        title: 'Gagal Memuat Data',
                        text: error.message || 'Terjadi kesalahan saat mengambil data user',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            popup: 'animated-popup',
                            icon: 'swal2-icon-custom'
                        }
                    });
                });
        }

        // Initialize Pagination Variables
        let fakturPerPage = 5;
        let fakturCurrentPage = 1;
        let currentFilteredFakturs = [];

        // Pagination Helper Functions
        window.toggleFakturPerPageMenu = function() {
            const menu = document.getElementById('fakturPerPageMenu');
            if (menu) menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        window.changeFakturPerPage = function(val) {
            fakturPerPage = val;
            fakturCurrentPage = 1;
            document.getElementById('fakturPerPageText').textContent = val === 'all' ? 'All Data' : val;
            document.getElementById('fakturPerPageMenu').style.display = 'none';
            renderFakturTable(currentFilteredFakturs);
        }

        window.changeFakturPage = function(page) {
            fakturCurrentPage = page;
            renderFakturTable(currentFilteredFakturs);
        }

        function renderFakturPaginationControls(total, perPage, currentPage) {
            const container = document.getElementById('fakturPaginationControls');
            if (!container) return;

            if (perPage === 'all' || total <= perPage) {
                container.innerHTML = '';
                return;
            }

            const totalPages = Math.ceil(total / perPage);
            let html = '';

            // Prev Button
            html += `<button type="button" class="btn-pagination"
                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb; border-radius: 6px; background: white; color: ${currentPage === 1 ? '#9ca3af' : '#4b5563'}; cursor:${currentPage === 1 ? 'not-allowed' : 'pointer'};"
                onclick="${currentPage > 1 ? `changeFakturPage(${currentPage - 1})` : ''}">&lt;</button>`;

            // Next Button
            html += `<button type="button" class="btn-pagination"
                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb; border-radius: 6px; background: white; color: ${currentPage === totalPages ? '#9ca3af' : '#4b5563'}; cursor:${currentPage === totalPages ? 'not-allowed' : 'pointer'};"
                onclick="${currentPage < totalPages ? `changeFakturPage(${currentPage + 1})` : ''}">&gt;</button>`;

            container.innerHTML = html;
        }

        // Render faktur table
        function renderFakturTable(fakturs) {
            if (fakturs) {
                currentFilteredFakturs = fakturs;
            } else {
                fakturs = currentFilteredFakturs;
            }

            const fakturBody = document.getElementById('userData_tableBody');
            const tableWrapper = document.getElementById('fakturTableWrapper');
            const emptyState = document.getElementById('fakturEmptyState');
            const showingInfo = document.getElementById('fakturShowingInfo');

            if (fakturs && fakturs.length > 0) {
                // Pagination Logic
                let displayData = fakturs;
                let start = 0;
                let end = fakturs.length;

                if (fakturPerPage !== 'all') {
                    start = (fakturCurrentPage - 1) * fakturPerPage;
                    end = start + fakturPerPage;
                    displayData = fakturs.slice(start, end);
                }

                fakturBody.innerHTML = displayData.map((faktur, index) => {
                    // Adjust index for absolute numbering
                    const absoluteIndex = start + index + 1;
                    return `
                            <tr data-status="${faktur.status_faktur}">
                                <td class="sticky-col col-checkbox">
                                    <span class="row-number">${absoluteIndex}</span>
                                </td>
                                <td class="sticky-col col-faktur">
                                    <span class="cell-faktur">${faktur.nomor_faktur || '-'}</span>
                                </td>
                                <td class="sticky-col col-jenisfaktur">
                                    ${faktur.jenis_faktur || '-'}
                                </td>
                                <td class="sticky-col col-status">
                                    <span class="status-pill status-${(faktur.status_faktur || '').toLowerCase()}">${faktur.status_faktur || '-'}</span>
                                </td>
                                <td class="scrollable-col">${faktur.nama_penjual || '-'}</td>
                                <td class="scrollable-col">${faktur.npwp_penjual || '-'}</td>
                                <td class="scrollable-col">${faktur.tanggal_faktur || '-'}</td>
                                <td class="scrollable-col">Rp ${formatNumber(faktur.harga_jual)}</td>
                                <td class="scrollable-col">Rp ${formatNumber(faktur.ppn)}</td>
                                <td class="scrollable-col">
                                    <span class="score-pill ${faktur.score === '7/7' ? 'score-perfect' : 'score-partial'}">
                                        ${faktur.score || '-'}
                                    </span>
                                </td>
                                <td class="scrollable-col">${faktur.updated_at ? formatDate(faktur.updated_at) : (faktur.compare_at ? formatDate(faktur.compare_at) : (faktur.created_at ? formatDate(faktur.created_at) : '-'))}</td>

                            </tr>
                        `
                }).join('');

                tableWrapper.classList.remove('hidden');
                emptyState.classList.add('hidden');

                // Update Showing Info
                const total = fakturs.length;
                const showEnd = Math.min(end, total);
                showingInfo.textContent = `${start + 1} - ${showEnd} dari ${total}`;

                // Render Pagination Controls
                renderFakturPaginationControls(total, fakturPerPage, fakturCurrentPage);

            } else {
                fakturBody.innerHTML = '';
                tableWrapper.classList.add('hidden');
                emptyState.classList.remove('hidden');
                showingInfo.textContent = '0 data';
                renderFakturPaginationControls(0, fakturPerPage, 1);
            }
        }

        // Initialize Activity Pagination Variables
        let activityPerPage = 5;
        let activityCurrentPage = 1;
        let currentFilteredActivities = [];

        // Activity Pagination Helper Functions
        window.toggleActivityPerPageMenu = function() {
            const menu = document.getElementById('activityPerPageMenu');
            if (menu) menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }

        window.changeActivityPerPage = function(val) {
            activityPerPage = val;
            activityCurrentPage = 1;
            document.getElementById('activityPerPageText').textContent = val === 'all' ? 'All Data' : val;
            document.getElementById('activityPerPageMenu').style.display = 'none';
            renderActivityTable(currentFilteredActivities);
        }

        window.changeActivityPage = function(page) {
            activityCurrentPage = page;
            renderActivityTable(currentFilteredActivities);
        }

        function renderActivityPaginationControls(total, perPage, currentPage) {
            const container = document.getElementById('activityPaginationControls');
            if (!container) return;

            if (perPage === 'all' || total <= perPage) {
                container.innerHTML = '';
                return;
            }

            const totalPages = Math.ceil(total / perPage);
            let html = '';

            html += `<button type="button" class="btn-pagination"
                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb; border-radius: 6px; background: white; color: ${currentPage === 1 ? '#9ca3af' : '#4b5563'}; cursor:${currentPage === 1 ? 'not-allowed' : 'pointer'};"
                onclick="${currentPage > 1 ? `changeActivityPage(${currentPage - 1})` : ''}">&lt;</button>`;

            html += `<button type="button" class="btn-pagination"
                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb; border-radius: 6px; background: white; color: ${currentPage === totalPages ? '#9ca3af' : '#4b5563'}; cursor:${currentPage === totalPages ? 'not-allowed' : 'pointer'};"
                onclick="${currentPage < totalPages ? `changeActivityPage(${currentPage + 1})` : ''}">&gt;</button>`;

            container.innerHTML = html;
        }

        // Render activity table
        function renderActivityTable(activities) {
            if (activities) {
                currentFilteredActivities = activities;
            } else {
                activities = currentFilteredActivities;
            }

            const activityBody = document.getElementById('activity_tableBody');
            const tableWrapper = document.getElementById('activityTableWrapper');
            const emptyState = document.getElementById('activityEmptyState');
            const showingInfo = document.getElementById('activityShowingInfo');

            if (activities && activities.length > 0) {
                // Pagination Logic
                let displayData = activities;
                let start = 0;
                let end = activities.length;

                if (activityPerPage !== 'all') {
                    start = (activityCurrentPage - 1) * activityPerPage;
                    end = start + activityPerPage;
                    displayData = activities.slice(start, end);
                }

                activityBody.innerHTML = displayData.map((activity, index) => {
                    // Adjust index for absolute numbering
                    const absoluteIndex = start + index + 1;
                    return `
                            <tr>
                                <td class="scrollable-col">
                                    <span class="row-number">${absoluteIndex}</span>
                                </td>
                                <td class="scrollable-col">
                                    <span class="action-badge">${activity.action || '-'}</span>
                                </td>
                                <td class="scrollable-col">${activity.description || '-'}</td>
                                <td class="scrollable-col">${formatDate(activity.created_at)}</td>
                                <td class="scrollable-col">${activity.ip_address || '-'}</td>
                                <td class="scrollable-col" style="white-space: normal; min-width: 200px; text-align: left;">${shortenUserAgent(activity.user_agent)}</td>
                            </tr>
                        `
                }).join('');
                tableWrapper.classList.remove('hidden');
                emptyState.classList.add('hidden');

                // Update Showing Info
                const total = activities.length;
                const showEnd = Math.min(end, total);
                showingInfo.textContent = `${start + 1} - ${showEnd} dari ${total}`;

                // Render Pagination Controls
                renderActivityPaginationControls(total, activityPerPage, activityCurrentPage);

            } else {
                activityBody.innerHTML = '';
                tableWrapper.classList.add('hidden');
                emptyState.classList.remove('hidden');
                showingInfo.textContent = '0 data';
                renderActivityPaginationControls(0, activityPerPage, 1);
            }
        }

        // Global Manual Toggle Functions with Fixed Positioning
        window.manualToggleFakturMenu = function(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('fakturPerPageMenu');
            const trigger = document.getElementById('fakturPerPageTrigger');
            const other = document.getElementById('activityPerPageMenu');
            const otherTrigger = document.getElementById('activityPerPageTrigger');

            // Close other
            if (other) {
                other.style.display = 'none';
                if (otherTrigger) otherTrigger.classList.remove('active');
            }

            // Toggle
            if (menu && trigger) {
                if (menu.style.display === 'block') {
                    menu.style.display = 'none';
                    trigger.classList.remove('active');
                } else {
                    // Calculate Position
                    menu.style.display = 'block';
                    trigger.classList.add('active');
                    const rect = trigger.getBoundingClientRect();
                    menu.style.position = 'fixed';
                    menu.style.left = rect.left + 'px';
                    menu.style.bottom = (window.innerHeight - rect.top + 5) + 'px';
                    menu.style.top = 'auto';
                    menu.style.width = Math.max(rect.width, 80) + 'px';
                }
            }
        };

        window.manualToggleActivityMenu = function(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('activityPerPageMenu');
            const trigger = document.getElementById('activityPerPageTrigger');
            const other = document.getElementById('fakturPerPageMenu');
            const otherTrigger = document.getElementById('fakturPerPageTrigger');

            // Close other
            if (other) {
                other.style.display = 'none';
                if (otherTrigger) otherTrigger.classList.remove('active');
            }

            // Toggle
            if (menu && trigger) {
                if (menu.style.display === 'block') {
                    menu.style.display = 'none';
                    trigger.classList.remove('active');
                } else {
                    // Calculate Position
                    menu.style.display = 'block';
                    trigger.classList.add('active');
                    const rect = trigger.getBoundingClientRect();
                    menu.style.position = 'fixed';
                    menu.style.left = rect.left + 'px';
                    menu.style.bottom = (window.innerHeight - rect.top + 5) + 'px';
                    menu.style.top = 'auto';
                    menu.style.width = Math.max(rect.width, 80) + 'px';
                }
            }
        };

        // Helper to set page and update UI
        window.setModalPerPage = function(type, val, el) {
            // Call existing logic
            if (type === 'faktur') changeFakturPerPage(val);
            if (type === 'activity') changeActivityPerPage(val);

            // Update UI classes
            if (el && el.parentElement) {
                const items = el.parentElement.querySelectorAll('li');
                items.forEach(i => i.classList.remove('selected'));
                el.classList.add('selected');

                // Close menu
                el.parentElement.style.display = 'none';

                // Remove active class from trigger
                let triggerId = type === 'faktur' ? 'fakturPerPageTrigger' : 'activityPerPageTrigger';
                let trigger = document.getElementById(triggerId);
                if (trigger) trigger.classList.remove('active');
            }
        };

        // Global Click to Close
        document.addEventListener('click', function(e) {
            // Check if click is outside both dropdowns
            const fMenu = document.getElementById('fakturPerPageMenu');
            const fTrigger = document.getElementById('fakturPerPageTrigger');
            const aMenu = document.getElementById('activityPerPageMenu');
            const aTrigger = document.getElementById('activityPerPageTrigger');

            // Close Faktur menu if click is outside
            if (fMenu && fMenu.style.display === 'block') {
                if (!fTrigger || (!fTrigger.contains(e.target) && !fMenu.contains(e.target))) {
                    fMenu.style.display = 'none';
                    if (fTrigger) fTrigger.classList.remove('active');
                }
            }

            // Close Activity menu if click is outside
            if (aMenu && aMenu.style.display === 'block') {
                if (!aTrigger || (!aTrigger.contains(e.target) && !aMenu.contains(e.target))) {
                    aMenu.style.display = 'none';
                    if (aTrigger) aTrigger.classList.remove('active');
                }
            }
        });

        // Shorten user agent for display
        // User agent display helper
        function shortenUserAgent(ua) {
            return ua || '-';
        }

        // Filter faktur by status
        function filterFakturs(status) {
            // Reset page on filter change
            fakturCurrentPage = 1;

            let filtered = currentUserFakturs;
            if (status === 'credited') {
                filtered = currentUserFakturs.filter(f => f.status_faktur === 'CREDITED');
            } else if (status === 'pending') {
                filtered = currentUserFakturs.filter(f => ['PENDING', 'INVALID'].includes(f.status_faktur));
            } else if (status === 'uncredited') {
                filtered = currentUserFakturs.filter(f => f.status_faktur === 'UNCREDITED');
            } else if (status === 'valid') {
                filtered = currentUserFakturs.filter(f => f.score === '7/7');
            } else if (status === 'invalid') {
                filtered = currentUserFakturs.filter(f => f.score !== '7/7');
            }
            renderFakturTable(filtered);
        }

        // Filter activities by period
        function filterActivities(days) {
            const now = new Date();
            const oneDay = 24 * 60 * 60 * 1000;
            let filtered = currentUserActivities;

            if (days > 0) {
                filtered = currentUserActivities.filter(a => (now - new Date(a.created_at)) <= (days * oneDay));
            }
            renderActivityTable(filtered);
        }

        // Refresh faktur data
        function refreshFakturData() {
            if (currentUserId) {
                const userName = document.getElementById('userDataModalName').textContent;
                viewUserData(currentUserId, userName);
            }
        }

        // Refresh activity data
        function refreshActivityData() {
            if (currentUserId) {
                const userName = document.getElementById('userDataModalName').textContent;
                viewUserData(currentUserId, userName);
            }
        }

        // Move modals to body to ensure z-index works correctly (above sidebar)
        document.addEventListener('DOMContentLoaded', function() {
            const modals = ['UserDataModal', 'editUserModal', 'deleteModal', 'addUserModal'];
            modals.forEach(id => {
                const modal = document.getElementById(id);
                if (modal) {
                    document.body.appendChild(modal);
                }
            });
        });

        // Initialize filter click handlers
        document.addEventListener('DOMContentLoaded', function() {
            // Faktur filter tabs
            document.querySelectorAll('.faktur-filter').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.faktur-filter').forEach(b => b.classList.remove(
                        'active'));
                    this.classList.add('active');
                    const filter = this.dataset.filter;
                    filterFakturs(filter);
                });
            });

            // Activity filter tabs
            document.querySelectorAll('.activity-filter').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.activity-filter').forEach(b => b.classList.remove(
                        'active'));
                    this.classList.add('active');
                    const period = this.dataset.period || 0;
                    const filter = this.dataset.filter;
                    if (filter === 'all') {
                        filterActivities(0);
                    } else {
                        filterActivities(parseInt(period));
                    }
                });
            });

            // Faktur search
            const fakturSearch = document.getElementById('fakturSearchInput');
            if (fakturSearch) {
                fakturSearch.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    const filtered = currentUserFakturs.filter(f =>
                        (f.nomor_faktur && f.nomor_faktur.toLowerCase().includes(query)) ||
                        (f.nama_penjual && f.nama_penjual.toLowerCase().includes(query)) ||
                        (f.npwp_penjual && f.npwp_penjual.toLowerCase().includes(query))
                    );
                    renderFakturTable(filtered);
                });
            }

            // Activity search
            const activitySearch = document.getElementById('activitySearchInput');
            if (activitySearch) {
                activitySearch.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    const filtered = currentUserActivities.filter(a =>
                        (a.action && a.action.toLowerCase().includes(query)) ||
                        (a.description && a.description.toLowerCase().includes(query)) ||
                        (a.ip_address && a.ip_address.toLowerCase().includes(query))
                    );
                    renderActivityTable(filtered);
                });
            }

            // Select All Logic
            const selectAll = document.getElementById('selectAll');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectionCounter = document.getElementById('selectionCounter');
            const selectionCount = document.getElementById('selectionCount');

            function toggleRowSelection(cb) {
                const row = cb.closest('tr');
                if (cb.checked) {
                    row.classList.add('selected');
                } else {
                    row.classList.remove('selected');
                }
            }

            // Function to get visible rows
            function getVisibleRowCheckboxes() {
                return Array.from(document.querySelectorAll('.user-checkbox')).filter(cb => {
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
                if (!selectAll) return;

                const visibleCheckboxes = getVisibleRowCheckboxes();

                if (visibleCheckboxes.length === 0) {
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                    return;
                }

                const allChecked = visibleCheckboxes.every(cb => cb.checked);
                const someChecked = visibleCheckboxes.some(cb => cb.checked);

                selectAll.checked = allChecked;
                selectAll.indeterminate = someChecked && !allChecked;
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    const isChecked = this.checked;
                    getVisibleRowCheckboxes().forEach(cb => {
                        cb.checked = isChecked;
                        toggleRowSelection(cb);
                    });
                    updateSelectionCounter();
                });
            }

            userCheckboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    toggleRowSelection(this);
                    updateSelectionCounter();
                    updateSelectAllState();
                });
            });

            // Update on initial load and when filters change
            // Hook into filter listener to update counters
            const originalFilterTabs = document.querySelectorAll('.main-table-tabs > .table-tab');
            originalFilterTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Timeout to let the original filter logic run first
                    setTimeout(() => {
                        updateSelectionCounter();
                        updateSelectAllState();
                    }, 10);
                });
            });

            // Also for search input
            const searchInput = document.querySelector('.table-search-input');
            if (searchInput) {
                 searchInput.addEventListener('input', function() {
                    setTimeout(() => {
                        updateSelectionCounter();
                        updateSelectAllState();
                    }, 350); // slightly longer than the search debounce
                });
            }
        });

        function closeUserDataModal() {
            document.getElementById('UserDataModal').classList.add('hidden');
            document.body.classList.remove('modal-open');
            currentUserFakturs = [];
            currentUserActivities = [];
            currentUserId = null;
        }

        function switchUserDataTab(tab) {
            const fakturTab = document.getElementById('tabFakturs');
            const activityTab = document.getElementById('tabActivity');
            const fakturPanel = document.getElementById('userData_tab_fakturs');
            const activityPanel = document.getElementById('userData_tab_activity');

            if (tab === 'fakturs') {
                fakturTab.classList.add('active');
                activityTab.classList.remove('active');
                fakturPanel.classList.remove('hidden');
                activityPanel.classList.add('hidden');
            } else {
                fakturTab.classList.remove('active');
                activityTab.classList.add('active');
                fakturPanel.classList.add('hidden');
                activityPanel.classList.remove('hidden');
            }
        }

        // Edit User Modal
        function editUser(userId) {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');

            // Show loading popup with custom styling
            Swal.fire({
                title: "Memuat Data...",
                html: `
                    <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang mengambil data user</p>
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
                showCancelButton: false,
                customClass: {
                    popup: "animated-popup",
                },
            });

            // Fetch user data
            fetch(`/admin/users/${userId}/edit`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    Swal.close(); // Close loader

                    const user = data.user;
                    document.getElementById('editUserId').value = user.id;

                    // Split full name into first and last name
                    const nameParts = (user.name || '').trim().split(' ');
                    const firstName = nameParts[0] || '';
                    const lastName = nameParts.slice(1).join(' ') || '';
                    document.getElementById('edit_first_name').value = firstName;
                    document.getElementById('edit_last_name').value = lastName;
                    document.getElementById('edit_name').value = user.name;

                    document.getElementById('edit_email').value = user.email;
                    document.getElementById('edit_phone').value = user.phone || '';
                    document.getElementById('edit_password').value = '';
                    document.getElementById('edit_password_confirmation').value = '';

                    form.action = `/admin/users/${userId}`;
                    modal.classList.remove('hidden');
                    document.body.classList.add('modal-open');
                })
                .catch(error => {
                    console.error('Error fetching user:', error);
                    Swal.fire({
                        iconHtml: CUSTOM_ERROR_ICON_SVG,
                        title: 'Gagal',
                        text: 'Gagal memuat data user',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-danger',
                            popup: 'animated-popup',
                            icon: 'swal2-icon-custom'
                        }
                    });
                });
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.add('hidden');
            document.body.classList.remove('modal-open');
        }

        // Handle Edit User form submission to concatenate names
        document.getElementById('editUserForm').addEventListener('submit', function(e) {
            const firstName = document.getElementById('edit_first_name').value.trim();
            const lastName = document.getElementById('edit_last_name').value.trim();
            const fullName = firstName + (lastName ? ' ' + lastName : '');
            document.getElementById('edit_name').value = fullName;
        });

        // Add User Modal
        function openAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
            document.body.classList.add('modal-open');
            // Clear previous errors
            clearAddUserErrors();
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
            document.body.classList.remove('modal-open');
            // Clear form and errors
            document.getElementById('addUserForm').reset();
            clearAddUserErrors();
        }

        function clearAddUserErrors() {
            ['email', 'phone', 'password', 'password_confirmation'].forEach(field => {
                const input = document.getElementById(`add_${field}`);
                const error = document.getElementById(`add_${field}_error`);
                if (input) input.classList.remove('error');
                if (error) error.textContent = '';
            });
        }

        function validateEmail(email) {
            // Email harus @gmail.com atau domain perusahaan apapun
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) return false;

            const emailLower = email.toLowerCase();

            // Terima @gmail.com
            if (emailLower.endsWith('@gmail.com')) return true;

            // Tolak email publik lainnya (yahoo, hotmail, outlook, dll)
            const publicDomains = ['@yahoo.com', '@yahoo.co.id', '@hotmail.com', '@outlook.com', '@live.com', '@aol.com'];
            if (publicDomains.some(domain => emailLower.endsWith(domain))) return false;

            // Terima semua domain perusahaan lainnya
            return true;
        }

        function validatePhone(phone) {
            if (!phone || phone.trim() === '') return true; // Optional field
            const phoneRegex = /^\d{10,13}$/;
            return phoneRegex.test(phone);
        }

        function validatePassword(password) {
            return password.length >= 8;
        }

        function validateAddUserForm() {
            let isValid = true;
            clearAddUserErrors();

            // Validate Email
            const email = document.getElementById('add_email').value.trim();
            if (!validateEmail(email)) {
                document.getElementById('add_email').classList.add('error');
                document.getElementById('add_email_error').textContent =
                    'harus menggunakan @gmail.com atau email perusahaan';
                isValid = false;
            }

            // Validate Phone
            const phone = document.getElementById('add_phone').value.trim();
            if (phone && !validatePhone(phone)) {
                document.getElementById('add_phone').classList.add('error');
                document.getElementById('add_phone_error').textContent = 'nomor telepon harus 10-13 digit angka';
                isValid = false;
            }

            // Validate Password
            const password = document.getElementById('add_password').value;
            if (!validatePassword(password)) {
                document.getElementById('add_password').classList.add('error');
                document.getElementById('add_password_error').textContent = 'password minimal 8 karakter';
                isValid = false;
            }

            // Validate Password Confirmation
            const passwordConfirmation = document.getElementById('add_password_confirmation').value;
            if (!validatePassword(passwordConfirmation)) {
                document.getElementById('add_password_confirmation').classList.add('error');
                document.getElementById('add_password_confirmation_error').textContent = 'password minimal 8 karakter';
                isValid = false;
            } else if (password !== passwordConfirmation) {
                document.getElementById('add_password_confirmation').classList.add('error');
                document.getElementById('add_password_confirmation_error').textContent = 'password tidak sama';
                isValid = false;
            }

            return isValid;
        }

        // Real-time validation
        document.getElementById('add_email')?.addEventListener('blur', function() {
            const email = this.value.trim();
            if (email && !validateEmail(email)) {
                this.classList.add('error');
                document.getElementById('add_email_error').textContent =
                    'harus menggunakan @gmail.com atau email perusahaan';
            } else {
                this.classList.remove('error');
                document.getElementById('add_email_error').textContent = '';
            }
        });

        document.getElementById('add_phone')?.addEventListener('blur', function() {
            const phone = this.value.trim();
            if (phone && !validatePhone(phone)) {
                this.classList.add('error');
                document.getElementById('add_phone_error').textContent = 'nomor telepon harus 10-13 digit angka';
            } else {
                this.classList.remove('error');
                document.getElementById('add_phone_error').textContent = '';
            }
        });

        document.getElementById('add_password')?.addEventListener('blur', function() {
            const password = this.value;
            if (password && !validatePassword(password)) {
                this.classList.add('error');
                document.getElementById('add_password_error').textContent = 'password minimal 8 karakter';
            } else {
                this.classList.remove('error');
                document.getElementById('add_password_error').textContent = '';
            }
        });

        document.getElementById('add_password_confirmation')?.addEventListener('blur', function() {
            const password = document.getElementById('add_password').value;
            const passwordConfirmation = this.value;
            if (passwordConfirmation && !validatePassword(passwordConfirmation)) {
                this.classList.add('error');
                document.getElementById('add_password_confirmation_error').textContent =
                    'password minimal 8 karakter';
            } else if (passwordConfirmation && password !== passwordConfirmation) {
                this.classList.add('error');
                document.getElementById('add_password_confirmation_error').textContent = 'password tidak sama';
            } else {
                this.classList.remove('error');
                document.getElementById('add_password_confirmation_error').textContent = '';
            }
        });

        // Handle form submission: concatenate first_name and last_name
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate form
            if (!validateAddUserForm()) {
                return false;
            }

            const firstName = this.querySelector('[name="first_name"]').value.trim();
            const lastName = this.querySelector('[name="last_name"]').value.trim();
            const fullName = `${firstName} ${lastName}`.trim();

            console.log('Form submitting:', {
                firstName,
                lastName,
                fullName
            });

            // Create or update hidden name field
            let nameField = this.querySelector('[name="name"]');
            if (!nameField) {
                nameField = document.createElement('input');
                nameField.type = 'hidden';
                nameField.name = 'name';
                this.appendChild(nameField);
            }
            nameField.value = fullName;

            console.log('Name field set:', nameField.value);

            // Submit form manually
            this.submit();
        });

        // Delete User (Swal)
        function openDeleteUserModal(userId) {
            Swal.fire({
                title: 'Hapus User',
                html: 'Apakah Anda yakin ingin menghapus user ini?<br><small style="color: #6b7280;">Tindakan ini tidak dapat dibatalkan</small>',
                iconHtml: CUSTOM_WARNING_ICON_SVG,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                buttonsStyling: false,
                customClass: {
                    popup: 'animated-popup',
                    confirmButton: 'animated-button btn-danger',
                    cancelButton: 'animated-button',
                    icon: 'swal2-icon-custom'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performDelete(userId);
                }
            });
        }

        function performDelete(userId) {
            Swal.fire({
                title: "Menghapus...",
                html: `
                    <p style="font-size: 1rem; color: #6b7280; margin-bottom: 1.5rem;">Sedang menghapus user</p>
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
                showCancelButton: false,
                customClass: {
                    popup: "animated-popup",
                },
            });

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            iconHtml: CUSTOM_SUCCESS_ICON_SVG,
                            title: 'Berhasil!',
                            text: 'User berhasil dihapus',
                            showConfirmButton: false,
                            timer: 1500,
                            timerProgressBar: true,
                            buttonsStyling: false,
                            customClass: {
                                popup: 'animated-popup',
                                icon: 'swal2-icon-custom'
                            },
                            willClose: () => {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            iconHtml: CUSTOM_ERROR_ICON_SVG,
                            title: 'Gagal!',
                            text: data.message || 'Gagal menghapus user',
                            buttonsStyling: false,
                            customClass: {
                                popup: 'animated-popup',
                                confirmButton: 'animated-button',
                                icon: 'swal2-icon-custom'
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error deleting user:', error);
                    Swal.fire({
                        iconHtml: CUSTOM_ERROR_ICON_SVG,
                        title: 'Error!',
                        text: error.message || 'Terjadi kesalahan saat menghapus user',
                        buttonsStyling: false,
                        customClass: {
                            popup: 'animated-popup',
                            confirmButton: 'animated-button',
                            icon: 'swal2-icon-custom'
                        }
                    });
                });
        }

        // Custom Validation for Add User Form
        document.addEventListener('DOMContentLoaded', function() {
            const addUserForm = document.getElementById('addUserForm');
            if (addUserForm) {
                addUserForm.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Reset errors
                    this.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));
                    this.querySelectorAll('.form-error').forEach(el => el.textContent = '');

                    // Validation Helper
                    const setError = (id, message) => {
                        const input = document.getElementById(id);
                        if(input) {
                            input.classList.add('error');
                            const errorSpan = document.getElementById(id + '_error');
                            if(errorSpan) {
                                errorSpan.textContent = message;
                                errorSpan.style.display = 'block'; // Ensure it's shown
                            }
                        }
                        isValid = false;
                    };

                    // Validate First Name
                    const firstName = document.getElementById('add_first_name');
                    if (!firstName.value.trim()) setError('add_first_name', 'Nama Depan wajib diisi');

                    // Validate Last Name
                    const lastName = document.getElementById('add_last_name');
                    if (!lastName.value.trim()) setError('add_last_name', 'Nama Belakang wajib diisi');

                    // Validate Email
                    const email = document.getElementById('add_email');
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!email.value.trim()) {
                        setError('add_email', 'Email wajib diisi');
                    } else if (!emailRegex.test(email.value)) {
                        setError('add_email', 'Format email tidak valid (harus menggunakan @gmail.com atau email perusahaan)');
                    }

                    // Validate Password
                    const password = document.getElementById('add_password');
                    if (!password.value) setError('add_password', 'Password wajib diisi');

                    // Validate Confirm Password
                    const confirmPassword = document.getElementById('add_password_confirmation');
                    if (!confirmPassword.value) {
                         setError('add_password_confirmation', 'Konfirmasi Password wajib diisi');
                    } else if (password.value !== confirmPassword.value) {
                         setError('add_password_confirmation', 'Password tidak cocok');
                    }

                    if (!isValid) {
                        e.preventDefault();
                    }
                });
            }
        });
        // Custom Validation for Edit User Form
        document.addEventListener('DOMContentLoaded', function() {
            const editUserForm = document.getElementById('editUserForm');
            if (editUserForm) {
                editUserForm.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Reset errors
                    this.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));
                    this.querySelectorAll('.form-error').forEach(el => el.textContent = '');

                    // Validation Helper
                    const setError = (id, message) => {
                        const input = document.getElementById(id);
                        if(input) {
                            input.classList.add('error');
                            const errorSpan = document.getElementById(id + '_error');
                            if(errorSpan) {
                                errorSpan.textContent = message;
                                errorSpan.style.display = 'block';
                            }
                        }
                        isValid = false;
                    };

                    // Validate First Name
                    const firstName = document.getElementById('edit_first_name');
                    if (firstName && !firstName.value.trim()) setError('edit_first_name', 'Nama Depan wajib diisi');

                    // Validate Last Name
                    const lastName = document.getElementById('edit_last_name');
                    if (lastName && !lastName.value.trim()) setError('edit_last_name', 'Nama Belakang wajib diisi');

                    // Validate Email
                    const email = document.getElementById('edit_email');
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (email) {
                        if (!email.value.trim()) {
                            setError('edit_email', 'Email wajib diisi');
                        } else if (!emailRegex.test(email.value)) {
                            setError('edit_email', 'Format email tidak valid (harus menggunakan @gmail.com atau email perusahaan)');
                        }
                    }

                    // Validate Password (Optional)
                    const password = document.getElementById('edit_password');
                    const confirmPassword = document.getElementById('edit_password_confirmation');

                    if (password && password.value) {
                        if (confirmPassword && !confirmPassword.value) {
                             setError('edit_password_confirmation', 'Konfirmasi Password wajib diisi jika mengubah password');
                        } else if (confirmPassword && password.value !== confirmPassword.value) {
                             setError('edit_password_confirmation', 'Password tidak cocok');
                        }
                    }

                    if (!isValid) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
