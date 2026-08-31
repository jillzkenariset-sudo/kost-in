@extends('admin.layout')

@section('title', 'Kelola Kost')

@section('content')
<!-- Header Area (Matching Screenshot 1) -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Kelola Kost
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Kelola data kost yang tersedia
        </p>
    </div>
    <a href="{{ route('admin.kosts.create') }}" class="btn-action-primary">
        <span>+</span>
        <span>Tambah Kost</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="filter-bar-card">
    <form action="{{ route('admin.kosts.index') }}" method="GET" style="display: flex; gap: 14px; flex-wrap: wrap; width: 100%;">
        <div class="filter-input-wrap" style="flex: 2; min-width: 240px;">
            <span class="filter-icon">🔍</span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kost..." class="filter-control">
        </div>

        <div style="flex: 1; min-width: 180px;">
            <select name="category_id" class="filter-control-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        @if(request()->hasAny(['q', 'category_id', 'type']))
            <a href="{{ route('admin.kosts.index') }}" class="btn-filter-reset">Reset</a>
        @endif
    </form>
</div>

<!-- Table Card (Matching Screenshot 1) -->
<div class="table-container-card">
    <div style="overflow-x: auto;">
        <table class="custom-admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 110px;">Foto</th>
                    <th>Nama Kost</th>
                    <th>Harga</th>
                    <th>Lokasi</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center; width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kosts as $idx => $k)
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #0f172a;">
                            {{ $kosts->firstItem() + $idx }}
                        </td>
                        <td>
                            <img src="{{ $k->photo_url }}" alt="{{ $k->name }}" class="kost-table-thumb">
                        </td>
                        <td>
                            <div class="kost-table-name">{{ $k->name }}</div>
                            <div class="kost-table-type">{{ $k->category->name ?? 'Kost ' . $k->type }}</div>
                        </td>
                        <td>
                            <div class="kost-table-price">Rp {{ number_format($k->price, 0, ',', '.') }}</div>
                            <div class="kost-table-price-sub">/ bulan</div>
                        </td>
                        <td class="kost-table-location">
                            {{ Str::limit($k->city ?? $k->address, 30) }}
                        </td>
                        <td style="text-align: center;">
                            @if($k->is_available)
                                <span class="badge-status-green">Aktif</span>
                            @else
                                <span class="badge-status-red">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                                <!-- Edit Button (Blue) -->
                                <a href="{{ route('admin.kosts.edit', $k->id) }}" class="btn-icon-blue" title="Edit Kost">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                    </svg>
                                </a>

                                <!-- Delete Button (Red) -->
                                <form action="{{ route('admin.kosts.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus data kost ini?');" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-red" title="Hapus Kost">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            <line x1="10" y1="11" x2="10" y2="17"/>
                                            <line x1="14" y1="11" x2="14" y2="17"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 48px; color: #94a3b8;">
                            Belum ada data kost yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination (Matching Screenshot 1) -->
    <div class="custom-pagination-wrap">
        {{ $kosts->links('pagination::bootstrap-4') }}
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
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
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
        transition: all 0.2s ease;
    }
    .filter-control:focus {
        border-color: #3b82f6;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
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
        transition: all 0.2s ease;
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
        padding: 18px 16px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .custom-admin-table tr:hover td {
        background: #fafafa;
    }

    .kost-table-thumb {
        width: 80px;
        height: 80px;
        border-radius: 14px;
        object-fit: cover;
        display: block;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .kost-table-name {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .kost-table-type {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .kost-table-price {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .kost-table-price-sub {
        font-size: 12px;
        color: #64748b;
    }

    .kost-table-location {
        font-size: 13px;
        color: #475569;
        font-weight: 600;
    }

    .badge-status-green {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        padding: 4px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-status-red {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 4px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .btn-icon-blue {
        width: 34px;
        height: 34px;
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
        width: 34px;
        height: 34px;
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
        transition: all 0.2s ease;
    }

    .custom-pagination-wrap .page-item.active .page-link {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
    }

    .custom-pagination-wrap .page-item:hover:not(.active) .page-link {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
</style>
@endsection
