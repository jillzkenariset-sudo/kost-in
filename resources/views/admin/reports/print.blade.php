<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi KostiN - {{ $startDate }} s/d {{ $endDate }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            background: #ffffff;
            margin: 0;
            padding: 30px;
            font-size: 13px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: #2563eb;
        }

        .report-title {
            font-size: 18px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .summary-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
        }

        .summary-label {
            font-size: 11px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
        }

        .summary-val {
            font-size: 18px;
            font-weight: 800;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 800;
            text-align: left;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            font-size: 11.5px;
            text-transform: uppercase;
        }

        td {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            background: #ffffff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-print {
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()" style="background:#e2e8f0; border:none; padding:8px 14px; border-radius:6px; font-weight:700; cursor:pointer;">Tutup</button>
    </div>

    <div class="header">
        <div>
            <div class="brand-title">KostiN</div>
            <div style="font-size: 12px; color: #64748b;">Platform Sewa & Manajemen Kost Terpercaya</div>
        </div>
        <div style="text-align: right;">
            <div class="report-title">LAPORAN TRANSAKSI & PENDAPATAN</div>
            <div style="font-size: 12px; color: #64748b;">
                Periode: {{ date('d F Y', strtotime($startDate)) }} s/d {{ date('d F Y', strtotime($endDate)) }}
            </div>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">
                Dicetak pada: {{ date('d/m/Y H:i') }} WIB oleh Administrator
            </div>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <div class="summary-label">Total Transaksi</div>
            <div class="summary-val">{{ $bookings->count() }} Pesanan</div>
        </div>
        <div class="summary-box">
            <div class="summary-label">Pesanan Berhasil</div>
            <div class="summary-val" style="color: #15803d;">
                {{ $bookings->whereIn('status', ['confirmed', 'completed'])->count() }}
            </div>
        </div>
        <div class="summary-box">
            <div class="summary-label">Menunggu / Batal</div>
            <div class="summary-val" style="color: #b45309;">
                {{ $bookings->whereIn('status', ['pending', 'cancelled', 'rejected'])->count() }}
            </div>
        </div>
        <div class="summary-box" style="background: #f0fdf4; border-color: #86efac;">
            <div class="summary-label" style="color: #166534;">Total Pendapatan</div>
            <div class="summary-val" style="color: #15803d; font-size: 16px;">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>ID Booking</th>
                <th>Tgl Pesan</th>
                <th>Nama Penyewa</th>
                <th>Unit Kost</th>
                <th>Durasi</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Metode Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $idx => $b)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td><strong>#BK-{{ str_pad($b->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                    <td>{{ $b->created_at->format('d/m/Y') }}</td>
                    <td>{{ $b->user->name ?? '-' }}</td>
                    <td>{{ $b->kost->name ?? '-' }}</td>
                    <td>{{ $b->duration_months }} Bln</td>
                    <td style="font-weight: 700;">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($b->status) }}</td>
                    <td>{{ $b->payment->payment_method ?? 'Belum Lunas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #64748b; padding: 20px;">
                        Tidak ada data transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="display: flex; justify-content: flex-end; margin-top: 40px;">
        <div style="text-align: center; width: 220px;">
            <div style="font-size: 12px; color: #64748b; margin-bottom: 50px;">
                Penanggung Jawab,
            </div>
            <div style="font-weight: 800; text-decoration: underline;">{{ auth()->user()->name }}</div>
            <div style="font-size: 11px; color: #64748b;">Administrator KostiN</div>
        </div>
    </div>
</body>
</html>
