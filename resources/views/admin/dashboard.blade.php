@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
<!-- Welcome Header (Matching Screenshot) -->
<div class="dash-welcome-wrap" style="margin-bottom: 24px;">
    <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
        Selamat datang, {{ auth()->user()->name ?? 'Admin' }}!
    </h1>
    <p style="font-size: 14px; color: #64748b; margin: 0;">
        Berikut ringkasan data pada aplikasi KostiN.
    </p>
</div>

<!-- 4 Stat Cards Grid (Matching Screenshot Exact Colors & Structure) -->
<div class="stat-cards-grid">
    <!-- 1. Jumlah Kost -->
    <div class="stat-card-item">
        <div class="stat-card-icon-box icon-blue">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <div class="stat-card-details">
            <span class="stat-card-label">Jumlah Kost</span>
            <div class="stat-card-value text-blue">{{ $totalKost }}</div>
            <span class="stat-card-sub">Total kost terdaftar</span>
        </div>
    </div>

    <!-- 2. Jumlah User -->
    <div class="stat-card-item">
        <div class="stat-card-icon-box icon-green">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="stat-card-details">
            <span class="stat-card-label">Jumlah User</span>
            <div class="stat-card-value text-green">{{ $totalUser }}</div>
            <span class="stat-card-sub">Total pengguna</span>
        </div>
    </div>

    <!-- 3. Total Pesanan -->
    <div class="stat-card-item">
        <div class="stat-card-icon-box icon-yellow">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <line x1="10" y1="9" x2="8" y2="9"/>
            </svg>
        </div>
        <div class="stat-card-details">
            <span class="stat-card-label">Total Pesanan</span>
            <div class="stat-card-value text-yellow">{{ $totalBooking }}</div>
            <span class="stat-card-sub">Total pesanan masuk</span>
        </div>
    </div>

    <!-- 4. Pendapatan -->
    <div class="stat-card-item">
        <div class="stat-card-icon-box icon-purple">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/>
                <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>
            </svg>
        </div>
        <div class="stat-card-details">
            <span class="stat-card-label">Pendapatan</span>
            <div class="stat-card-value text-purple" style="font-size: 21px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <span class="stat-card-sub">Total pendapatan</span>
        </div>
    </div>
</div>

<!-- Main Section: 2 Columns (Left: Chart, Right: Status & Quick Actions) -->
<div class="dash-middle-grid">
    <!-- Chart Card: Grafik Pesanan (6 Bulan Terakhir) -->
    <div class="chart-card-box">
        <div class="chart-header">
            <h2 class="chart-title">Grafik Pesanan (6 Bulan Terakhir)</h2>
            <div class="chart-filter-pill">
                <span>6 Bulan</span>
                <span style="font-size: 11px;">▼</span>
            </div>
        </div>

        <div style="position: relative; height: 260px; width: 100%;">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>

    <!-- Right Side: Order Status Breakdown & Quick Actions -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <!-- Status Breakdown Card -->
        <div class="status-summary-card">
            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 14px;">Status Pesanan</h3>
            
            <div class="status-pill-list">
                <div class="status-mini-item" style="background: #fffbeb;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #b45309;">Menunggu Bayar</div>
                        <div style="font-size: 11px; color: #92400e;">Perlu tindak lanjut / verifikasi</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #b45309;">{{ $pendingBooking }}</div>
                </div>

                <div class="status-mini-item" style="background: #f0fdf4;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #15803d;">Dikonfirmasi / Aktif</div>
                        <div style="font-size: 11px; color: #166534;">Kamar sedang dihuni</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #15803d;">{{ $confirmedBooking }}</div>
                </div>

                <div class="status-mini-item" style="background: #eef2ff;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #4338ca;">Selesai Sewa</div>
                        <div style="font-size: 11px; color: #3730a3;">Masa sewa telah selesai</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #4338ca;">{{ $completedBooking }}</div>
                </div>

                <div class="status-mini-item" style="background: #fef2f2;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #b91c1c;">Dibatalkan</div>
                        <div style="font-size: 11px; color: #991b1b;">Pesanan batal / expire</div>
                    </div>
                    <div style="font-size: 18px; font-weight: 800; color: #b91c1c;">{{ $cancelledBooking }}</div>
                </div>
            </div>
        </div>

        <!-- Quick Shortcut Actions -->
        <div class="quick-action-box">
            <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                </svg>
                <span>Aksi Cepat</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <a href="{{ route('admin.kosts.create') }}" class="quick-btn-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Tambah Kost</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="quick-btn-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <span>Cek Pesanan</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="quick-btn-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                    </svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="quick-btn-item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6" y1="20" x2="6" y2="14"/>
                    </svg>
                    <span>Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section: Pesanan Terbaru (Matching Screenshot List Design) -->
<div class="recent-orders-card">
    <div class="recent-orders-header">
        <h2 class="recent-orders-title">Pesanan Terbaru</h2>
        <a href="{{ route('admin.bookings.index') }}" class="recent-orders-link">
            Lihat Semua ({{ $totalBooking }}) →
        </a>
    </div>

    <div class="recent-orders-list">
        @forelse($recentBookings as $b)
            @php
                $stClass = match($b->status) {
                    'confirmed' => 'badge-pill-confirmed',
                    'completed' => 'badge-pill-completed',
                    'cancelled', 'rejected' => 'badge-pill-cancelled',
                    default => 'badge-pill-pending',
                };
                $stLabel = match($b->status) {
                    'confirmed' => 'Dikonfirmasi',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'rejected' => 'Ditolak',
                    default => 'Menunggu',
                };
            @endphp
            <div class="order-row-item">
                <div class="order-user-col">
                    <div class="order-avatar-box">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="order-user-name">{{ $b->user->name ?? 'Penyewa #' . $b->user_id }}</div>
                        <div class="order-kost-name">{{ $b->kost->name ?? 'Kost #' . $b->kost_id }}</div>
                    </div>
                </div>

                <div class="order-date-col">
                    {{ date('d M Y', strtotime($b->created_at ?? $b->start_date)) }}
                </div>

                <div class="order-badge-col">
                    <span class="badge-order-status {{ $stClass }}">
                        {{ $stLabel }}
                    </span>
                    <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn-order-detail" title="Lihat Rincian">
                        →
                    </a>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; color: #94a3b8;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <div style="font-weight: 700; color: #475569;">Belum Ada Pesanan Masuk</div>
                <p style="font-size: 13px; margin-top: 4px;">Pesanan sewa baru dari user akan muncul di sini secara otomatis dari database.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Stat Cards Grid (4 Columns Desktop) */
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    @media (max-width: 1100px) {
        .stat-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .stat-cards-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card-item {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 22px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
    }

    .stat-card-icon-box {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #ecfdf5; color: #10b981; }
    .icon-yellow { background: #fffbeb; color: #f59e0b; }
    .icon-purple { background: #f5f3ff; color: #8b5cf6; }

    .stat-card-details {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .stat-card-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .stat-card-value {
        font-size: 28px;
        font-weight: 900;
        line-height: 1.15;
        letter-spacing: -0.03em;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .text-blue { color: #2563eb; }
    .text-green { color: #10b981; }
    .text-yellow { color: #f59e0b; }
    .text-purple { color: #7c3aed; }

    .stat-card-sub {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }

    /* Middle Layout Grid */
    .dash-middle-grid {
        display: grid;
        grid-template-columns: 1.85fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    @media (max-width: 1024px) {
        .dash-middle-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Chart Box */
    .chart-card-box {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 24px;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .chart-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid rgba(37, 99, 235, 0.2);
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }

    /* Status Summary Card */
    .status-summary-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 20px 22px;
    }

    .status-pill-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .status-mini-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 14px;
        border-radius: 12px;
    }

    /* Quick Action Box */
    .quick-action-box {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 18px 20px;
    }

    .quick-btn-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        border-radius: 10px;
        color: #1e293b;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        text-align: center;
        transition: all 0.2s ease;
        display: block;
    }

    .quick-btn-item:hover {
        background: #eff6ff;
        color: #2563eb;
        border-color: rgba(37, 99, 235, 0.3);
    }

    /* Recent Orders Card */
    .recent-orders-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 24px;
    }

    .recent-orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .recent-orders-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .recent-orders-link {
        font-size: 13px;
        font-weight: 700;
        color: #2563eb;
        text-decoration: none;
    }

    .recent-orders-list {
        display: flex;
        flex-direction: column;
    }

    .order-row-item {
        display: grid;
        grid-template-columns: 2fr 1.2fr 1fr;
        align-items: center;
        padding: 14px 12px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
        border-radius: 12px;
    }

    .order-row-item:hover {
        background: #f8fafc;
    }

    .order-row-item:last-child {
        border-bottom: none;
    }

    .order-user-col {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .order-avatar-box {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .order-user-name {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .order-kost-name {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 1px;
    }

    .order-date-col {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
    }

    .order-badge-col {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .badge-order-status {
        padding: 5px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        text-align: center;
    }

    .badge-pill-pending { background: #fef3c7; color: #b45309; }
    .badge-pill-confirmed { background: #dcfce7; color: #15803d; }
    .badge-pill-completed { background: #e0e7ff; color: #3730a3; }
    .badge-pill-cancelled { background: #fee2e2; color: #b91c1c; }

    .btn-order-detail {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-order-detail:hover {
        background: #2563eb;
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .order-row-item {
            grid-template-columns: 1fr;
            gap: 10px;
            padding: 14px 8px;
        }
        .order-badge-col {
            justify-content: space-between;
        }
    }
</style>

<!-- Chart.js Script Configuration (Smooth Curved Line with Points & Gradient) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('ordersChart').getContext('2d');
    
    // Create Gradient Fill matching screenshot
    const gradient = ctx.createLinearGradient(0, 0, 0, 240);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
    gradient.addColorStop(0.6, 'rgba(37, 99, 235, 0.08)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

    const chartLabels = {!! json_encode($chartMonths ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
    const chartData = {!! json_encode($chartCounts ?? [0, 0, 0, 0, 0, 0]) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Jumlah Pesanan',
                data: chartData,
                borderColor: '#2563eb',
                borderWidth: 3,
                tension: 0.42,
                fill: true,
                backgroundColor: gradient,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2.5,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: '#1d4ed8',
                pointHoverBorderColor: '#ffffff',
                pointHoverBorderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                    bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
                    padding: 10,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.parsed.y + ' Pesanan';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                    ticks: {
                        color: '#64748b',
                        font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' }
                    }
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: 10,
                    grid: {
                        color: 'rgba(226, 232, 240, 0.6)',
                        drawBorder: false,
                        borderDash: [4, 4]
                    },
                    ticks: {
                        precision: 0,
                        color: '#64748b',
                        font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' }
                    }
                }
            }
        }
    });
});
</script>
@endsection
