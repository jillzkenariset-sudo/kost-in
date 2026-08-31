@extends('admin.layout')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Notifikasi')

@section('content')
<!-- Header Area -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Notifikasi
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Pusat notifikasi sistem dan aktivitas transaksi terbaru dari database
        </p>
    </div>
</div>

<!-- Category Tabs -->
<div class="notif-category-tabs">
    <a href="{{ route('admin.notifications', ['tab' => 'all']) }}" class="notif-tab {{ $currentTab === 'all' ? 'active' : '' }}">
        <span>Semua</span>
    </a>
    <a href="{{ route('admin.notifications', ['tab' => 'booking']) }}" class="notif-tab {{ $currentTab === 'booking' ? 'active' : '' }}">
        <span>Booking</span>
    </a>
    <a href="{{ route('admin.notifications', ['tab' => 'payment']) }}" class="notif-tab {{ $currentTab === 'payment' ? 'active' : '' }}">
        <span>Pembayaran</span>
    </a>
    <a href="{{ route('admin.notifications', ['tab' => 'user']) }}" class="notif-tab {{ $currentTab === 'user' ? 'active' : '' }}">
        <span>User</span>
    </a>
    <a href="{{ route('admin.notifications', ['tab' => 'system']) }}" class="notif-tab {{ $currentTab === 'system' ? 'active' : '' }}">
        <span>Sistem</span>
    </a>
</div>

<!-- List Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <span style="font-size: 13.5px; font-weight: 800; color: #0f172a;">
        Daftar Notifikasi
    </span>
</div>

<!-- Notifications List -->
<div class="notif-list-container">
    @forelse($notifications as $n)
        <a href="{{ $n['url'] ?? '#' }}" class="notif-item-card {{ !$n['read'] ? 'unread' : '' }}" style="text-decoration: none; color: inherit;">
            <div class="notif-icon-box notif-icon-{{ $n['icon_type'] ?? 'system' }}">
                @if(($n['icon_type'] ?? '') === 'booking')
                    <!-- Calendar / Booking Vector Icon -->
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                @elseif(($n['icon_type'] ?? '') === 'payment')
                    <!-- Credit Card / Payment Vector Icon -->
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                @elseif(($n['icon_type'] ?? '') === 'user')
                    <!-- User Vector Icon -->
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                @else
                    <!-- System Vector Icon -->
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                    </svg>
                @endif
            </div>

            <div class="notif-content-area">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
                    <div>
                        <h3 class="notif-item-title">{{ $n['title'] }}</h3>
                        <p class="notif-item-desc">{{ $n['desc'] }}</p>
                        @if(!empty($n['code']))
                            <span class="notif-code-pill">{{ $n['code'] }}</span>
                        @endif
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                        <span class="notif-time-text">{{ $n['time'] }}</span>
                        @if(!$n['read'])
                            <span class="notif-unread-dot" title="Belum dibaca"></span>
                        @else
                            <span class="notif-read-dot" title="Sudah dibaca"></span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
    @empty
        <div style="text-align: center; padding: 48px 20px; background: #ffffff; border-radius: 16px; border: 1px dashed #cbd5e1; color: #64748b;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #94a3b8;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                </svg>
            </div>
            <div style="font-weight: 800; font-size: 15px; color: #1e293b;">Belum Ada Notifikasi</div>
            <p style="font-size: 13px; margin: 4px 0 0; color: #64748b;">Aktivitas pesanan dan pengguna baru akan otomatis muncul di sini.</p>
        </div>
    @endforelse
</div>

<style>
    .notif-category-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
        overflow-x: auto;
    }

    .notif-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .notif-tab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .notif-tab.active {
        background: #eff6ff;
        color: #2563eb;
    }

    .tab-badge {
        background: #2563eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 9999px;
    }
    .notif-tab:not(.active) .tab-badge {
        background: #e2e8f0;
        color: #64748b;
    }

    .notif-list-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .notif-item-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        padding: 16px 20px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .notif-item-card:hover {
        transform: translateX(3px);
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        border-color: #cbd5e1;
    }

    .notif-item-card.unread {
        background: #fbfdff;
        border-color: #bfdbfe;
    }

    .notif-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notif-icon-booking {
        background: #eff6ff;
        color: #2563eb;
    }

    .notif-icon-payment {
        background: #f0fdf4;
        color: #16a34a;
    }

    .notif-icon-user {
        background: #fffbeb;
        color: #d97706;
    }

    .notif-icon-system {
        background: #f8fafc;
        color: #64748b;
    }

    .notif-content-area {
        flex: 1;
        min-width: 0;
    }

    .notif-item-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 3px;
    }

    .notif-item-desc {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 8px;
        line-height: 1.5;
    }

    .notif-code-pill {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        font-family: monospace;
    }

    .notif-time-text {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
    }

    .notif-unread-dot {
        width: 8px;
        height: 8px;
        background: #2563eb;
        border-radius: 50%;
    }

    .notif-read-dot {
        width: 8px;
        height: 8px;
        background: #cbd5e1;
        border-radius: 50%;
    }
</style>
@endsection
