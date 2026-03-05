@extends('layouts.app')

@section('title', 'Vendor Management - AutoTax')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/vendor_list/index.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/vendor_list/statistics-table.css') }}?v={{ time() }}">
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

        /* Base sticky class — sets background & position */
        .sticky-col {
            position: sticky;
            background: #ffffff;
            z-index: 2;
        }

        /* Hover: update background for all sticky cells in hovered row */
        .data-table tbody tr:hover .sticky-col {
            background: #f9fafb;
        }

        /* ---- Checkbox column: left=0, width=52px ---- */
        .col-checkbox {
            position: sticky;
            left: 0;
            width: 52px;
            min-width: 52px;
            background: #ffffff;
        }

        .data-table .col-checkbox {
            padding: 2rem 0.875rem 2rem 1.5rem;
            text-align: center;
        }

        .data-table thead .col-checkbox {
            left: 0;
            z-index: 22;
            background: #fafbfc;
            padding: 1rem;
        }

        .data-table tbody .col-checkbox {
            left: 0;
            z-index: 13;
            background: #ffffff;
            vertical-align: middle;
        }

        .data-table tbody tr:hover .col-checkbox {
            background: #f9fafb;
        }

        /* ---- Vendor Key column: left=52px, width=150px ---- */
        .col-vendor-key {
            position: sticky;
            left: 52px;
            width: 150px;
            min-width: 150px;
            background: #ffffff;
        }

        .data-table thead .col-vendor-key {
            left: 52px;
            z-index: 21;
            background: #fafbfc;
        }

        .data-table tbody .col-vendor-key {
            left: 52px;
            z-index: 12;
            background: #ffffff;
        }

        .data-table tbody tr:hover .col-vendor-key {
            background: #f9fafb;
        }

        /* ---- Status column: left=202px (52+150), width=100px ---- */
        .col-vendor-status {
            position: sticky;
            left: 252px;
            width: 100px;
            min-width: 100px;
            background: #ffffff;
        }

        .data-table thead .col-vendor-status {
            left: 252px;
            z-index: 20;
            background: #fafbfc;
        }

        .data-table tbody .col-vendor-status {
            left: 252px;
            z-index: 11;
            background: #ffffff;
            padding: 0.875rem 0.25rem;
            text-align: center;
        }

        .data-table tbody tr:hover .col-vendor-status {
            background: #f9fafb;
        }

        /* Shadow divider after last sticky column */
        .col-vendor-status::after {
            content: '';
            position: absolute;
            top: 0;
            right: -8px;
            bottom: 0;
            width: 8px;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.05), transparent);
            pointer-events: none;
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
            white-space: nowrap !important;
            overflow: visible !important;
            text-overflow: unset !important;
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

        /* Cell Styles */
        .cell-vendor-key {
            font-weight: 600;
            color: #1f2937;
            display: block;
            text-align: center;
        }

        .cell-vendor-name {
            font-weight: 500;
            color: #374151;
            display: block;
            text-align: left;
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

        .status-pill.status-active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pill.status-inactive {
            background: #fee2e2;
            color: #991b1b;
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

        .approval-btn.btn-activate {
            background: #ecfdf5;
            border-color: #6ee7b7;
            color: #059669;
        }

        .approval-btn.btn-activate:hover {
            background: #d1fae5;
        }

        .approval-btn.btn-deactivate {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        .approval-btn.btn-deactivate:hover {
            background: #fee2e2;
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

        /* Action Buttons in Table */
        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
        }

        .btn-icon-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            border-radius: 6px;
            cursor: pointer;
            color: #6b7280;
            transition: all 0.15s ease;
        }

        .btn-icon-action:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-icon-action svg {
            width: 16px;
            height: 16px;
        }

        .btn-icon-action.btn-delete:hover {
            background: #fef2f2;
            color: #dc2626;
        }

        .btn-icon-action.btn-edit:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        /* Error Alert */
        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #991b1b;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .error-alert svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            color: #dc2626;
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

        /* SweetAlert2 Loading Animation */
        .custom-loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem 0;
        }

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

        .swal2-icon-custom {
            border: none !important;
        }

        .swal2-icon-custom .swal2-icon {
            border: none !important;
            margin: 0 !important;
        }

        /* ======== VENDOR MODAL (Native HTML) ======== */
        .vm-overlay {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            box-sizing: border-box;
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility 0s .25s;
        }

        .vm-overlay.active {
            opacity: 1;
            visibility: visible;
            transition: opacity .25s ease, visibility 0s 0s;
        }

        .vm-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            z-index: 10001;
        }

        .vm-dialog {
            position: relative;
            z-index: 10002;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 780px;
            max-width: 95vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.95) translateY(10px);
            transition: transform .25s cubic-bezier(.4, 0, .2, 1);
        }

        .vm-overlay.active .vm-dialog {
            transform: scale(1) translateY(0);
        }

        /* Header */
        .vm-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .vm-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .vm-close {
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
            transition: all .2s ease;
        }

        .vm-close:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .vm-close svg {
            width: 20px;
            height: 20px;
        }

        /* Body */
        .vm-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1 1 auto;
            min-height: 0;
        }

        .vm-body::-webkit-scrollbar {
            width: 5px;
        }

        .vm-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .vm-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .vm-body::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Footer */
        .vm-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            flex-shrink: 0;
        }

        /* Form */
        .vm-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .vm-form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .vm-group {
            margin-bottom: 1rem;
        }

        .vm-group:last-child {
            margin-bottom: 0;
        }

        .vm-form-row .vm-group,
        .vm-form-row-3 .vm-group {
            margin-bottom: 0;
        }

        .vm-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.375rem;
        }

        .vm-required {
            color: #ef4444;
            margin-left: 2px;
        }

        .vm-input,
        .vm-textarea,
        .vm-select {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.9375rem;
            color: #1f2937;
            background: #ffffff;
            transition: all .2s ease;
            outline: none;
            box-sizing: border-box;
            font-family: inherit;
        }

        .vm-input:hover,
        .vm-textarea:hover,
        .vm-select:hover {
            border-color: #d1d5db;
        }

        .vm-input:focus,
        .vm-textarea:focus,
        .vm-select:focus {
            border-color: #002276;
            box-shadow: 0 0 0 3px rgba(0, 34, 118, 0.08);
        }

        .vm-input::placeholder,
        .vm-textarea::placeholder {
            color: #9ca3af;
        }

        .vm-textarea {
            resize: vertical;
            min-height: 70px;
        }

        .vm-select {
            cursor: pointer;
            appearance: auto;
        }

        .vm-readonly {
            background: #f9fafb !important;
            color: #6b7280 !important;
            cursor: not-allowed !important;
            border-style: dashed !important;
        }

        .vm-readonly:focus {
            box-shadow: none !important;
            border-color: #e5e7eb !important;
        }

        .vm-error {
            display: block;
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 0.25rem;
        }

        .vm-error:empty {
            display: none;
        }

        /* Buttons */
        .vm-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 42px;
            padding: 0 1.25rem;
            border-radius: 8px;
            font-size: 0.9375rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s ease;
            border: none;
            min-width: 110px;
        }

        .vm-btn svg {
            width: 16px;
            height: 16px;
        }

        .vm-btn-primary {
            background: linear-gradient(135deg, #002276 0%, #002070 100%);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 34, 118, 0.25);
        }

        .vm-btn-primary:hover {
            box-shadow: 0 4px 12px rgba(0, 34, 118, 0.35);
            transform: translateY(-1px);
        }

        .vm-btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1.5px solid #d1d5db;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .vm-btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Divider */
        .vm-divider {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin: 1.25rem 0;
            font-size: 0.75rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .vm-divider::before,
        .vm-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        @media (max-width: 640px) {
            .vm-dialog {
                width: 100%;
                max-width: 100%;
                max-height: 100vh;
                border-radius: 0;
            }

            .vm-form-row,
            .vm-form-row-3 {
                grid-template-columns: 1fr;
            }

            .vm-body {
                padding: 1rem;
            }

            .vm-footer {
                padding: 0.875rem 1rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        {{-- Error Alert --}}
        @if ($error)
            <div class="error-alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ $error }}</span>
            </div>
        @endif

        <div class="page-header">
            <div class="header-tab">
                <h1 class="page-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Vendor Management
                </h1>
            </div>
            <button type="button" id="btnAddVendor" class="btn-header-action" style="font-weight: 700;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="stroke-width: 3;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Vendor</span>
            </button>
        </div>

        <!-- Data Table -->
        <div class="data-table-container">
            <!-- Tab Navigation -->
            <div class="table-tabs">
                <button type="button" class="table-tab active" data-filter="all">
                    All Vendors <span class="tab-count">({{ count($vendors) }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="active">
                    Active <span class="tab-count">({{ $activeCount }})</span>
                </button>
                <button type="button" class="table-tab" data-filter="inactive">
                    Inactive <span class="tab-count">({{ $inactiveCount }})</span>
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

            @if (count($vendors) > 0)
                <!-- Table with sticky columns -->
                <div class="table-scroll-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <!-- Fixed columns (left) - Checkbox/No, Vendor Key, Vendor Name -->
                                <th class="sticky-col col-checkbox">
                                    <input type="checkbox" id="selectAll" class="custom-checkbox">
                                </th>
                                <th class="sticky-col col-vendor-key">Vendor Key</th>
                                <th class="sticky-col col-vendor-status">Status</th>

                                <!-- Scrollable columns -->
                                <th class="scrollable-col">Vendor Name</th>
                                <th class="scrollable-col">NPWP</th>
                                <th class="scrollable-col">Alamat</th>
                                <th class="scrollable-col">TKU</th>
                                <th class="scrollable-col">Email</th>
                                <th class="scrollable-col">Kode Negara</th>
                                <th class="scrollable-col">Ubah Status</th>
                                <th class="scrollable-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vendors as $index => $vendor)
                                @php
                                    $raw = $vendor['is_active'] ?? false;
                                    $isActive =
                                        $raw === true ||
                                        $raw === 1 ||
                                        strtolower(trim((string) $raw)) === 'true' ||
                                        (string) $raw === '1' ||
                                        strtolower(trim((string) $raw)) === 'active';
                                    $statusClass = $isActive ? 'active' : 'inactive';
                                    $statusLabel = $isActive ? 'ACTIVE' : 'INACTIVE';
                                @endphp
                                <tr data-status="{{ $statusClass }}">
                                    <!-- Fixed columns (left) - Checkbox/No, Vendor Key, Status -->
                                    <td class="sticky-col col-checkbox">
                                        <div class="checkbox-cell">
                                            <input type="checkbox" class="vendor-checkbox custom-checkbox"
                                                value="{{ $vendor['vendor_key'] ?? '' }}">
                                            <span class="row-number">{{ $index + 1 }}</span>
                                        </div>
                                    </td>
                                    <td class="sticky-col col-vendor-key">
                                        <span class="cell-vendor-key">{{ $vendor['vendor_key'] ?? '-' }}</span>
                                    </td>
                                    <td class="sticky-col col-vendor-status">
                                        <span class="status-pill status-{{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>

                                    <!-- Scrollable columns -->
                                    <td class="scrollable-col">{{ $vendor['vendor_name'] ?? '-' }}</td>
                                    <td class="scrollable-col">{{ $vendor['npwp'] ?? '-' }}</td>
                                    <td class="scrollable-col col-nama">{{ $vendor['alamat'] ?? '-' }}</td>
                                    <td class="scrollable-col">{{ $vendor['tku'] ?? '-' }}</td>
                                    <td class="scrollable-col">{{ $vendor['email'] ?? '-' }}</td>
                                    <td class="scrollable-col">{{ $vendor['kd_negara'] ?? '-' }}</td>
                                    <td class="scrollable-col">
                                        <div class="approval-actions">
                                            @if ($isActive)
                                                <button type="button"
                                                    class="approval-btn btn-deactivate btn-change-status"
                                                    data-vendor='@json($vendor)'
                                                    data-new-status="false">DEACTIVATE</button>
                                            @else
                                                <button type="button" class="approval-btn btn-activate btn-change-status"
                                                    data-vendor='@json($vendor)'
                                                    data-new-status="true">ACTIVATE</button>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="action-buttons">
                                            {{-- Edit --}}
                                            <button type="button" class="btn-icon-action btn-edit"
                                                data-vendor='@json($vendor)' title="Edit">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            {{-- Delete --}}
                                            <button type="button" class="btn-icon-action btn-delete"
                                                data-vendor-name="{{ $vendor['vendor_name'] ?? '' }}" title="Hapus">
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

                <!-- Table Footer -->
                <div class="table-footer">
                    <div class="table-footer-left" style="display: flex; align-items: center; gap: 1rem;">
                        <!-- Selection Counter -->
                        <div class="selection-counter" id="selectionCounter">
                            <span id="selectionCount">0</span> vendor selected
                        </div>

                        <div class="per-page-control">
                            <label for="perPageSelect">Data per halaman:</label>
                            <div class="per-page-dropdown" id="perPageDropdown">
                                <button type="button" class="per-page-trigger" id="perPageSelect"
                                    aria-haspopup="listbox" aria-expanded="false">
                                    <span class="per-page-current" data-current>5</span>
                                    <svg class="per-page-caret" width="12" height="12" viewBox="0 0 12 12"
                                        aria-hidden="true">
                                        <path fill="#9ca3af" d="M6 8L2 4h8z" />
                                    </svg>
                                </button>
                                <ul class="per-page-menu" role="listbox" tabindex="-1">
                                    <li role="option" data-value="5" class="per-page-option selected">5</li>
                                    <li role="option" data-value="10" class="per-page-option">10</li>
                                    <li role="option" data-value="20" class="per-page-option">20</li>
                                    <li role="option" data-value="50" class="per-page-option">50</li>
                                    <li role="option" data-value="100" class="per-page-option">100</li>
                                    <li role="option" data-value="500" class="per-page-option">500</li>
                                    <li role="option" data-value="all" class="per-page-option">All Data</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="table-footer-divider"></div>

                    <div class="table-footer-right" style="display: flex; align-items: center; gap: 1.5rem;">
                        <div class="showing-info">
                            <span class="showing-text" id="showingInfo">{{ count($vendors) }} vendor</span>
                        </div>

                        <div class="custom-pagination" id="paginationControls">
                            <button class="page-nav" id="btnPrevPage" disabled aria-label="Previous">
                                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button class="page-nav" id="btnNextPage" aria-label="Next">
                                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        {{-- Excel Link --}}
                        <a href="https://docs.google.com/spreadsheets/d/1IwfM1Gy2tOgLT5ZZbRd9sL8jXsXgAdyI0wiwgVeosDk/edit?usp=sharing"
                            target="_blank" rel="noopener noreferrer" class="excel-link-btn">
                            <div class="excel-link-icon">
                                <i class="fa-solid fa-file-excel fa-flip-horizontal" style="color: rgb(29, 111, 66); font-size: 22px;"></i>
                            </div>
                            <div class="excel-link-text">
                                <span class="excel-link-title">Data Vendor</span>
                                <span class="excel-link-desc">Tambahkan Vendor Manual Melalui Excel</span>
                            </div>
                        </a>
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
                            d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline stroke-width="2" points="9 22 9 12 15 12 15 22" />
                    </svg>
                    <h3 class="empty-state-title">Tidak ada vendor</h3>
                    <p class="empty-state-description">Mulai dengan menambahkan vendor pertama Anda</p>
                    <button type="button" id="btnAddVendorEmpty" class="btn btn-primary">
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Vendor</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- ===== ADD VENDOR MODAL ===== --}}
    <div id="addVendorModal" class="vm-overlay">
        <div class="vm-backdrop" onclick="closeVendorModal('add')"></div>
        <div class="vm-dialog">
            <div class="vm-header">
                <h2 class="vm-title">Tambah Vendor Baru</h2>
                <button type="button" class="vm-close" onclick="closeVendorModal('add')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="vm-body">
                <form id="addVendorForm" novalidate>
                    <div class="vm-group">
                        <label class="vm-label">Nama Vendor <span class="vm-required">*</span></label>
                        <input type="text" id="add_vendor_name" class="vm-input" placeholder="Masukkan nama vendor"
                            required>
                        <small class="vm-error" id="add_vendor_name_error"></small>
                    </div>
                    <div class="vm-form-row">
                        <div class="vm-group">
                            <label class="vm-label">NPWP</label>
                            <input type="text" id="add_npwp" class="vm-input" placeholder="Masukkan NPWP">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Email</label>
                            <input type="email" id="add_email" class="vm-input" placeholder="vendor@email.com">
                        </div>
                    </div>
                    <div class="vm-group">
                        <label class="vm-label">Alamat</label>
                        <textarea id="add_alamat" class="vm-textarea" rows="2" placeholder="Masukkan alamat vendor"></textarea>
                    </div>
                    <div class="vm-divider">Detail Tambahan</div>
                    <div class="vm-form-row-3">
                        <div class="vm-group">
                            <label class="vm-label">TKU</label>
                            <input type="text" id="add_tku" class="vm-input" placeholder="Masukkan TKU">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Kode Negara</label>
                            <input type="text" id="add_kd_negara" class="vm-input" placeholder="IDN" value="IDN">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Status</label>
                            <select id="add_is_active" class="vm-select">
                                <option value="true" selected>Active</option>
                                <option value="false">Inactive</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="vm-footer">
                <button type="button" class="vm-btn vm-btn-secondary" onclick="closeVendorModal('add')">Batal</button>
                <button type="button" class="vm-btn vm-btn-primary" id="btnSubmitAddVendor">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Vendor
                </button>
            </div>
        </div>
    </div>

    {{-- ===== EDIT VENDOR MODAL ===== --}}
    <div id="editVendorModal" class="vm-overlay">
        <div class="vm-backdrop" onclick="closeVendorModal('edit')"></div>
        <div class="vm-dialog">
            <div class="vm-header">
                <h2 class="vm-title">Edit Vendor</h2>
                <button type="button" class="vm-close" onclick="closeVendorModal('edit')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="vm-body">
                <form id="editVendorForm" novalidate>
                    <div class="vm-group">
                        <label class="vm-label">Nama Vendor <span class="vm-required">*</span></label>
                        <input type="text" id="edit_vendor_name" class="vm-input vm-readonly" readonly>
                        <small class="vm-error" id="edit_vendor_name_error"></small>
                    </div>
                    <div class="vm-form-row">
                        <div class="vm-group">
                            <label class="vm-label">NPWP</label>
                            <input type="text" id="edit_npwp" class="vm-input" placeholder="Masukkan NPWP">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Email</label>
                            <input type="email" id="edit_email" class="vm-input" placeholder="vendor@email.com">
                        </div>
                    </div>
                    <div class="vm-group">
                        <label class="vm-label">Alamat</label>
                        <textarea id="edit_alamat" class="vm-textarea" rows="2" placeholder="Masukkan alamat vendor"></textarea>
                    </div>
                    <div class="vm-divider">Detail Tambahan</div>
                    <div class="vm-form-row-3">
                        <div class="vm-group">
                            <label class="vm-label">TKU</label>
                            <input type="text" id="edit_tku" class="vm-input" placeholder="Masukkan TKU">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Kode Negara</label>
                            <input type="text" id="edit_kd_negara" class="vm-input" placeholder="IDN">
                        </div>
                        <div class="vm-group">
                            <label class="vm-label">Status</label>
                            <select id="edit_is_active" class="vm-select">
                                <option value="true">Active</option>
                                <option value="false">Inactive</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="vm-footer">
                <button type="button" class="vm-btn vm-btn-secondary" onclick="closeVendorModal('edit')">Batal</button>
                <button type="button" class="vm-btn vm-btn-primary" id="btnSubmitEditVendor">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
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

        /* Excel Link Button */
        .excel-link-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            background: #f0fdf4;
            border: 1.5px solid #bbf7d0;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .excel-link-btn:hover {
            background: #dcfce7;
            border-color: #86efac;
            box-shadow: 0 4px 12px rgba(29, 111, 66, 0.15);
            transform: translateY(-1px);
        }

        .excel-link-icon {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .excel-link-text {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .excel-link-title {
            font-size: 13px;
            font-weight: 600;
            color: #1D6F42;
            line-height: 1.2;
        }

        .excel-link-desc {
            font-size: 11px;
            font-weight: 400;
            color: #6b7280;
            line-height: 1.3;
            white-space: nowrap;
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

        /* Custom Per-Page Dropdown */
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
        .custom-pagination {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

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

        .page-nav:hover:not(:disabled) {
            background: linear-gradient(135deg, #002276 0%, #001f66 100%);
            color: #ffffff;
            border-color: #002070;
            box-shadow: 0 8px 16px rgba(0, 32, 112, 0.2), 0 4px 8px rgba(0, 32, 112, 0.15);
            transform: translateY(-2px);
        }

        .page-nav:hover:not(:disabled)::before {
            opacity: 1;
        }

        .page-nav:active:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 32, 112, 0.15), 0 2px 4px rgba(0, 32, 112, 0.1);
        }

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

        .page-nav:hover:not(:disabled) .nav-icon {
            transform: scale(1.1);
        }

        /* Responsive Pagination */
        @media (max-width: 1024px) {
            .table-footer {
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .table-footer {
                padding: 15px;
                gap: 15px;
            }

            .per-page-control,
            .showing-info {
                font-size: 13px;
            }

            .page-nav {
                width: 36px;
                height: 36px;
            }

            .nav-icon {
                width: 16px;
                height: 16px;
            }
        }

        @media (max-width: 480px) {
            .table-footer {
                padding: 12px;
            }

            .per-page-control label,
            .showing-text {
                font-size: 12px;
            }

            .per-page-select {
                padding: 6px 10px;
                font-size: 12px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/vendor_list/vendor.js') }}?v={{ time() }}"></script>
    <script>
        // ========================================
        // CLIENT-SIDE PAGINATION ENGINE
        // ========================================
        (function() {
            const allRows = Array.from(document.querySelectorAll('.data-table tbody tr'));
            const showingInfo = document.getElementById('showingInfo');
            const btnPrev = document.getElementById('btnPrevPage');
            const btnNext = document.getElementById('btnNextPage');
            const paginationControls = document.getElementById('paginationControls');

            let currentPage = 1;
            let perPage = 5;
            let currentFilter = 'all';
            let searchQuery = '';

            // Get rows that match current tab filter + search
            function getFilteredRows() {
                return allRows.filter(row => {
                    const status = row.dataset.status;
                    const matchesFilter = (currentFilter === 'all') || (status === currentFilter);
                    const matchesSearch = (searchQuery === '') || row.textContent.toLowerCase().includes(
                        searchQuery);
                    return matchesFilter && matchesSearch;
                });
            }

            // Main pagination render
            function renderPage() {
                const filtered = getFilteredRows();
                const totalFiltered = filtered.length;
                const totalPages = (perPage === 'all') ? 1 : Math.max(1, Math.ceil(totalFiltered / perPage));

                // Clamp current page
                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                const startIdx = (perPage === 'all') ? 0 : (currentPage - 1) * perPage;
                const endIdx = (perPage === 'all') ? totalFiltered : Math.min(startIdx + perPage, totalFiltered);

                // Hide all rows first
                allRows.forEach(row => row.style.display = 'none');

                // Show only current page rows from filtered set
                filtered.forEach((row, idx) => {
                    if (idx >= startIdx && idx < endIdx) {
                        row.style.display = '';
                    }
                });

                // Renumber visible rows
                let visibleNum = 0;
                filtered.forEach((row, idx) => {
                    if (idx >= startIdx && idx < endIdx) {
                        visibleNum++;
                        const numCell = row.querySelector('.row-number');
                        if (numCell) numCell.textContent = (startIdx + visibleNum).toString();
                    }
                });

                // Update showing info
                if (showingInfo) {
                    if (totalFiltered === 0) {
                        showingInfo.textContent = '0 vendor';
                    } else if (perPage === 'all') {
                        showingInfo.textContent = totalFiltered + ' vendor';
                    } else {
                        showingInfo.textContent = (startIdx + 1) + ' - ' + endIdx + ' dari ' + totalFiltered;
                    }
                }

                // Update prev/next buttons
                if (btnPrev) btnPrev.disabled = (currentPage <= 1 || perPage === 'all');
                if (btnNext) btnNext.disabled = (currentPage >= totalPages || perPage === 'all');

                // Show/hide pagination controls if only 1 page
                if (paginationControls) {
                    paginationControls.style.display = (totalPages <= 1) ? 'none' : 'flex';
                }
            }

            // Prev/Next button handlers
            if (btnPrev) {
                btnPrev.addEventListener('click', function() {
                    if (currentPage > 1) {
                        currentPage--;
                        renderPage();
                        updateSelectAllState();
                    }
                });
            }
            if (btnNext) {
                btnNext.addEventListener('click', function() {
                    const filtered = getFilteredRows();
                    const totalPages = (perPage === 'all') ? 1 : Math.max(1, Math.ceil(filtered.length /
                        perPage));
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderPage();
                        updateSelectAllState();
                    }
                });
            }

            // ========================================
            // TAB FILTER HANDLER (integrated with pagination)
            // ========================================
            const tabs = document.querySelectorAll('.table-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    currentFilter = this.dataset.filter;
                    currentPage = 1; // Reset to first page
                    renderPage();
                    setTimeout(() => {
                        updateSelectionCounter();
                        updateSelectAllState();
                    }, 10);
                });
            });

            // ========================================
            // TABLE SEARCH HANDLER (integrated with pagination)
            // ========================================
            const searchInput = document.querySelector('.table-search-input');
            if (searchInput) {
                let searchTimeout;
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        searchQuery = this.value.toLowerCase().trim();
                        currentPage = 1; // Reset to first page
                        renderPage();
                        setTimeout(() => {
                            updateSelectionCounter();
                            updateSelectAllState();
                        }, 10);
                    }, 300);
                });
            }

            // ========================================
            // PER-PAGE DROPDOWN HANDLER
            // ========================================
            (function() {
                const dropdown = document.getElementById('perPageDropdown');
                if (!dropdown) return;

                const trigger = dropdown.querySelector('.per-page-trigger');
                const current = dropdown.querySelector('[data-current]');
                const menu = dropdown.querySelector('.per-page-menu');
                const options = dropdown.querySelectorAll('.per-page-option');

                if (!trigger || !menu) return;

                const menuOriginalParent = menu.parentNode;

                function positionMenu() {
                    const rect = trigger.getBoundingClientRect();
                    const menuHeight = 350;
                    const top = rect.top - menuHeight - 8;
                    const left = rect.left;
                    const width = rect.width;

                    menu.style.left = left + 'px';
                    menu.style.top = Math.max(10, top) + 'px';
                    menu.style.width = width + 'px';
                }

                function open() {
                    menu.style.position = 'fixed';
                    document.body.appendChild(menu);
                    positionMenu();
                    menu.style.opacity = '1';
                    menu.style.visibility = 'visible';
                    menu.style.pointerEvents = 'auto';
                    dropdown.classList.add('open');
                    trigger.setAttribute('aria-expanded', 'true');
                    document.body.style.overflow = 'hidden';
                }

                function close() {
                    dropdown.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                    menu.style.opacity = '';
                    menu.style.visibility = '';
                    menu.style.pointerEvents = '';
                    menuOriginalParent.appendChild(menu);
                    document.body.style.overflow = '';
                }

                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (dropdown.classList.contains('open')) {
                        close();
                    } else {
                        open();
                    }
                });

                options.forEach(opt => {
                    opt.addEventListener('click', (e) => {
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

                        // Update per-page and re-render
                        perPage = (value === 'all') ? 'all' : parseInt(value);
                        currentPage = 1;
                        close();
                        renderPage();
                        setTimeout(() => {
                            updateSelectionCounter();
                            updateSelectAllState();
                        }, 10);
                    });
                });

                document.addEventListener('click', (e) => {
                    if (!dropdown.contains(e.target) && !menu.contains(e.target)) close();
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && dropdown.classList.contains('open')) close();
                });

                let resizeTimeout;
                window.addEventListener('resize', () => {
                    if (dropdown.classList.contains('open')) {
                        clearTimeout(resizeTimeout);
                        resizeTimeout = setTimeout(() => positionMenu(), 100);
                    }
                });

                let scrollTimeout;
                window.addEventListener('scroll', () => {
                    if (dropdown.classList.contains('open')) {
                        clearTimeout(scrollTimeout);
                        scrollTimeout = setTimeout(() => positionMenu(), 10);
                    }
                }, true);
            })();

            // ========================================
            // REFRESH BUTTON HANDLER
            // ========================================
            (function() {
                const refreshBtn = document.querySelector('.refresh-btn');
                if (refreshBtn) {
                    refreshBtn.addEventListener('click', function() {
                        this.classList.add('spinning');
                        window.location.reload();
                    });
                }
            })();

            // ========================================
            // SELECT ALL CHECKBOX (integrated with pagination)
            // ========================================
            const selectAllCheckbox = document.querySelector('.data-table thead .custom-checkbox');
            const rowCheckboxes = document.querySelectorAll('.data-table tbody .vendor-checkbox');
            const selectionCounter = document.getElementById('selectionCounter');
            const selectionCount = document.getElementById('selectionCount');

            function getVisibleRowCheckboxes() {
                return Array.from(document.querySelectorAll('.data-table tbody .vendor-checkbox')).filter(cb => {
                    const row = cb.closest('tr');
                    return row && row.style.display !== 'none';
                });
            }

            function updateSelectionCounter() {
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

            rowCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateSelectionCounter();
                    updateSelectAllState();
                });
            });

            updateSelectAllState();

            // ========================================
            // EMPTY STATE ADD BUTTON
            // ========================================
            (function() {
                const btnEmpty = document.getElementById('btnAddVendorEmpty');
                if (btnEmpty) {
                    btnEmpty.addEventListener('click', function() {
                        const btnAdd = document.getElementById('btnAddVendor');
                        if (btnAdd) btnAdd.click();
                        else if (typeof openAddVendorModal === 'function') openAddVendorModal();
                    });
                }
            })();

            // Initial render
            renderPage();
        })();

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
    </script>
@endpush
