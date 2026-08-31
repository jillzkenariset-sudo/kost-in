@extends('admin.layout')

@section('title', 'Rincian Pengguna - ' . $user->name)

@section('content')
<!-- Top Header Navigation -->
<div class="user-detail-header">
    <a href="{{ route('admin.users.index') }}" class="btn-back-link">
        <span>← Kembali ke Daftar Pengguna</span>
    </a>

    <div class="header-actions">
        <a href="{{ route('admin.chat.index', ['user_id' => $user->id]) }}" class="btn-chat-user" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            <span>Buka Chat dengan {{ Str::words($user->name, 1, '') }}</span>
        </a>
    </div>
</div>

<div class="user-detail-layout">
    <!-- Left Column: User Profile & KTP Identity -->
    <div class="profile-main-card">
        <!-- Avatar & Header -->
        <div class="profile-header-box">
            <div class="profile-avatar-wrap">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="profile-avatar-initials" style="object-fit: cover; width: 100%; height: 100%; border-radius: 50%;">
                @else
                    <div class="profile-avatar-initials">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                @if($user->is_active)
                    <span class="avatar-status-dot active" title="Akun Aktif"></span>
                @else
                    <span class="avatar-status-dot inactive" title="Akun Nonaktif"></span>
                @endif
            </div>

            <h2 class="profile-user-name">{{ $user->name }}</h2>
            <div class="profile-user-email">{{ $user->email }}</div>

            <div class="profile-badges-row">
                <span class="role-badge">{{ strtoupper($user->role) }}</span>
                @if($user->is_active)
                    <span class="status-badge active">✓ Akun Aktif</span>
                @else
                    <span class="status-badge inactive">✕ Dinonaktifkan</span>
                @endif
            </div>

            <!-- Mini stats row -->
            <div class="profile-stats-grid">
                <div class="stat-mini-item">
                    <div class="stat-mini-val">{{ $user->bookings->count() }}</div>
                    <div class="stat-mini-lbl">Total Booking</div>
                </div>
                <div class="stat-mini-item">
                    <div class="stat-mini-val">Rp {{ number_format($user->bookings->where('status', 'completed')->sum('total_price'), 0, ',', '.') }}</div>
                    <div class="stat-mini-lbl">Total Transaksi</div>
                </div>
            </div>
        </div>

        <!-- Section 1: Data Identitas & KTP -->
        <div class="profile-section">
            <div class="section-badge-title" style="display: flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>Data Identitas & KTP</span>
            </div>

            <div class="biodata-list">
                <div class="biodata-row">
                    <span class="bio-label">Nomor NIK KTP</span>
                    <strong class="bio-val font-mono">
                        {{ $user->nik ?? 'Belum diisi' }}
                    </strong>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">Jenis Kelamin</span>
                    <span class="bio-val">
                        @if($user->gender)
                            <span class="gender-tag {{ strtolower($user->gender) === 'perempuan' ? 'female' : 'male' }}">
                                {{ $user->gender }}
                            </span>
                        @else
                            <span class="text-muted">Belum diisi</span>
                        @endif
                    </span>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">No. WhatsApp / HP</span>
                    <span class="bio-val">
                        @if($user->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->phone) }}" target="_blank" class="bio-wa-link font-mono">
                                {{ $user->phone }}
                            </a>
                        @else
                            <span class="text-muted">Belum diisi</span>
                        @endif
                    </span>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">Tempat, Tgl Lahir</span>
                    <span class="bio-val">
                        @if($user->birth_place || $user->birth_date)
                            {{ $user->birth_place ? $user->birth_place . ', ' : '' }}{{ $user->birth_date ? $user->birth_date->format('d M Y') : '' }}
                        @else
                            <span class="text-muted">Belum diisi</span>
                        @endif
                    </span>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">Pekerjaan / Profesi</span>
                    <span class="bio-val">{{ $user->occupation ?? 'Belum diisi' }}</span>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">Alamat Sesuai KTP</span>
                    <span class="bio-val bio-address">{{ $user->address ?? 'Belum diisi' }}</span>
                </div>

                <div class="biodata-row">
                    <span class="bio-label">Tanggal Terdaftar</span>
                    <span class="bio-val">{{ $user->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            <!-- Foto Fisik KTP Card -->
            <div class="ktp-card-box">
                <div class="ktp-card-header">
                    <span style="font-weight: 700; font-size: 13px; color: #0f172a;">Foto KTP Fisik:</span>
                    @if($user->ktp_image)
                        <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 2px 8px; border-radius: 6px;">✓ Terunggah</span>
                    @else
                        <span style="font-size: 11px; font-weight: 700; color: #94a3b8; background: #f1f5f9; padding: 2px 8px; border-radius: 6px;">Belum Diunggah</span>
                    @endif
                </div>

                @if($user->ktp_image)
                    <div class="ktp-preview-wrapper" onclick="window.open('{{ $user->ktp_image_url }}', '_blank')" title="Klik untuk perbesar foto KTP">
                        <img src="{{ $user->ktp_image_url }}" alt="Foto KTP {{ $user->name }}" class="ktp-preview-img">
                        <div class="ktp-hover-overlay">
                            <span>Buka Foto Asli (Ukuran Penuh) ↗</span>
                        </div>
                    </div>
                @else
                    <div class="ktp-empty-placeholder">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 4px; color: #94a3b8;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <div style="font-size: 12.5px; color: #64748b; font-weight: 600;">Pengguna belum mengunggah foto KTP</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Account Status Toggle Button -->
        @if($user->id !== auth()->id())
            <div class="profile-action-box">
                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif akun {{ $user->name }}?');">
                    @csrf
                    @if($user->is_active)
                        <button type="submit" class="btn-toggle-account deactive" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                            <span>Nonaktifkan Akun Pengguna</span>
                        </button>
                    @else
                        <button type="submit" class="btn-toggle-account activate" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Aktifkan Kembali Akun Ini</span>
                        </button>
                    @endif
                </form>
            </div>
        @endif
    </div>

    <!-- Right Column: Booking History -->
    <div class="history-main-card">
        <div class="history-header">
            <div>
                <h3 class="history-title">Riwayat Pemesanan & Sewa Kost</h3>
                <p class="history-subtitle">Daftar semua transaksi booking yang pernah diajukan oleh {{ $user->name }}.</p>
            </div>
            <div class="history-count-badge">
                {{ $user->bookings->count() }} Transaksi
            </div>
        </div>

        @if($user->bookings->count() > 0)
            <div class="table-responsive-wrap">
                <table class="modern-booking-table">
                    <thead>
                        <tr>
                            <th>ID & Kost</th>
                            <th>Tgl Masuk</th>
                            <th>Durasi</th>
                            <th>Total Biaya</th>
                            <th>Status Transaksi</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->bookings as $b)
                            @php
                                $stClass = match($b->status) {
                                    'completed' => 'status-completed',
                                    'confirmed' => 'status-confirmed',
                                    'rejected', 'cancelled' => 'status-rejected',
                                    default => 'status-pending',
                                };
                                $stLabel = match($b->status) {
                                    'completed' => '✓ Lunas (Aktif)',
                                    'confirmed' => '✓ Disetujui (Belum Bayar)',
                                    'rejected' => '✕ Ditolak',
                                    'cancelled' => '✕ Dibatalkan',
                                    default => '⏳ Menunggu ACC',
                                };
                                $kostObj = $b->kost;
                            @endphp
                            <tr>
                                <td>
                                    <div class="table-kost-cell">
                                        <img src="{{ $kostObj->photo_url ?? asset('gambarkossementara/kos1.jpg') }}" alt="Kost" class="table-kost-thumb">
                                        <div>
                                            <div class="table-kost-name">{{ $kostObj->name ?? 'Kost #' . $b->kost_id }}</div>
                                            <span class="table-booking-id">Booking #{{ $b->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="font-bold text-dark">{{ date('d M Y', strtotime($b->start_date)) }}</div>
                                    <div class="text-xs text-muted">Mulai Sewa</div>
                                </td>
                                <td>
                                    <span class="duration-chip">{{ $b->duration_months }} Bulan</span>
                                </td>
                                <td>
                                    <div class="table-price font-mono">Rp {{ number_format($b->total_price, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    <span class="badge-booking-pill {{ $stClass }}">{{ $stLabel }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn-detail-link">
                                        <span>Rincian</span>
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="history-empty-state">
                <div style="font-size: 40px; margin-bottom: 8px;">📑</div>
                <div style="font-size: 15px; font-weight: 800; color: #1e293b;">Belum Ada Riwayat Pemesanan</div>
                <div style="font-size: 13px; color: #64748b; margin-top: 4px;">Pengguna ini belum pernah melakukan pemesanan kost di sistem.</div>
            </div>
        @endif
    </div>
</div>

<style>
    /* Top Header */
    .user-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
    }
    .btn-back-link:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .btn-chat-user {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-chat-user:hover {
        background: #dbeafe;
    }

    /* Main Grid Layout */
    .user-detail-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 18px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .user-detail-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Left Profile Card */
    .profile-main-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        padding: 20px;
    }

    .profile-header-box {
        text-align: center;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 16px;
    }

    .profile-avatar-wrap {
        position: relative;
        width: 64px;
        height: 64px;
        margin: 0 auto 10px;
    }

    .profile-avatar-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.2);
    }

    .avatar-status-dot {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #ffffff;
    }
    .avatar-status-dot.active {
        background: #22c55e;
    }
    .avatar-status-dot.inactive {
        background: #ef4444;
    }

    .profile-user-name {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px;
        letter-spacing: -0.01em;
    }

    .profile-user-email {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .profile-badges-row {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-bottom: 12px;
    }

    .role-badge {
        font-size: 10.5px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 9999px;
    }

    .status-badge {
        font-size: 10.5px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 9999px;
    }
    .status-badge.active {
        background: #dcfce7;
        color: #15803d;
    }
    .status-badge.inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .profile-stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: #f8fafc;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .stat-mini-item {
        text-align: center;
    }

    .stat-mini-val {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }

    .stat-mini-lbl {
        font-size: 10.5px;
        color: #64748b;
        margin-top: 1px;
    }

    /* Biodata Section */
    .section-badge-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
    }

    .biodata-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .biodata-row {
        display: flex;
        flex-direction: column;
        gap: 3px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #f1f5f9;
    }

    .bio-label {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .bio-val {
        font-size: 13.5px;
        color: #1e293b;
        font-weight: 600;
    }

    .gender-tag {
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
    }
    .gender-tag.male {
        background: #eff6ff;
        color: #2563eb;
    }
    .gender-tag.female {
        background: #fdf2f8;
        color: #db2777;
    }

    .bio-wa-link {
        color: #16a34a;
        text-decoration: none;
        font-weight: 700;
    }
    .bio-wa-link:hover {
        text-decoration: underline;
    }

    .bio-address {
        line-height: 1.5;
        font-size: 13px;
    }

    /* KTP Box */
    .ktp-card-box {
        margin-top: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
    }

    .ktp-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .ktp-preview-wrapper {
        position: relative;
        width: 100%;
        height: 150px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        background: #ffffff;
    }

    .ktp-preview-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .ktp-hover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s ease;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
    }

    .ktp-preview-wrapper:hover .ktp-hover-overlay {
        opacity: 1;
    }

    .ktp-empty-placeholder {
        padding: 24px 12px;
        text-align: center;
        background: #ffffff;
        border: 1.5px dashed #cbd5e1;
        border-radius: 10px;
    }

    /* Profile Action Box */
    .profile-action-box {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .btn-toggle-account {
        width: 100%;
        padding: 11px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }
    .btn-toggle-account.deactive {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .btn-toggle-account.deactive:hover {
        background: #fecaca;
    }
    .btn-toggle-account.activate {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .btn-toggle-account.activate:hover {
        background: #bbf7d0;
    }

    /* Right Column: History Main Card */
    .history-main-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 28px 32px;
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
        gap: 12px;
    }

    .history-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px;
    }

    .history-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .history-count-badge {
        font-size: 12px;
        font-weight: 800;
        background: #eff6ff;
        color: #2563eb;
        padding: 4px 12px;
        border-radius: 9999px;
        border: 1px solid #dbeafe;
    }

    /* Modern Booking Table */
    .table-responsive-wrap {
        overflow-x: auto;
    }

    .modern-booking-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .modern-booking-table thead th {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1.5px solid #e2e8f0;
        background: #f8fafc;
    }

    .modern-booking-table thead th:first-child {
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }

    .modern-booking-table thead th:last-child {
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    .modern-booking-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }

    .modern-booking-table tbody tr:hover {
        background: #f8fafc;
    }

    .modern-booking-table tbody td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .table-kost-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-kost-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }

    .table-kost-name {
        font-weight: 800;
        color: #0f172a;
        font-size: 13.5px;
    }

    .table-booking-id {
        font-size: 11px;
        color: #64748b;
        font-family: monospace;
    }

    .duration-chip {
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .table-price {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .badge-booking-pill {
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 9999px;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-booking-pill.status-completed {
        background: #dcfce7;
        color: #15803d;
    }
    .badge-booking-pill.status-confirmed {
        background: #eff6ff;
        color: #1d4ed8;
    }
    .badge-booking-pill.status-pending {
        background: #fef9c3;
        color: #854d0e;
    }
    .badge-booking-pill.status-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .btn-detail-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .btn-detail-link:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        transform: translateX(2px);
    }

    .history-empty-state {
        padding: 48px 24px;
        text-align: center;
        background: #fafafa;
        border: 1.5px dashed #cbd5e1;
        border-radius: 16px;
    }

    .font-bold {
        font-weight: 700;
    }
    .font-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
    .text-dark {
        color: #0f172a;
    }
    .text-muted {
        color: #94a3b8;
    }
    .text-xs {
        font-size: 11px;
    }
</style>
@endsection
