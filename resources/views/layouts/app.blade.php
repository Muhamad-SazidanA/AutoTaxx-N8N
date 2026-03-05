<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - AutoTax')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-AutoTax.png') }}">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}?v={{ time() }}">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/AutoTaxLogoOp.png') }}" alt="AutoTax Logo"
                    class="sidebar-logo sidebar-logo-full">
                <img src="{{ asset('images/AutoTaxLogoCl.png') }}" alt="AutoTax"
                    class="sidebar-logo sidebar-logo-icon">
            </div>

            <!-- Toggle Button -->
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <nav class="sidebar-nav">
            <!-- Faktur Pajak Masukan -->
            <a href="{{ route('faktur_in.index') }}"
                class="nav-item {{ request()->routeIs('faktur_in.index', 'faktur_in.upload') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="nav-text">Faktur Pajak Masukan</span>
            </a>

            <!-- Faktur Pajak Keluaran -->
            <a href="{{ route('faktur_out.index') }}"
                class="nav-item {{ request()->routeIs('faktur_out.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="nav-text">Faktur Pajak Keluaran</span>
            </a>

            @if (auth()->user()->role === 'admin')
                <div class="nav-divider"></div>

                <!-- User Management (Admin Only) -->
                <a href="{{ route('admin.users') }}"
                    class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="nav-text">User Management</span>
                </a>

                <!-- Vendor Management (Admin Only) -->
                <a href="{{ route('admin.vendors') }}"
                    class="nav-item {{ request()->routeIs('admin.vendors') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="nav-text">Vendor Management</span>
                </a>
            @endif
        </nav>

        <!-- Profile Section in Footer -->
        <div class="sidebar-footer">
            <div class="footer-menu">
                <!-- Documentation -->
                <a href="#" class="footer-item" id="docsLink">
                    <svg class="footer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="footer-text">Documentation</span>
                </a>

                <!-- Support -->
                <button class="footer-item" id="supportTrigger">
                    <svg class="footer-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="footer-text">Support requests</span>
                </button>

                <!-- Account Info -->
                <button class="profile-trigger" id="accountTrigger" type="button">
                    <div class="profile-avatar">
                        <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name">{{ auth()->user()->name }}</div>
                        <div class="profile-role">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                    <svg class="profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    <!-- Support Popover -->
    <div class="support-popover" id="supportPopover">
        <div class="popover-header">Support</div>
        <a href="#" class="popover-item">
            <svg class="popover-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <div class="popover-text">
                <span class="popover-title">Documentation</span>
                <span class="popover-subtitle">Learn how to use AutoTax</span>
            </div>
        </a>
        <a href="#" class="popover-item">
            <svg class="popover-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <div class="popover-text">
                <span class="popover-title">Talk to an expert</span>
                <span class="popover-subtitle">Get personalized help</span>
            </div>
        </a>
        <a href="#" class="popover-item">
            <svg class="popover-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <div class="popover-text">
                <span class="popover-title">Contact Support</span>
                <span class="popover-subtitle">Reach out to our team</span>
            </div>
        </a>
    </div>

    <!-- Account Popover -->
    <div class="support-popover account-popover" id="accountPopover">
        <div class="popover-profile-header">
            <div class="profile-avatar-small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="popover-text">
                <span class="popover-title">{{ auth()->user()->name }}</span>
                <span class="popover-subtitle">{{ auth()->user()->email }}</span>
            </div>
        </div>
        <div class="popover-divider"></div>
        <button class="popover-item" id="openSettingsBtn">
            <svg class="popover-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div class="popover-text">
                <span class="popover-title">Settings</span>
            </div>
        </button>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="popover-item logout-item-popover">
                <svg class="popover-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <div class="popover-text">
                    <span class="popover-title">Log out</span>
                </div>
            </button>
        </form>
    </div>

    <!-- Account Modal -->
    <div class="account-modal-overlay" id="accountModal">
        <div class="account-modal-container">
            <!-- Left Sidebar -->
            <div class="account-sidebar">
                <!-- User Info -->
                <div class="modal-sidebar-profile">
                    <div class="modal-sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="modal-sidebar-info">
                        <span class="modal-sidebar-name">{{ auth()->user()->name }}</span>
                        <span class="modal-sidebar-role">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <!-- Nav -->
                <nav class="modal-sidebar-nav">
                    <div class="account-nav-item active">
                        <svg class="account-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Account</span>
                    </div>
                    <div class="account-nav-item">
                        <svg class="account-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Preferences</span>
                    </div>
                    <div class="account-nav-item">
                        <svg class="account-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span>Notifications</span>
                    </div>
                </nav>
                <!-- Logout pinned to bottom -->
                <div class="modal-sidebar-footer">
                    <div class="account-nav-item logout-item"
                        onclick="document.getElementById('logoutForm').submit()">
                        <svg class="account-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Log out</span>
                    </div>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf
                    </form>
                </div>
            </div>

            <!-- Right Content -->
            <div class="account-content">
                <div class="account-header">
                    <h2>Account</h2>
                    <button class="close-modal" id="closeAccountModal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="account-scroll-container">
                    <!-- Profile -->
                    <div class="account-profile-header">
                        <div class="account-profile-avatar-large">
                            <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="account-profile-details">
                            <div class="account-profile-label">Preferred name</div>
                            <div class="account-profile-value">{{ auth()->user()->name }}</div>
                            <a href="#" class="account-link">Add a photo</a>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="account-section-title">Account Security</div>

                    <div class="account-security-item">
                        <div class="security-info">
                            <div class="security-label">Email</div>
                            <div class="security-value">{{ auth()->user()->email }}</div>
                        </div>
                        <button class="btn-account-action">Change email</button>
                    </div>

                    <div class="account-security-item">
                        <div class="security-info">
                            <div class="security-label">Password</div>
                            <div class="security-value">Set a password for your account</div>
                        </div>
                        <button class="btn-account-action">Change password</button>
                    </div>

                    <div class="account-security-item">
                        <div class="security-info">
                            <div class="security-label">Two-step verification</div>
                            <div class="security-value">Add another layer of security to your account</div>
                        </div>
                        <button class="btn-account-action">Add verification method</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="main-content" id="mainContent">
        @yield('content')
    </main>

    <script src="{{ asset('js/sidebar.js') }}"></script>
    @stack('scripts')
</body>

</html>
