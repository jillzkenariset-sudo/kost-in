<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - KostiN Management</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Chart.js for smooth curved interactive charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --admin-sidebar-w: 235px;
            --admin-bg-body: #f8fafc;
            --admin-primary: #2563eb;
            --admin-primary-light: #eff6ff;
            --admin-border: #eef2f6;
            --admin-text-main: #0f172a;
            --admin-text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--admin-bg-body);
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--admin-text-main);
            -webkit-font-smoothing: antialiased;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Navigation - Sleek & Compact (No Icons, No Scroll) */
        .admin-sidebar {
            width: var(--admin-sidebar-w);
            background: #ffffff;
            color: var(--admin-text-main);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            border-right: 1px solid var(--admin-border);
            box-shadow: 2px 0 12px rgba(15, 23, 42, 0.02);
            transition: transform 0.3s ease;
            overflow: hidden;
        }

        .admin-sidebar-brand {
            padding: 18px 20px 14px;
            display: flex;
            align-items: center;
            text-decoration: none;
            border-bottom: 1px solid var(--admin-border);
        }

        .admin-brand-text {
            display: flex;
            flex-direction: column;
        }

        .admin-brand-title {
            font-size: 24px;
            font-weight: 900;
            color: #2563eb;
            letter-spacing: -0.04em;
            line-height: 1.05;
            transition: color 0.2s ease;
        }

        .admin-brand-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.3px;
            margin-top: 3px;
        }

        .admin-sidebar-brand:hover .admin-brand-title {
            color: #1d4ed8;
        }

        .admin-sidebar-nav {
            flex: 1;
            padding: 8px 10px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: hidden;
        }

        .nav-section-label {
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            font-weight: 800;
            padding: 10px 12px 4px;
        }

        .admin-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7.5px 12px;
            color: var(--admin-text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .admin-nav-item:hover {
            color: var(--admin-primary);
            background: var(--admin-primary-light);
        }

        .admin-nav-item.active {
            color: var(--admin-primary);
            background: var(--admin-primary-light);
            font-weight: 700;
        }

        .nav-pill-count {
            background: var(--admin-primary);
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 9999px;
            line-height: 1.3;
        }

        /* Main Content Area */
        .admin-main {
            margin-left: var(--admin-sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Topbar Header */
        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--admin-border);
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 90;
            height: 64px;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Sidebar Toggle is HIDDEN on Desktop */
        .btn-sidebar-toggle {
            display: none;
            background: none;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            color: var(--admin-text-main);
            font-size: 16px;
        }

        .topbar-breadcrumb {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .topbar-breadcrumb span.current {
            color: var(--admin-text-main);
            font-weight: 700;
        }

        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .btn-notif-bell {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-notif-bell:hover {
            background: var(--admin-primary-light);
            color: var(--admin-primary);
        }

        .notif-badge-pill {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 17px;
            height: 17px;
            background: #ef4444;
            color: #ffffff;
            border-radius: 50%;
            border: 2px solid #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-profile-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: inherit;
        }

        .admin-avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);
            flex-shrink: 0;
        }

        .admin-info-text {
            display: flex;
            flex-direction: column;
        }
        .admin-name-title {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .admin-role-sub {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
        }

        .admin-content {
            padding: 24px 32px 40px;
            flex: 1;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .admin-footer-bar {
            padding: 14px 32px;
            border-top: 1px solid var(--admin-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            color: #94a3b8;
            background: #ffffff;
        }

        /* Mobile / Android Responsive Styles */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(2px);
            z-index: 95;
            transition: opacity 0.2s ease;
        }

        @media (max-width: 900px) {
            .admin-sidebar {
                transform: translateX(-100%);
                z-index: 100;
                box-shadow: 4px 0 24px rgba(15, 23, 42, 0.15);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-sidebar.open ~ .sidebar-backdrop {
                display: block;
            }
            .admin-main {
                margin-left: 0;
                width: 100%;
                overflow-x: hidden;
            }
            .btn-sidebar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .admin-content {
                padding: 16px 14px 30px;
            }
            .admin-topbar {
                padding: 10px 14px;
                height: 60px;
            }
            .admin-profile-pill .admin-info-text {
                display: none;
            }
            .topbar-breadcrumb {
                font-size: 12px;
            }
            .admin-footer-bar {
                padding: 12px 16px;
                flex-direction: column;
                gap: 4px;
                text-align: center;
            }
        }

        @media (max-width: 600px) {
            .admin-content {
                padding: 12px 10px 24px;
            }
            .stat-grid-4col,
            .kost-index-grid,
            .detail-section-card {
                padding: 16px 14px !important;
                border-radius: 16px !important;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Navigation (Clean Typography, No Icons, No Scroll, Perfectly Sized) -->
        <aside class="admin-sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
                <div class="admin-brand-text">
                    <span class="admin-brand-title">KostiN</span>
                    <span class="admin-brand-sub">Admin Panel</span>
                </div>
            </a>

            <div class="admin-sidebar-nav">
                <div>
                    <div class="nav-section-label">MENU UTAMA</div>
                    
                    <!-- 1. Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="9" x="3" y="3" rx="1"/>
                                <rect width="7" height="5" x="14" y="3" rx="1"/>
                                <rect width="7" height="9" x="14" y="12" rx="1"/>
                                <rect width="7" height="5" x="3" y="16" rx="1"/>
                            </svg>
                            <span>Dashboard</span>
                        </div>
                    </a>

                    <!-- 2. Kost -->
                    <a href="{{ route('admin.kosts.index') }}" class="admin-nav-item {{ request()->routeIs('admin.kosts.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span>Kost</span>
                        </div>
                    </a>

                    <!-- 3. Pesanan / Booking -->
                    <a href="{{ route('admin.bookings.index') }}" class="admin-nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <line x1="10" y1="9" x2="8" y2="9"/>
                            </svg>
                            <span>Pesanan / Booking</span>
                        </div>
                    </a>

                    <!-- 4. User -->
                    <a href="{{ route('admin.users.index') }}" class="admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <span>User</span>
                        </div>
                    </a>

                    <!-- 5. Pesan / Chat -->
                    @php
                        $adminUnreadChats = \App\Models\Chat::where('receiver_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('admin.chat.index') }}" class="admin-nav-item {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                            <span>Pesan / Chat</span>
                        </div>
                        @if($adminUnreadChats > 0)
                            <span class="nav-pill-count" style="background: #ef4444;">{{ $adminUnreadChats }}</span>
                        @endif
                    </a>

                    <!-- 6. Laporan -->
                    <a href="{{ route('admin.reports.index') }}" class="admin-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"/>
                                <line x1="12" y1="20" x2="12" y2="4"/>
                                <line x1="6" y1="20" x2="6" y2="14"/>
                            </svg>
                            <span>Laporan</span>
                        </div>
                    </a>

                    <!-- 7. Ulasan & Rating Kost -->
                    @php
                        $unrepliedReviewsCount = request()->routeIs('admin.reviews.*') ? 0 : \App\Models\Review::whereNull('admin_reply')->count();
                    @endphp
                    <a href="{{ route('admin.reviews.index') }}" class="admin-nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                            <span>Ulasan & Rating</span>
                        </div>
                        @if($unrepliedReviewsCount > 0)
                            <span class="nav-pill-count" style="background: #f59e0b;">{{ $unrepliedReviewsCount }}</span>
                        @endif
                    </a>

                    <div class="nav-section-label">LAINNYA</div>

                    <!-- 6. Notifikasi -->
                    <a href="{{ route('admin.notifications') }}" class="admin-nav-item {{ request()->routeIs('admin.notifications') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                            </svg>
                            <span>Notifikasi</span>
                        </div>
                        @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                            <span class="nav-pill-count">{{ $unreadNotifCount }}</span>
                        @endif
                    </a>

                    <!-- 7. Pengaturan -->
                    <a href="{{ route('admin.settings') }}" class="admin-nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <span>Pengaturan</span>
                        </div>
                    </a>

                    <!-- 8. Profil Admin -->
                    <a href="{{ route('admin.profile') }}" class="admin-nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>Profil Admin</span>
                        </div>
                    </a>
                </div>

                <!-- 9. Logout -->
                <div style="padding-top: 10px; border-top: 1px solid var(--admin-border);">
                    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="admin-nav-item" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left; color: #ef4444;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <span>Logout</span>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Backdrop Overlay for Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Topbar Header (No Toggle on Desktop) -->
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button type="button" class="btn-sidebar-toggle" id="btnToggleSidebar" title="Toggle Menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="12" y2="12"/>
                            <line x1="4" x2="20" y1="6" y2="6"/>
                            <line x1="4" x2="20" y1="18" y2="18"/>
                        </svg>
                    </button>
                    <div class="topbar-breadcrumb">
                        <span>Dashboard</span>
                        <span>›</span>
                        <span class="current">@yield('breadcrumb', 'Overview')</span>
                    </div>
                </div>

                <div class="admin-topbar-actions">
                    <!-- Notification Bell -->
                    <a href="{{ route('admin.notifications') }}" class="btn-notif-bell" title="Notifikasi Sistem">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                            <span class="notif-badge-pill">{{ $unreadNotifCount }}</span>
                        @endif
                    </a>

                    <!-- User Profile Pill -->
                    <a href="{{ route('admin.profile') }}" class="admin-profile-pill">
                        <div class="admin-avatar-circle" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            @endif
                        </div>
                        <div class="admin-info-text">
                            <span class="admin-name-title">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <span class="admin-role-sub">Super Admin</span>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Body Content -->
            <main class="admin-content">
                @if(session('success'))
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 14px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Bottom Page Footer -->
            <footer class="admin-footer-bar">
                <div>© 2025 <strong>KostiN</strong>. All rights reserved.</div>
                <div>Version 1.0.0</div>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('btnToggleSidebar');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function toggleSidebar() {
                sidebar.classList.toggle('open');
            }

            function closeSidebar() {
                sidebar.classList.remove('open');
            }

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }
            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }
        });
    </script>
</body>
</html>
