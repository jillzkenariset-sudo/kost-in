@extends('admin.layout')

@section('title', 'Data Pemesanan')

@section('content')
<!-- Header Area (Matching Screenshot 3) -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Data Pemesanan
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Kelola semua data pemesanan kost
        </p>
    </div>
    <a href="{{ route('admin.reports.export', ['format' => 'csv']) }}" class="btn-action-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        <span>Export</span>
    </a>
</div>

<!-- Filter Bar (3 Inputs Matching Screenshot 3) -->
<div class="filter-bar-card">
    <form action="{{ route('admin.bookings.index') }}" method="GET" style="display: flex; gap: 14px; flex-wrap: wrap; width: 100%;">
        <div class="filter-input-wrap" style="flex: 2; min-width: 240px;">
            <span class="filter-icon">🔍</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama penyewa / kost..." class="filter-control">
        </div>

        <div style="flex: 1; min-width: 180px;">
            <input type="date" name="date" value="{{ request('date') }}" class="filter-control" style="padding-left: 16px;">
        </div>

        <div style="flex: 1; min-width: 180px;">
            <select name="status" class="filter-control-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        @if(request()->hasAny(['q', 'date', 'status']))
            <a href="{{ route('admin.bookings.index') }}" class="btn-filter-reset">Reset</a>
        @endif
    </form>
</div>

<!-- Table Card (Matching Screenshot 3) -->
<div class="table-container-card">
    <div style="overflow-x: auto;">
        <table class="custom-admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Penyewa</th>
                    <th>Kost</th>
                    <th>Tanggal Masuk</th>
                    <th>Durasi</th>
                    <th>Total Bayar</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $pastelColors = [
                        ['bg' => '#dbeafe', 'text' => '#1d4ed8'],
                        ['bg' => '#dcfce7', 'text' => '#15803d'],
                        ['bg' => '#f3e8ff', 'text' => '#7e22ce'],
                        ['bg' => '#fef3c7', 'text' => '#b45309'],
                        ['bg' => '#cffafe', 'text' => '#0e7490'],
                        ['bg' => '#fee2e2', 'text' => '#b91c1c'],
                    ];
                @endphp

                @forelse($bookings as $idx => $b)
                    @php
                        $color = $pastelColors[$idx % count($pastelColors)];
                        $initials = '';
                        $names = explode(' ', $b->user->name ?? 'User');
                        if (count($names) >= 2) {
                            $initials = strtoupper(substr($names[0], 0, 1) . substr($names[1], 0, 1));
                        } else {
                            $initials = strtoupper(substr($names[0], 0, 2));
                        }

                        $stBadgeClass = match($b->status) {
                            'confirmed' => 'badge-pill-dikonfirmasi',
                            'completed' => 'badge-pill-selesai',
                            'cancelled', 'rejected' => 'badge-pill-dibatalkan',
                            default => 'badge-pill-menunggu',
                        };

                        $stBadgeText = match($b->status) {
                            'confirmed' => 'Disetujui (ACC)',
                            'completed' => 'Selesai (Lunas)',
                            'cancelled' => 'Dibatalkan',
                            'rejected' => 'Ditolak',
                            default => 'Menunggu Verifikasi',
                        };
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #0f172a;">
                            {{ $bookings->firstItem() + $idx }}
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div class="user-avatar-initials" style="background: {{ $color['bg'] }}; color: {{ $color['text'] }}; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    @if($b->user && $b->user->avatar_url)
                                        <img src="{{ $b->user->avatar_url }}" alt="{{ $b->user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        {{ $initials }}
                                    @endif
                                </div>
                                <div>
                                    <div class="user-fullname">{{ $b->user->name ?? 'Penyewa #' . $b->user_id }}</div>
                                    <div class="user-phone-num">{{ $b->user->phone ?? $b->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ $b->kost->photo_url ?? asset('gambarkossementara/kos1.jpg') }}" alt="Kost" class="kost-thumb-sm">
                                <div>
                                    <div class="kost-item-name">{{ $b->kost->name ?? 'Kost #' . $b->kost_id }}</div>
                                    <div class="kost-item-city">{{ $b->kost->city ?? ($b->kost->address ?? 'Indonesia') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="order-table-date">
                            {{ date('d M Y', strtotime($b->start_date ?? $b->created_at)) }}
                        </td>
                        <td class="order-table-duration">
                            {{ $b->duration_months }} Bulan
                        </td>
                        <td class="order-table-total">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge-order-pill {{ $stBadgeClass }}">
                                {{ $stBadgeText }}
                            </span>
                            @if($b->payment && $b->payment->proof_image)
                                <div style="margin-top: 4px;">
                                    <span style="background: #eff6ff; color: #2563eb; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px; border: 1px solid #bfdbfe; display: inline-flex; align-items: center; gap: 2px;">
                                        📎 Bukti Terlampir
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                                <!-- View / Detail Button (Blue Eye) -->
                                <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn-icon-blue" title="Lihat Rincian Pesanan">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>

                                <!-- Delete / Action (Red) -->
                                <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus data pesanan ini?');" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-red" title="Hapus Pesanan">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 48px; color: #94a3b8;">
                            Belum ada transaksi pemesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="custom-pagination-wrap">
        {{ $bookings->links('pagination::bootstrap-4') }}
    </div>
</div>

<style>
    .btn-action-primary {
        background: #2563eb;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
        transition: all 0.2s ease;
    }
    .btn-action-primary:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .filter-bar-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #eef2f6;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }

    .filter-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .filter-icon {
        position: absolute;
        left: 14px;
        font-size: 14px;
        color: #94a3b8;
        pointer-events: none;
    }

    .filter-control {
        width: 100%;
        height: 44px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 0 16px 0 38px;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
    }
    .filter-control:focus {
        border-color: #3b82f6;
        background: #ffffff;
    }

    .filter-control-select {
        width: 100%;
        height: 44px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 0 14px;
        font-size: 14px;
        outline: none;
        cursor: pointer;
        box-sizing: border-box;
    }
    .filter-control-select:focus {
        border-color: #3b82f6;
        background: #ffffff;
    }

    .btn-filter-reset {
        height: 44px;
        padding: 0 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .table-container-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 20px;
    }

    .custom-admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-admin-table th {
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        text-align: left;
    }

    .custom-admin-table td {
        padding: 16px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .custom-admin-table tr:hover td {
        background: #fafafa;
    }

    .user-avatar-initials {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .user-fullname {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .user-phone-num {
        font-size: 12px;
        color: #64748b;
        margin-top: 1px;
    }

    .kost-thumb-sm {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .kost-item-name {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .kost-item-city {
        font-size: 12px;
        color: #64748b;
        margin-top: 1px;
    }

    .order-table-date {
        font-size: 13px;
        color: #475569;
        font-weight: 600;
    }

    .order-table-duration {
        font-size: 13px;
        color: #475569;
        font-weight: 600;
    }

    .order-table-total {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .badge-order-pill {
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-pill-dikonfirmasi {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .badge-pill-menunggu {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .badge-pill-selesai {
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
    }

    .badge-pill-dibatalkan {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .btn-icon-blue {
        width: 32px;
        height: 32px;
        background: #2563eb;
        color: #ffffff;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .btn-icon-blue:hover {
        background: #1d4ed8;
        transform: scale(1.05);
    }

    .btn-icon-red {
        width: 32px;
        height: 32px;
        background: #ef4444;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .btn-icon-red:hover {
        background: #dc2626;
        transform: scale(1.05);
    }

    .custom-pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 24px;
        padding-top: 16px;
    }

    .custom-pagination-wrap .pagination {
        display: flex;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .custom-pagination-wrap .page-item .page-link {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .custom-pagination-wrap .page-item.active .page-link {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }
</style>
@endsection
