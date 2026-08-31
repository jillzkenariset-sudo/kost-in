@extends('admin.layout')

@section('title', 'Laporan & Statistik')
@section('breadcrumb', 'Laporan & Statistik')

@section('content')
<!-- Header Area -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Laporan & Statistik Kost
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Ringkasan data transaksi, okupansi, dan grafik pendapatan dinamis
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.reports.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="btn-action-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            <span>Export CSV</span>
        </a>
        <a href="{{ route('admin.reports.export', array_merge(request()->query(), ['format' => 'print'])) }}" target="_blank" class="btn-outline-pill" style="height: 42px; display: inline-flex; align-items: center; gap: 6px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            <span>Cetak</span>
        </a>
    </div>
</div>

<!-- Filter Bar (Dynamic Multi-Parameter Filter) -->
<div class="filter-bar-card">
    <form action="{{ route('admin.reports.index') }}" method="GET" id="reportsFilterForm">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
            <!-- Start Date -->
            <div>
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="filter-control" onchange="document.getElementById('reportsFilterForm').submit()">
            </div>

            <!-- End Date -->
            <div>
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="filter-control" onchange="document.getElementById('reportsFilterForm').submit()">
            </div>

            <!-- Kost Dropdown -->
            <div>
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">Pilih Kost</label>
                <select name="kost_id" class="filter-control-select" onchange="document.getElementById('reportsFilterForm').submit()">
                    <option value="" {{ empty($selectedKostId) ? 'selected' : '' }}>Semua Kost</option>
                    @foreach($allKosts as $k)
                        <option value="{{ $k->id }}" {{ $selectedKostId == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tipe Kost Dropdown -->
            <div>
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">Tipe Kost</label>
                <select name="type" class="filter-control-select" onchange="document.getElementById('reportsFilterForm').submit()">
                    <option value="" {{ empty($selectedType) ? 'selected' : '' }}>Semua Tipe</option>
                    <option value="Putri" {{ $selectedType === 'Putri' ? 'selected' : '' }}>Khusus Putri</option>
                    <option value="Putra" {{ $selectedType === 'Putra' ? 'selected' : '' }}>Khusus Putra</option>
                    <option value="Campur" {{ $selectedType === 'Campur' ? 'selected' : '' }}>Campur</option>
                </select>
            </div>

            <!-- Status Dropdown -->
            <div>
                <label style="display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">Status Pesanan</label>
                <select name="status" class="filter-control-select" onchange="document.getElementById('reportsFilterForm').submit()">
                    <option value="" {{ empty($selectedStatus) ? 'selected' : '' }}>Semua Status</option>
                    <option value="completed" {{ $selectedStatus === 'completed' ? 'selected' : '' }}>Selesai / Lunas</option>
                    <option value="confirmed" {{ $selectedStatus === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi (ACC)</option>
                    <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>Batal / Ditolak</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-action-primary" style="height: 44px; padding: 0 16px; font-size: 13px; justify-content: center; flex: 1;">
                    Filter
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn-cancel" style="height: 44px; display: inline-flex; align-items: center; justify-content: center; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 10px; text-decoration: none; color: #64748b; font-size: 13px; font-weight: 700; background: #ffffff;" title="Reset Semua Filter">
                    Reset
                </a>
            </div>
        </div>

        @if($selectedKostId || $selectedType || $selectedStatus || $startDate !== date('Y-m-01') || $endDate !== date('Y-m-t'))
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 14px; padding-top: 12px; border-top: 1px dashed #e2e8f0; font-size: 12px;">
                <span style="font-weight: 700; color: #64748b;">Filter Aktif:</span>
                @if($selectedType)
                    <span style="background: #eff6ff; color: #2563eb; padding: 2px 10px; border-radius: 6px; font-weight: 700;">Tipe: {{ $selectedType }}</span>
                @endif
                @if($selectedKostId)
                    @php $activeKostName = $allKosts->firstWhere('id', $selectedKostId)->name ?? 'Kost'; @endphp
                    <span style="background: #eff6ff; color: #2563eb; padding: 2px 10px; border-radius: 6px; font-weight: 700;">Kost: {{ $activeKostName }}</span>
                @endif
                @if($selectedStatus)
                    <span style="background: #eff6ff; color: #2563eb; padding: 2px 10px; border-radius: 6px; font-weight: 700;">Status: {{ ucfirst($selectedStatus) }}</span>
                @endif
                <span style="background: #f8fafc; color: #475569; padding: 2px 10px; border-radius: 6px; border: 1px solid #e2e8f0;">Periode: {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}</span>
                <a href="{{ route('admin.reports.index') }}" style="color: #ef4444; font-weight: 700; text-decoration: none; margin-left: 4px;">✕ Bersihkan Filter</a>
            </div>
        @endif
    </form>
</div>

@php
    $totalKostsCountSafe = max(1, $totalKostsCount);
    $availPercent = round(($availableKostsCount / $totalKostsCountSafe) * 100);
    $occPercent = round(($occupiedKostsCount / $totalKostsCountSafe) * 100);
@endphp

<!-- 4 Stat Summary Cards (Dynamic) -->
<div class="report-stat-grid">
    <!-- 1. Total Kost -->
    <div class="report-stat-card">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="report-stat-icon icon-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <div>
                <span class="report-stat-label">Total Kost Sesuai Filter</span>
                <div class="report-stat-value">{{ $totalKostsCount }}</div>
                <span class="report-stat-sub">{{ $selectedType ? 'Kategori ' . $selectedType : 'Semua Kategori' }}</span>
            </div>
        </div>
        <div class="report-stat-badge-trend trend-green">
            {{ $totalTransactions }} Pesanan Masuk
        </div>
    </div>

    <!-- 2. Kost Tersedia -->
    <div class="report-stat-card">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="report-stat-icon icon-green">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div>
                <span class="report-stat-label">Kost Tersedia</span>
                <div class="report-stat-value">{{ $availableKostsCount }} <span style="font-size: 13px; font-weight: 600; color: #64748b;">({{ $availPercent }}%)</span></div>
                <span class="report-stat-sub">Siap Disewa</span>
            </div>
        </div>
        <div class="report-stat-badge-trend trend-green">
            {{ $availableKostsCount }} Kamar Kosong
        </div>
    </div>

    <!-- 3. Kost Terisi -->
    <div class="report-stat-card">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="report-stat-icon icon-yellow">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div>
                <span class="report-stat-label">Kost Terisi</span>
                <div class="report-stat-value">{{ $occupiedKostsCount }} <span style="font-size: 13px; font-weight: 600; color: #64748b;">({{ $occPercent }}%)</span></div>
                <span class="report-stat-sub">Sedang Ditempati</span>
            </div>
        </div>
        <div class="report-stat-badge-trend trend-gray">
            {{ $successfulBookings }} Transaksi Berhasil
        </div>
    </div>

    <!-- 4. Total Pendapatan Filtered -->
    <div class="report-stat-card">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="report-stat-icon icon-blue" style="background: #ecfdf5; color: #059669;">
                <span style="font-size: 22px; font-weight: 900;">Rp</span>
            </div>
            <div>
                <span class="report-stat-label">Total Pendapatan</span>
                <div class="report-stat-value" style="font-size: 20px; color: #059669;">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <span class="report-stat-sub">{{ $successfulBookings }} Pembayaran Lunas</span>
            </div>
        </div>
        <div class="report-stat-badge-trend trend-green">
            ✓ Periode Terpilih
        </div>
    </div>
</div>

<!-- Middle Section: 2 Columns (Donut Chart & Revenue Area Chart) -->
<div class="report-middle-grid">
    <!-- Left: Statistik Okupansi Kost Donut -->
    <div class="report-box-card">
        <div class="report-box-header">
            <h2 class="report-box-title">Statistik Okupansi Kost</h2>
            <div style="display: flex; gap: 12px; font-size: 12px; font-weight: 700;">
                <span style="color: #10b981;">■ Tersedia</span>
                <span style="color: #f59e0b;">■ Terisi</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 20px; min-height: 200px;">
            <div style="position: relative; height: 180px; width: 180px; margin: 0 auto;">
                <canvas id="kostDonutChart"></canvas>
                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                    <span style="font-size: 18px; font-weight: 900; color: #0f172a;">{{ $availPercent }}%</span>
                    <span style="font-size: 10px; color: #64748b; font-weight: 700;">Tersedia</span>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                    <span style="color: #475569; font-weight: 600; display: flex; align-items: center; gap: 6px;"><span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #10b981;"></span> Tersedia</span>
                    <strong style="color: #0f172a;">{{ $availableKostsCount }} ({{ $availPercent }}%)</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                    <span style="color: #475569; font-weight: 600; display: flex; align-items: center; gap: 6px;"><span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #f59e0b;"></span> Terisi</span>
                    <strong style="color: #0f172a;">{{ $occupiedKostsCount }} ({{ $occPercent }}%)</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-top: 8px; border-top: 1px dashed #e2e8f0;">
                    <span style="color: #475569; font-weight: 600; display: flex; align-items: center; gap: 6px;"><span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #2563eb;"></span> Total Kost</span>
                    <strong style="color: #2563eb;">{{ $totalKostsCount }} Unit</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Pendapatan Line Chart Dinamis -->
    <div class="report-box-card">
        <div class="report-box-header">
            <div>
                <h2 class="report-box-title">Tren Pendapatan</h2>
                <div style="font-size: 22px; font-weight: 900; color: #0f172a; margin-top: 2px;">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <span style="font-size: 11.5px; color: #94a3b8;">
                    {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}
                </span>
            </div>
            <div class="chart-filter-pill">
                <span>Grafik Dinamis</span>
            </div>
        </div>

        <div style="position: relative; height: 160px; width: 100%;">
            <canvas id="revenueReportChart"></canvas>
        </div>
    </div>
</div>

<!-- Lower Section: 2 Columns (Kost Terpopuler & Pesanan Terbaru) -->
<div class="report-middle-grid">
    <!-- Left: Kost Terpopuler Sesuai Filter -->
    <div class="report-box-card">
        <div class="report-box-header">
            <h2 class="report-box-title">Kost Terpopuler (Paling Banyak Dipesan)</h2>
            <a href="{{ route('admin.kosts.index') }}" style="font-size: 12.5px; font-weight: 700; color: #2563eb; text-decoration: none;">
                Kelola Kost →
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table class="custom-admin-table">
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Kost</th>
                        <th>Tipe</th>
                        <th style="text-align: right;">Total Booking</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($popularKosts as $idx => $pk)
                        <tr>
                            <td style="font-weight: 700; color: #0f172a;">{{ $idx + 1 }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <img src="{{ $pk->photo_url }}" alt="" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover;">
                                    <div>
                                        <span style="font-weight: 700; color: #0f172a; font-size: 13.5px; display: block;">{{ $pk->name }}</span>
                                        <span style="font-size: 11px; color: #64748b;">Rp {{ number_format($pk->price, 0, ',', '.') }}/bln</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="background: {{ $pk->type === 'Putri' ? '#fdf2f8' : ($pk->type === 'Putra' ? '#eff6ff' : '#f0fdf4') }}; color: {{ $pk->type === 'Putri' ? '#db2777' : ($pk->type === 'Putra' ? '#2563eb' : '#16a34a') }}; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 800;">
                                    {{ $pk->type ?? 'Campur' }}
                                </span>
                            </td>
                            <td style="text-align: right; font-weight: 800; color: #2563eb;">{{ $pk->bookings_count }} Pesanan</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 20px;">Tidak ada kost yang sesuai kriteria filter</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Pesanan Terbaru Sesuai Filter -->
    <div class="report-box-card">
        <div class="report-box-header">
            <h2 class="report-box-title">Daftar Transaksi Pesanan ({{ $bookings->count() }} Data)</h2>
            <a href="{{ route('admin.bookings.index') }}" style="font-size: 12.5px; font-weight: 700; color: #2563eb; text-decoration: none;">
                Lihat Semua →
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table class="custom-admin-table">
                <thead>
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th>Penyewa</th>
                        <th>Kost</th>
                        <th>Total</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReportBookings as $idx => $rb)
                        @php
                            $stClass = match($rb->status) {
                                'confirmed' => 'badge-pill-dikonfirmasi',
                                'completed' => 'badge-pill-selesai',
                                'cancelled', 'rejected' => 'badge-pill-dibatalkan',
                                default => 'badge-pill-menunggu',
                            };
                            $stLabel = match($rb->status) {
                                'confirmed' => 'Dikonfirmasi',
                                'completed' => 'Lunas',
                                'cancelled' => 'Batal',
                                'rejected' => 'Ditolak',
                                default => 'Pending',
                            };
                        @endphp
                        <tr>
                            <td style="font-weight: 700; color: #0f172a;">{{ $idx + 1 }}</td>
                            <td style="font-weight: 700; font-size: 13px; color: #0f172a;">
                                <a href="{{ route('admin.bookings.show', $rb->id) }}" style="color: #0f172a; text-decoration: none;">
                                    {{ $rb->user->name ?? 'Penyewa' }}
                                </a>
                            </td>
                            <td style="font-size: 12px; color: #475569;">{{ Str::limit($rb->kost->name ?? 'Kost', 16) }}</td>
                            <td style="font-size: 12px; font-weight: 800; color: #2563eb;">Rp {{ number_format($rb->total_price, 0, ',', '.') }}</td>
                            <td style="text-align: right;">
                                <span class="badge-order-pill {{ $stClass }}" style="font-size: 10.5px; padding: 2px 8px;">
                                    {{ $stLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">Belum ada pesanan pada filter ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bottom Section: Ringkasan Pendapatan Bulanan (Dynamic) -->
<div class="report-box-card">
    <div class="report-box-header">
        <div>
            <h2 class="report-box-title">Ringkasan Riwayat Pendapatan Bulanan</h2>
            <p style="font-size: 12px; color: #64748b; margin: 2px 0 0;">Akumulasi pendapatan dan rata-rata transaksi 4 bulan terakhir</p>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="custom-admin-table">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Total Pendapatan</th>
                    <th>Jumlah Pesanan</th>
                    <th>Rata-rata / Pesanan</th>
                    <th>Metode Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthlySummaries as $ms)
                    <tr>
                        <td style="font-weight: 700; color: #0f172a;">{{ $ms['month'] }}</td>
                        <td style="font-weight: 800; color: #16a34a;">Rp {{ number_format($ms['revenue'], 0, ',', '.') }}</td>
                        <td style="font-weight: 700;">{{ $ms['count'] }} Pesanan</td>
                        <td>Rp {{ number_format($ms['average'], 0, ',', '.') }}</td>
                        <td>
                            <span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 600;">
                                {{ $ms['method'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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
        border: none;
        cursor: pointer;
    }
    .btn-action-primary:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .filter-bar-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #eef2f6;
        padding: 18px 20px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
    }

    .filter-control,
    .filter-control-select {
        width: 100%;
        height: 44px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 0 12px;
        font-size: 13.5px;
        outline: none;
        box-sizing: border-box;
        font-family: inherit;
        color: #0f172a;
    }
    .filter-control:focus,
    .filter-control-select:focus {
        border-color: #2563eb;
        background: #ffffff;
    }

    /* 4 Stat Cards */
    .report-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    @media (max-width: 1100px) {
        .report-stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .report-stat-grid {
            grid-template-columns: 1fr;
        }
    }

    .report-stat-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
    }

    .report-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #ecfdf5; color: #10b981; }
    .icon-yellow { background: #fffbeb; color: #f59e0b; }
    .icon-red { background: #fef2f2; color: #ef4444; }

    .report-stat-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
    }

    .report-stat-value {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
    }

    .report-stat-sub {
        font-size: 11.5px;
        color: #94a3b8;
    }

    .report-stat-badge-trend {
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        width: fit-content;
    }

    .trend-green { background: #f0fdf4; color: #15803d; }
    .trend-gray { background: #f8fafc; color: #64748b; }

    /* Middle Layout */
    .report-middle-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    @media (max-width: 1024px) {
        .report-middle-grid {
            grid-template-columns: 1fr;
        }
    }

    .report-box-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 22px 24px;
    }

    .report-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .report-box-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .chart-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
    }

    .custom-admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-admin-table th {
        color: #0f172a;
        font-size: 12.5px;
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        text-align: left;
    }

    .custom-admin-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
        font-size: 13px;
    }

    .badge-order-pill {
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    .badge-pill-dikonfirmasi { background: #f0fdf4; color: #15803d; }
    .badge-pill-menunggu { background: #eff6ff; color: #2563eb; }
    .badge-pill-selesai { background: #eef2ff; color: #4338ca; }
    .badge-pill-dibatalkan { background: #fef2f2; color: #b91c1c; }
</style>

<!-- Chart.js Scripts for Donut and Area Charts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Dynamic Donut Chart (Okupansi Kost)
    const donutCtx = document.getElementById('kostDonutChart').getContext('2d');
    const availableVal = {{ (int) $availableKostsCount }};
    const occupiedVal = {{ (int) $occupiedKostsCount }};
    const totalVal = availableVal + occupiedVal || 1;

    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Terisi'],
            datasets: [{
                data: [availableVal, occupiedVal],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 0,
                cutout: '76%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const val = context.raw || 0;
                            const pct = Math.round((val / totalVal) * 100);
                            return ` ${context.label}: ${val} unit (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    // 2. Dynamic Revenue Line Chart
    const revCtx = document.getElementById('revenueReportChart').getContext('2d');
    const revGradient = revCtx.createLinearGradient(0, 0, 0, 150);
    revGradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
    revGradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

    const chartLabels = {!! json_encode($chartLabels) !!};
    const chartData = {!! json_encode($chartRevenues) !!};
    const maxVal = Math.max(...chartData, 500000) * 1.2;

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartData,
                borderColor: '#2563eb',
                borderWidth: 2.5,
                tension: 0.35,
                fill: true,
                backgroundColor: revGradient,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' Pendapatan: Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false }
                },
                y: {
                    min: 0,
                    suggestedMax: maxVal,
                    ticks: {
                        callback: function(v) {
                            if (v >= 1000000) return (v / 1000000).toFixed(1) + 'M';
                            if (v >= 1000) return (v / 1000) + 'K';
                            return v;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection
