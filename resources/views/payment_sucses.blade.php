@extends('layouts.app')

@section('title', 'Pembayaran Berhasil & E-Receipt - KostiN')

@section('content')
<div class="page" style="padding-top: 24px; padding-bottom: 60px;">
    <!-- Top Success Banner -->
    <div style="text-align: center; max-width: 600px; margin: 0 auto 32px;">
        <div style="width: 76px; height: 76px; border-radius: 50%; background: #dcfce7; color: #15803d; font-size: 38px; display: grid; place-items: center; margin: 0 auto 16px; border: 4px solid #bbf7d0; box-shadow: 0 10px 25px -5px rgba(22, 163, 74, 0.3);">
            ✓
        </div>
        <h1 style="font-size: 26px; font-weight: 800; color: var(--secondary); margin-bottom: 6px; letter-spacing: -0.02em;">
            Pembayaran Berhasil!
        </h1>
        <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 12px;">
            Pemesanan kamar kost Anda telah terkonfirmasi secara resmi dan tercatat di sistem KostiN.
        </p>
        <div style="display: inline-block; background: var(--primary-light); color: var(--primary); font-size: 20px; font-weight: 900; padding: 6px 20px; border-radius: var(--radius-full);">
            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
        </div>
    </div>

    <!-- Official Printable E-Receipt Card (Mirip Screenshot) -->
    <div class="ereceipt-wrapper" id="eReceiptArea">
        <div class="ereceipt-header">
            <div>
                <img src="{{ asset('logo/logo.jpeg') }}" alt="KostiN Logo" class="ereceipt-brand-img">
                <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">Platform Sewa Kost Modern #1 Indonesia</div>
            </div>
            <div class="ereceipt-title-badge">
                <div class="ereceipt-title-text">E-RECEIPT RESMI</div>
                <div class="ereceipt-status-pill">
                    <span>✓</span>
                    <span>LUNAS / VERIFIED</span>
                </div>
            </div>
        </div>

        <div class="ereceipt-grid-info">
            <div class="ereceipt-info-block">
                <div class="ereceipt-info-label">Data Penyewa</div>
                <div class="ereceipt-info-value">{{ $booking->user->name ?? auth()->user()->name }}</div>
                <div class="ereceipt-info-sub">✉️ {{ $booking->user->email ?? auth()->user()->email }}</div>
                @if(!empty($booking->user->phone ?? auth()->user()->phone))
                    <div class="ereceipt-info-sub">📱 {{ $booking->user->phone ?? auth()->user()->phone }}</div>
                @endif
            </div>

            <div class="ereceipt-info-block">
                <div class="ereceipt-info-label">Nomor Booking & Transaksi</div>
                <div class="ereceipt-info-value" style="font-family: monospace; color: var(--primary);">#BST-{{ date('Ymd') }}-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                <div class="ereceipt-info-sub">Tanggal Bayar: {{ date('d F Y, H:i') }} WIB</div>
                <div class="ereceipt-info-sub">Metode: {{ $booking->payment->payment_method ?? 'Transfer Virtual Account' }}</div>
            </div>
        </div>

        <div class="ereceipt-grid-info" style="margin-top: -12px;">
            <div class="ereceipt-info-block">
                <div class="ereceipt-info-label">Properti Kost</div>
                <div class="ereceipt-info-value">{{ $booking->kost->name }}</div>
                <div class="ereceipt-info-sub">📍 {{ $booking->kost->address }}</div>
                <div class="ereceipt-info-sub">Tipe: Kost {{ $booking->kost->type }}</div>
            </div>

            <div class="ereceipt-info-block">
                <div class="ereceipt-info-label">Periode Sewa</div>
                <div class="ereceipt-info-value">{{ $booking->duration_months }} Bulan</div>
                <div class="ereceipt-info-sub">Mulai Masuk: <strong>{{ date('d M Y', strtotime($booking->start_date)) }}</strong></div>
                <div class="ereceipt-info-sub">Selesai: {{ date('d M Y', strtotime($booking->start_date . " + {$booking->duration_months} months")) }}</div>
            </div>
        </div>

        <!-- Itemized Table -->
        <table class="ereceipt-table">
            <thead>
                <tr>
                    <th>Deskripsi Pembayaran</th>
                    <th style="text-align: center;">Durasi</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Sewa Kamar Kost ({{ $booking->kost->name }})</strong>
                        <div style="font-size: 12px; color: var(--text-muted);">Termasuk fasilitas kamar, listrik, dan WiFi</div>
                    </td>
                    <td style="text-align: center;">{{ $booking->duration_months }} Bulan</td>
                    <td style="text-align: right; font-weight: 600;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>
                        <strong>Biaya Layanan & Perlindungan KostiN</strong>
                        <div style="font-size: 12px; color: var(--accent);">Promo Bebas Biaya Layanan</div>
                    </td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: right; color: var(--accent); font-weight: 700;">Rp 0</td>
                </tr>
                <tr class="ereceipt-total-row">
                    <td colspan="2">TOTAL DIBAYAR</td>
                    <td style="text-align: right;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Security Stamp / Footer Note -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 18px; border-top: 1px dashed var(--border-light); font-size: 11.5px; color: var(--text-subtle);">
            <div>
                🔒 Dokumen kwitansi digital ini sah dan diterbitkan secara otomatis oleh sistem KostiN Indonesia.
            </div>
            <div style="font-weight: 700; color: var(--text-muted);">
                KostiN Verified Payment
            </div>
        </div>
    </div>

    <!-- Action Buttons Below -->
    <div class="ereceipt-actions">
        <button type="button" class="btn btn-outline" onclick="window.print();" style="display: flex; align-items: center; gap: 8px;">
            <span>🖨️</span>
            <span>Cetak / Simpan E-Receipt</span>
        </button>
        <a href="{{ route('user.bookings') }}" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
            <span>📂</span>
            <span>Lihat Booking Saya</span>
        </a>
        <a href="{{ route('home') }}" class="btn btn-outline">
            Beranda
        </a>
    </div>
</div>
@endsection
