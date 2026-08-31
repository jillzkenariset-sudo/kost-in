@extends('admin.layout')

@section('title', 'Detail & Verifikasi Booking #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT))
@section('breadcrumb', 'Detail Booking')

@section('content')
<!-- Header Area -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Detail & Verifikasi Pengajuan Booking
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0; font-family: monospace;">
            #BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }} • Diajukan pada {{ $booking->created_at->format('d M Y, H:i') }} WIB
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.chat.index', $booking->user_id) }}" class="btn-back-link" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            <span>Chat Pemesan</span>
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="btn-back-link">
            <span>← Kembali ke Daftar</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@php
    $u = $booking->user;
    $k = $booking->kost;
    $userGender = $u->gender ?? null;
    $kostType = strtolower($k->type ?? 'campur');
@endphp

<!-- Verification Banner (Gender & Criteria Check) -->
<div class="detail-section-card" style="border-left: 5px solid {{ ($kostType === 'putri' && $userGender === 'Laki-laki') || ($kostType === 'putra' && $userGender === 'Perempuan') ? '#ef4444' : '#22c55e' }};">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 10px;">
        <h2 class="detail-card-heading" style="margin: 0; display: flex; align-items: center; gap: 8px;">
            <span>Hasil Pemeriksaan Kriteria Penghuni (KTP vs Tipe Kost)</span>
        </h2>
        <span style="font-size: 12px; font-weight: 700; color: #64748b;">Verifikasi Sistem</span>
    </div>

    @if($kostType === 'putri')
        @if($userGender === 'Perempuan')
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 12px 16px; color: #065f46; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <div>
                    <strong>Kriteria Sesuai: Kost Khusus Putri & Data Pemesan Perempuan</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Pemesan {{ $u->name }} terdaftar berjenis kelamin <strong>Perempuan</strong> sesuai kriteria kost. Anda dapat menyetujui (ACC) booking ini.</div>
                </div>
            </div>
        @elseif($userGender === 'Laki-laki')
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 16px; color: #991b1b; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <div>
                    <strong style="color: #b91c1c;">PERINGATAN: Kriteria Tidak Sesuai (Kost Putri tapi Pemesan Laki-laki)</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Kost ini berlabel <strong>Khusus Putri</strong>, namun data pemesan terdaftar berjenis kelamin <strong>Laki-laki</strong>. Disarankan untuk menolak booking ini.</div>
                </div>
            </div>
        @else
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; color: #1e40af; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                <div>
                    <strong>Kost Khusus Putri</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Pemesan belum melengkapi jenis kelamin di profil. Pastikan pemesan adalah calon penghuni putri.</div>
                </div>
            </div>
        @endif
    @elseif($kostType === 'putra')
        @if($userGender === 'Laki-laki')
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 12px 16px; color: #065f46; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <div>
                    <strong>Kriteria Sesuai: Kost Khusus Putra & Data Pemesan Laki-laki</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Pemesan {{ $u->name }} terdaftar berjenis kelamin <strong>Laki-laki</strong> sesuai kriteria kost. Anda dapat menyetujui (ACC) booking ini.</div>
                </div>
            </div>
        @elseif($userGender === 'Perempuan')
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 16px; color: #991b1b; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <div>
                    <strong style="color: #b91c1c;">PERINGATAN: Kriteria Tidak Sesuai (Kost Putra tapi Pemesan Perempuan)</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Kost ini berlabel <strong>Khusus Putra</strong>, namun data pemesan terdaftar berjenis kelamin <strong>Perempuan</strong>. Disarankan untuk menolak booking ini.</div>
                </div>
            </div>
        @else
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; color: #1e40af; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                <div>
                    <strong>Kost Khusus Putra</strong>
                    <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Pemesan belum melengkapi jenis kelamin di profil. Pastikan pemesan adalah calon penghuni putra.</div>
                </div>
            </div>
        @endif
    @else
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; color: #1e40af; font-size: 13.5px; display: flex; align-items: center; gap: 12px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
            <div>
                <strong>Kost Campur (Terbuka untuk Putra & Putri)</strong>
                <div style="font-size: 12.5px; opacity: 0.9; margin-top: 2px;">Hunian ini menerima penyewa putra maupun putri dengan tata tertib yang berlaku.</div>
            </div>
        </div>
    @endif
</div>

<!-- Card 1: Informasi Booking -->
<div class="detail-section-card">
    <h2 class="detail-card-heading">Informasi Booking & Status</h2>

    <div class="info-grid-2col">
        <div class="info-row">
            <span class="info-label">ID Booking</span>
            <span class="info-dots">:</span>
            <strong class="info-val font-mono">#BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Tanggal Masuk (Check-in)</span>
            <span class="info-dots">:</span>
            <strong class="info-val">{{ date('d F Y', strtotime($booking->start_date)) }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Tanggal Pengajuan</span>
            <span class="info-dots">:</span>
            <span class="info-val">{{ $booking->created_at->format('d M Y, H:i') }} WIB</span>
        </div>

        <div class="info-row">
            <span class="info-label">Durasi Sewa</span>
            <span class="info-dots">:</span>
            <strong class="info-val">{{ $booking->duration_months }} Bulan</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Status Booking</span>
            <span class="info-dots">:</span>
            <span class="info-val">
                @php
                    $stBadgeClass = match($booking->status) {
                        'confirmed' => 'badge-pill-dikonfirmasi',
                        'completed' => 'badge-pill-selesai',
                        'rejected' => 'badge-pill-dibatalkan',
                        'cancelled' => 'badge-pill-dibatalkan',
                        default => 'badge-pill-menunggu',
                    };
                    $stBadgeText = match($booking->status) {
                        'confirmed' => '✓ Disetujui (Menunggu Pembayaran User)',
                        'completed' => '🏁 Selesai (Lunas & Aktif Sewa)',
                        'rejected' => '✕ Ditolak Pengelola',
                        'cancelled' => '✕ Dibatalkan',
                        default => '⏳ Menunggu Verifikasi Pengelola (Pending)',
                    };
                @endphp
                <span class="badge-order-pill {{ $stBadgeClass }}">
                    {{ $stBadgeText }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Estimasi Tanggal Selesai</span>
            <span class="info-dots">:</span>
            <span class="info-val">{{ date('d F Y', strtotime($booking->start_date . " +{$booking->duration_months} month")) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-dots">:</span>
            <span class="info-val">{{ $booking->payment->payment_method ?? 'Belum Dibayar (Menunggu ACC)' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Total Biaya Sewa</span>
            <span class="info-dots">:</span>
            <strong class="info-val" style="color: #2563eb; font-size: 16px;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

<!-- Card: Bukti Pembayaran & Verifikasi Transfer -->
<div class="detail-section-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
        <h2 class="detail-card-heading" style="margin: 0;">Bukti Pembayaran & Resi Transfer</h2>
        @if($booking->payment && $booking->payment->status === 'success')
            <span style="background: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                ✓ Pembayaran Terverifikasi (Lunas)
            </span>
        @elseif($booking->payment)
            <span style="background: #eff6ff; color: #2563eb; font-size: 11.5px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                Menunggu Verifikasi
            </span>
        @else
            <span style="background: #f8fafc; color: #64748b; font-size: 11.5px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; border: 1px solid #e2e8f0;">
                Belum Dibayar
            </span>
        @endif
    </div>

    @if($booking->payment && $booking->payment->proof_image)
        <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
            @php
                $isPdf = str_ends_with(strtolower($booking->payment->proof_image), '.pdf');
            @endphp

            @if($isPdf)
                <div style="width: 100px; height: 100px; background: #fee2e2; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #b91c1c; border: 1px solid #fca5a5;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <span style="font-size: 12px; font-weight: 900; margin-top: 4px;">PDF FILE</span>
                </div>
            @else
                <div style="position: relative; width: 110px; height: 110px; border-radius: 12px; overflow: hidden; border: 1.5px solid #cbd5e1; background: #ffffff; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.06);" onclick="openProofZoomModal('{{ $booking->payment->proof_image_url }}')" title="Klik untuk memperbesar bukti pembayaran">
                    <img src="{{ $booking->payment->proof_image_url }}" alt="Bukti Transfer" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endif

            <div style="flex: 1; min-width: 240px;">
                <div style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                    Berkas Bukti Transfer Terlampir
                </div>
                <div style="font-size: 12.5px; color: #64748b; line-height: 1.7;">
                    <div>Metode: <strong>{{ $booking->payment->payment_method ?? 'Transfer' }}</strong></div>
                    <div>Nominal Bayar: <strong style="color: #16a34a;">Rp {{ number_format($booking->payment->amount ?? $booking->total_price, 0, ',', '.') }}</strong></div>
                    <div>Waktu Bayar: <strong>{{ $booking->payment->paid_at ? date('d M Y, H:i', strtotime($booking->payment->paid_at)) : '-' }} WIB</strong></div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 12px; flex-wrap: wrap;">
                    @if(!$isPdf)
                        <button type="button" onclick="openProofZoomModal('{{ $booking->payment->proof_image_url }}')" class="btn-outline-pill" style="font-size: 12px; padding: 6px 14px; background: #ffffff; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
                            <span>Perbesar Foto Bukti</span>
                        </button>
                    @endif
                    <a href="{{ $booking->payment->proof_image_url }}" download target="_blank" class="btn-outline-pill" style="font-size: 12px; padding: 6px 14px; background: #ffffff; text-decoration: none; color: #2563eb; border-color: #bfdbfe; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        <span>Unduh Berkas Bukti</span>
                    </a>
                </div>
            </div>
        </div>
    @elseif($booking->payment)
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 14px 18px; color: #1e40af; font-size: 13px; display: flex; align-items: center; gap: 12px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
            <div>
                <strong>Pembayaran Instant Terverifikasi</strong>
                <div style="font-size: 12px; opacity: 0.9; margin-top: 2px;">
                    Metode: <strong>{{ $booking->payment->payment_method ?? 'QRIS / Virtual Account' }}</strong> • Total: <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong> (Tanpa berkas manual).
                </div>
            </div>
        </div>
    @else
        <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 16px; text-align: center; color: #64748b; font-size: 13px;">
            Belum ada pembayaran yang diselesaikan oleh penyewa untuk pesanan ini.
        </div>
    @endif
</div>

<!-- Card 2: Informasi Penyewa (Lengkap dengan Biodata KTP) -->
<div class="detail-section-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
        <h2 class="detail-card-heading" style="margin: 0;">Informasi Biodata KTP Pemesan</h2>
        <a href="{{ route('admin.users.show', $u->id) }}" class="btn-outline-pill" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span>Detail Akun User</span>
        </a>
    </div>

    <!-- User Header Mini Box with Avatar -->
    <div style="display: flex; align-items: center; gap: 14px; background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 18px;">
        <div style="width: 52px; height: 52px; border-radius: 50%; overflow: hidden; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; flex-shrink: 0; border: 2px solid #ffffff; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            @if($u->avatar_url)
                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                {{ strtoupper(substr($u->name, 0, 2)) }}
            @endif
        </div>
        <div>
            <div style="font-size: 15px; font-weight: 800; color: #0f172a;">{{ $u->name }}</div>
            <div style="font-size: 12px; color: #64748b;">{{ $u->email }} • {{ $u->phone ?? 'No WhatsApp belum diisi' }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <div class="info-row">
                <span class="info-label">Nama Lengkap</span>
                <span class="info-dots">:</span>
                <strong class="info-val">{{ $u->name }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">NIK KTP</span>
                <span class="info-dots">:</span>
                <strong class="info-val font-mono">{{ $u->nik ?? '-' }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">Jenis Kelamin</span>
                <span class="info-dots">:</span>
                <strong class="info-val">
                    @if($u->gender)
                        <span style="background: {{ $u->gender === 'Perempuan' ? '#fdf2f8' : '#eff6ff' }}; color: {{ $u->gender === 'Perempuan' ? '#db2777' : '#2563eb' }}; padding: 3px 10px; border-radius: 6px; font-weight: 800;">
                            {{ $u->gender }}
                        </span>
                    @else
                        <span style="color: #ef4444;">- Belum diisi</span>
                    @endif
                </strong>
            </div>
            <div class="info-row">
                <span class="info-label">Tempat, Tgl Lahir</span>
                <span class="info-dots">:</span>
                <span class="info-val">{{ $u->birth_place ?? '-' }}{{ $u->birth_date ? ', ' . date('d M Y', strtotime($u->birth_date)) : '' }}</span>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 10px;">
            <div class="info-row">
                <span class="info-label">Pekerjaan</span>
                <span class="info-dots">:</span>
                <span class="info-val">{{ $u->occupation ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat KTP</span>
                <span class="info-dots">:</span>
                <span class="info-val">{{ $u->address ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. WhatsApp / HP</span>
                <span class="info-dots">:</span>
                <strong class="info-val font-mono">{{ $u->phone ?? '-' }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">Email Akun</span>
                <span class="info-dots">:</span>
                <span class="info-val">{{ $u->email }}</span>
            </div>
        </div>

        @if($u->ktp_image)
            <div style="grid-column: 1 / -1; margin-top: 10px; padding-top: 12px; border-top: 1px dashed #e2e8f0; display: flex; align-items: center; gap: 16px;">
                <span class="info-label" style="font-weight: 700; width: 170px;">Foto KTP Fisik</span>
                <span class="info-dots">:</span>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <img src="{{ $u->ktp_image_url }}" alt="Foto KTP" style="max-height: 90px; max-width: 140px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer; object-fit: contain; background: #f8fafc;" onclick="window.open('{{ $u->ktp_image_url }}', '_blank')" title="Klik untuk lihat foto KTP ukuran penuh">
                    <a href="{{ $u->ktp_image_url }}" target="_blank" class="btn-outline-pill" style="font-size: 11.5px; padding: 4px 10px;">Buka Foto KTP Asli ↗</a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Card 3: Informasi Kost -->
<div class="detail-section-card">
    <h2 class="detail-card-heading">Informasi Hunian Kost</h2>

    <div style="display: grid; grid-template-columns: auto 1fr 1fr; gap: 24px; align-items: center;">
        <img src="{{ $k->photo_url ?? asset('gambarkossementara/kos1.jpg') }}" alt="Kost" 
             style="width: 100px; height: 100px; border-radius: 14px; object-fit: cover;">

        <div>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a;">{{ $k->name }}</div>
            <div style="font-size: 13px; color: #64748b; margin: 4px 0 8px;">
                <span>📍 {{ $k->address }}</span>
            </div>
            <span style="background: {{ $kostType === 'putri' ? '#fdf2f8' : ($kostType === 'putra' ? '#eff6ff' : '#f0fdf4') }}; color: {{ $kostType === 'putri' ? '#db2777' : ($kostType === 'putra' ? '#2563eb' : '#16a34a') }}; padding: 3px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 800;">
                Tipe: {{ $k->type ?? 'Campur' }}
            </span>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            <div class="info-row">
                <span class="info-label">Harga / Bulan</span>
                <span class="info-dots">:</span>
                <strong class="info-val">Rp {{ number_format($k->price, 0, ',', '.') }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">Kategori</span>
                <span class="info-dots">:</span>
                <span class="info-val">{{ $k->category->name ?? 'Standard' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Clean Action Bar: Clear & Distinct Actions -->
<div class="detail-section-card" style="background: #ffffff; border: 1px solid #e2e8f0;">
    <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 14px;">
        Keputusan Pengelola:
    </h3>

    @if($booking->status === 'pending')
        <!-- Status PENDING: Hanya 2 tombol jelas (ACC Hijau / Tolak Merah) -->
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div>
                <span style="font-size: 13px; color: #475569; display: block; font-weight: 600;">Pengajuan sewa ini menunggu keputusan Anda:</span>
                <span style="font-size: 12px; color: #94a3b8;">Jika disetujui, pemesan dapat langsung melakukan pembayaran di halaman 'Booking Saya'.</span>
            </div>

            <div style="display: flex; gap: 12px;">
                <!-- Tombol Tolak -->
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan sewa ini?');" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn-clean-reject">
                        <span>✕</span>
                        <span>Tolak Booking</span>
                    </button>
                </form>

                <!-- Tombol Setujui (ACC) -->
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn-clean-acc">
                        <span>✓</span>
                        <span>Setujui (ACC) Booking</span>
                    </button>
                </form>
            </div>
        </div>

    @elseif($booking->status === 'confirmed')
        <!-- Status CONFIRMED: Menunggu pembayaran user atau tandai selesai -->
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                    ✓ TELAH DI-ACC
                </span>
                <span style="font-size: 13px; color: #475569;">Menunggu penyewa menyelesaikan pembayaran di portal pengguna.</span>
            </div>

            <div style="display: flex; gap: 10px;">
                <!-- Batalkan ACC -->
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" onsubmit="return confirm('Batalkan persetujuan booking ini?');" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-clean-reject" style="background: #f8fafc; color: #64748b; border-color: #cbd5e1;">
                        <span>✕ Batalkan</span>
                    </button>
                </form>

                <!-- Tandai Selesai / Lunas Manual -->
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn-clean-acc" style="background: #2563eb;">
                        <span>🏁 Tandai Lunas & Selesai</span>
                    </button>
                </form>
            </div>
        </div>

    @elseif($booking->status === 'completed')
        <!-- Status COMPLETED: Lunas -->
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="background: #e0e7ff; color: #4338ca; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                    🏁 SELESAI & LUNAS
                </span>
                <span style="font-size: 13px; color: #475569;">Pembayaran telah diverifikasi dan penyewa aktif menempati kamar.</span>
            </div>

            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi yang sudah selesai ini?');" style="margin: 0;">
                @csrf
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" class="btn-clean-reject" style="font-size: 12px; padding: 8px 14px;">
                    <span>✕ Batalkan Sewa</span>
                </button>
            </form>
        </div>

    @elseif($booking->status === 'rejected' || $booking->status === 'cancelled')
        <!-- Status REJECTED / CANCELLED -->
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="background: #fee2e2; color: #b91c1c; font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">
                    ✕ {{ strtoupper($booking->status) }}
                </span>
                <span style="font-size: 13px; color: #64748b;">Pengajuan sewa ini berstatus ditolak / dibatalkan.</span>
            </div>

            <!-- Opsi Pulihkan Booking ke Pending -->
            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" style="margin: 0;">
                @csrf
                <input type="hidden" name="status" value="pending">
                <button type="submit" class="btn-clean-acc" style="background: #475569; font-size: 12.5px; padding: 8px 16px;">
                    <span>🔄 Pulihkan ke Status Pending</span>
                </button>
            </form>
        </div>
    @endif
</div>

<style>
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
        transition: all 0.2s ease;
    }

    .btn-back-link:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .detail-section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .detail-card-heading {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
    }

    .info-grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
    }

    .info-row {
        display: flex;
        align-items: baseline;
        font-size: 13.5px;
    }

    .info-label {
        width: 170px;
        color: #64748b;
        flex-shrink: 0;
    }

    .info-dots {
        margin-right: 12px;
        color: #94a3b8;
    }

    .info-val {
        color: #0f172a;
    }

    .font-mono {
        font-family: monospace;
    }

    .badge-order-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 800;
    }

    .badge-pill-menunggu {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-pill-dikonfirmasi {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-pill-selesai {
        background: #e0e7ff;
        color: #4338ca;
    }

    .badge-pill-dibatalkan {
        background: #fee2e2;
        color: #b91c1c;
    }

    .btn-outline-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        color: #334155;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
    }

    /* Clean Distinct Buttons */
    .btn-clean-acc {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #16a34a;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 2px 8px rgba(22, 163, 74, 0.25);
    }

    .btn-clean-acc:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    .btn-clean-reject {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-clean-reject:hover {
        background: #fee2e2;
    }

    @media (max-width: 768px) {
        .info-grid-2col {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Proof Zoom Lightbox Modal -->
<div id="proofZoomModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(6px); z-index: 10000; place-items: center; padding: 20px;" onclick="closeProofZoomModal()">
    <div style="background: #ffffff; border-radius: 20px; max-width: 600px; width: 100%; padding: 20px; box-shadow: 0 25px 60px rgba(0,0,0,0.4);" onclick="event.stopPropagation()">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Bukti Pembayaran / Slip Transfer</h4>
            <button type="button" onclick="closeProofZoomModal()" style="background: none; border: none; font-size: 18px; cursor: pointer; color: #64748b;">✕</button>
        </div>
        <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; max-height: 70vh; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0;">
            <img id="proofZoomImg" src="" alt="Bukti Transfer Penuh" style="max-width: 100%; max-height: 65vh; object-fit: contain; display: block;">
        </div>
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 14px;">
            <a id="proofZoomDownloadLink" href="" download class="btn-action-primary" style="font-size: 12px; padding: 8px 16px; text-decoration: none;">
                📥 Unduh Gambar
            </a>
            <button type="button" onclick="closeProofZoomModal()" class="btn-cancel" style="padding: 8px 16px; font-size: 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openProofZoomModal(imgUrl) {
    const modal = document.getElementById('proofZoomModal');
    const img = document.getElementById('proofZoomImg');
    const download = document.getElementById('proofZoomDownloadLink');
    if (modal && img) {
        img.src = imgUrl;
        if (download) download.href = imgUrl;
        modal.style.display = 'grid';
    }
}

function closeProofZoomModal() {
    const modal = document.getElementById('proofZoomModal');
    if (modal) modal.style.display = 'none';
}
</script>
@endsection
