@extends('admin.layout')

@section('title', 'Data Pengguna')

@section('content')
<!-- Header Area & Summary Stats -->
<div class="user-index-header">
    <div>
        <h1 class="page-title">Data Pengguna</h1>
        <p class="page-subtitle">Kelola dan pantau seluruh data akun pengguna & penyewa terdaftar.</p>
    </div>

    <!-- Compact Quick Stats Pills -->
    <div class="stats-pill-group">
        <div class="stat-pill">
            <span class="stat-pill-lbl">Total User</span>
            <strong class="stat-pill-val">{{ $stats['total'] }}</strong>
        </div>
        <div class="stat-pill green">
            <span class="stat-pill-lbl">Aktif</span>
            <strong class="stat-pill-val">{{ $stats['active'] }}</strong>
        </div>
        <div class="stat-pill red">
            <span class="stat-pill-lbl">Nonaktif</span>
            <strong class="stat-pill-val">{{ $stats['inactive'] }}</strong>
        </div>
    </div>
</div>

<!-- Compact Filter Bar -->
<div class="compact-filter-card">
    <form action="{{ route('admin.users.index') }}" method="GET" class="compact-filter-form">
        <div class="search-input-wrap">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIK, atau no. HP..." class="filter-input">
        </div>

        <div class="filter-select-wrap">
            <select name="role" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Penyewa (User)</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>

        <div class="filter-select-wrap">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn-filter-submit">Cari</button>

        @if(request()->hasAny(['q', 'role', 'status']))
            <a href="{{ route('admin.users.index') }}" class="btn-filter-reset" title="Reset Filter">✕ Reset</a>
        @endif
    </form>
</div>

<!-- Compact Table Card -->
<div class="compact-table-card">
    <div class="table-scroll-wrap">
        <table class="compact-users-table">
            <thead>
                <tr>
                    <th style="width: 44px; text-align: center;">No</th>
                    <th>Pengguna</th>
                    <th>Kontak & NIK</th>
                    <th>Role</th>
                    <th>Total Booking</th>
                    <th>Status</th>
                    <th style="text-align: right; width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $colors = ['#2563eb', '#7c3aed', '#0d9488', '#ea580c', '#db2777', '#0284c7'];
                @endphp

                @forelse($users as $idx => $u)
                    @php
                        $color = $colors[$u->id % count($colors)];
                        $initials = strtoupper(substr($u->name, 0, 2));
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #64748b; font-size: 12px;">
                            {{ $users->firstItem() + $idx }}
                        </td>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center; background: {{ $color }};">
                                    @if($u->avatar_url)
                                        <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        {{ $initials }}
                                    @endif
                                </div>
                                <div class="user-meta">
                                    <a href="{{ route('admin.users.show', $u->id) }}" class="user-name-link">
                                        {{ $u->name }}
                                    </a>
                                    <div class="user-email-sub">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="contact-info-col">
                                <div class="phone-text font-mono">{{ $u->phone ?? '-' }}</div>
                                <div class="nik-sub font-mono">NIK: {{ $u->nik ?? 'Belum ada' }}</div>
                            </div>
                        </td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge-role admin">Admin</span>
                            @else
                                <span class="badge-role user">Penyewa</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-booking-count">
                                {{ $u->bookings_count }} Transaksi
                            </span>
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="badge-status-pill active">
                                    <span class="dot green"></span> Aktif
                                </span>
                            @else
                                <span class="badge-status-pill inactive">
                                    <span class="dot red"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="action-btn-group">
                                <!-- Detail Button -->
                                <a href="{{ route('admin.users.show', $u->id) }}" class="btn-action-sm view" title="Lihat Rincian Pengguna">
                                    <span>Detail</span>
                                </a>

                                <!-- Chat Shortcut -->
                                <a href="{{ route('admin.chat.index', $u->id) }}" class="btn-action-sm chat" title="Kirim Pesan">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                </a>

                                <!-- Toggle Active/Inactive -->
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST" onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ $u->name }}?');" style="margin: 0; display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action-sm {{ $u->is_active ? 'deactivate' : 'activate' }}" title="{{ $u->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            @if($u->is_active)
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                            @else
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            @endif
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table-cell">
                            <div style="font-size: 32px; margin-bottom: 6px;">👥</div>
                            <div style="font-weight: 700; color: #1e293b;">Tidak ada data pengguna yang sesuai</div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Coba ganti kata kunci pencarian atau filter status.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Compact Pagination -->
    @if($users->hasPages())
        <div class="compact-pagination-wrap">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

<style>
    /* Header */
    .user-index-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-title {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
        letter-spacing: -0.02em;
    }

    .page-subtitle {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    /* Quick Stats Pills */
    .stats-pill-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .stat-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 5px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .stat-pill-lbl {
        color: #64748b;
        font-weight: 600;
    }
    .stat-pill-val {
        color: #0f172a;
        font-weight: 800;
    }
    .stat-pill.green {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .stat-pill.green .stat-pill-val { color: #16a34a; }
    .stat-pill.red {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .stat-pill.red .stat-pill-val { color: #dc2626; }

    /* Compact Filter Bar */
    .compact-filter-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        margin-bottom: 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    }

    .compact-filter-form {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
    }

    .search-input-wrap {
        position: relative;
        flex: 2;
        min-width: 220px;
        display: flex;
        align-items: center;
    }

    .search-input-wrap svg {
        position: absolute;
        left: 12px;
        pointer-events: none;
    }

    .filter-input {
        width: 100%;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        padding: 0 12px 0 34px;
        font-size: 13px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
        transition: all 0.15s ease;
    }
    .filter-input:focus {
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }

    .filter-select-wrap {
        flex: 1;
        min-width: 140px;
    }

    .filter-select {
        width: 100%;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        padding: 0 10px;
        font-size: 13px;
        color: #0f172a;
        outline: none;
        cursor: pointer;
        box-sizing: border-box;
    }
    .filter-select:focus {
        border-color: #2563eb;
        background: #ffffff;
    }

    .btn-filter-submit {
        height: 36px;
        padding: 0 16px;
        border-radius: 8px;
        background: #2563eb;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .btn-filter-submit:hover { background: #1d4ed8; }

    .btn-filter-reset {
        height: 36px;
        padding: 0 12px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-filter-reset:hover { background: #e2e8f0; color: #0f172a; }

    /* Compact Table Card */
    .compact-table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }

    .table-scroll-wrap {
        overflow-x: auto;
    }

    .compact-users-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .compact-users-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 10px 14px;
        border-bottom: 1.5px solid #e2e8f0;
    }

    .compact-users-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.12s ease;
    }
    .compact-users-table tbody tr:hover {
        background: #f8fafc;
    }

    .compact-users-table tbody td {
        padding: 10px 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    /* User Cell */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-meta { min-width: 0; }
    .user-name-link {
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        text-decoration: none;
        display: block;
        line-height: 1.2;
    }
    .user-name-link:hover { color: #2563eb; }
    .user-email-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 1px;
    }

    /* Contact & NIK */
    .contact-info-col {
        font-size: 12px;
    }
    .phone-text {
        color: #1e293b;
        font-weight: 600;
    }
    .nik-sub {
        color: #64748b;
        font-size: 11px;
        margin-top: 1px;
    }

    /* Badges */
    .badge-role {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
    }
    .badge-role.admin { background: #fef3c7; color: #b45309; }
    .badge-role.user { background: #eff6ff; color: #2563eb; }

    .badge-booking-count {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    .badge-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 9999px;
    }
    .badge-status-pill.active {
        background: #dcfce7;
        color: #15803d;
    }
    .badge-status-pill.inactive {
        background: #fee2e2;
        color: #b91c1c;
    }
    .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .dot.green { background: #16a34a; }
    .dot.red { background: #dc2626; }

    /* Action Buttons */
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        justify-content: flex-end;
    }

    .btn-action-sm {
        height: 28px;
        padding: 0 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-action-sm.view {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .btn-action-sm.view:hover { background: #dbeafe; }
    .btn-action-sm.chat {
        background: #f8fafc;
        color: #475569;
        border-color: #cbd5e1;
        padding: 0 8px;
    }
    .btn-action-sm.chat:hover { background: #f1f5f9; }
    .btn-action-sm.deactivate {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
        padding: 0 8px;
    }
    .btn-action-sm.deactivate:hover { background: #fecaca; }
    .btn-action-sm.activate {
        background: #dcfce7;
        color: #15803d;
        border-color: #bbf7d0;
        padding: 0 8px;
    }
    .btn-action-sm.activate:hover { background: #bbf7d0; }

    .empty-table-cell {
        text-align: center;
        padding: 36px 16px;
        color: #64748b;
    }

    .compact-pagination-wrap {
        padding: 12px 16px;
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
        display: flex;
        justify-content: flex-end;
    }

    .font-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
</style>
@endsection
