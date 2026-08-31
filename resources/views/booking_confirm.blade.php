@extends('layouts.app')

@section('title', 'Konfirmasi Booking & Data Diri - ' . $kost->name)

@section('content')
<div class="page" style="padding-top: 24px; padding-bottom: 60px;">
    <!-- Step Indicator Breadcrumb -->
    <div style="max-width: 1080px; margin: 0 auto 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
            <div>
                <a href="{{ route('kost.detail', $kost->id) }}" style="font-size: 13px; color: var(--primary); font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                    <span>←</span>
                    <span>Kembali ke Detail Kost</span>
                </a>
                <h1 style="font-size: 24px; font-weight: 800; color: var(--secondary); margin: 0; letter-spacing: -0.02em;">
                    Konfirmasi Booking & Verifikasi Data Diri
                </h1>
            </div>
            <span style="background: #eff6ff; color: #2563eb; font-size: 12px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; border: 1px solid #bfdbfe;">
                Langkah 2 dari 3: Pengajuan Sewa
            </span>
        </div>

        <!-- Progress Steps -->
        <div class="booking-progress-bar">
            <div class="step-item step-done">
                <span class="step-num">✓</span>
                <span class="step-label">1. Pilih Kost</span>
            </div>
            <div class="step-line active"></div>
            <div class="step-item step-active">
                <span class="step-num">2</span>
                <span class="step-label">2. Konfirmasi & Data KTP</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <span class="step-num">3</span>
                <span class="step-label">3. Verifikasi Pengelola (ACC)</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <span class="step-num">4</span>
                <span class="step-label">4. Pembayaran (QRIS / VA)</span>
            </div>
        </div>
    </div>

    <form action="{{ route('booking.store', $kost->id) }}" method="POST" id="bookingForm">
        @csrf
        <input type="hidden" name="start_date" value="{{ $startDate }}">
        <input type="hidden" name="duration" value="{{ $duration }}">
        <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="BCA Virtual Account">

        <!-- Main 2-Column Layout -->
        <div style="max-width: 1080px; margin: 0 auto; display: grid; grid-template-columns: 1.1fr 1fr; gap: 24px;">
            <!-- Left Column: Detail Kost & Data Diri KTP -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Kost Summary Card -->
                <div class="review-box-card">
                    <h3 class="review-card-title">
                        <span>Detail Kost yang Dipilih</span>
                    </h3>

                    <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border-light);">
                        <img src="{{ $kost->photo_url }}" alt="{{ $kost->name }}" style="width: 100px; height: 90px; border-radius: 12px; object-fit: cover; box-shadow: var(--shadow-sm);">
                        <div>
                            <div style="display: flex; gap: 6px; margin-bottom: 4px;">
                                @php
                                    $typeBadge = match(strtolower($kost->type)) {
                                        'putri' => ['bg' => '#fdf2f8', 'color' => '#db2777', 'border' => '#fbcfe8', 'label' => 'Kost Khusus Putri (Cewek)'],
                                        'putra' => ['bg' => '#eff6ff', 'color' => '#2563eb', 'border' => '#bfdbfe', 'label' => 'Kost Khusus Putra (Cowok)'],
                                        default => ['bg' => '#f0fdf4', 'color' => '#16a34a', 'border' => '#bbf7d0', 'label' => 'Kost Campur'],
                                    };
                                @endphp
                                <span style="background: {{ $typeBadge['bg'] }}; color: {{ $typeBadge['color'] }}; border: 1px solid {{ $typeBadge['border'] }}; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 6px;">
                                    {{ $typeBadge['label'] }}
                                </span>
                            </div>
                            <h4 style="font-size: 16px; font-weight: 800; color: var(--secondary); margin: 0 0 4px;">{{ $kost->name }}</h4>
                            <div style="font-size: 12.5px; color: var(--text-muted);">{{ $kost->address }}</div>
                        </div>
                    </div>

                    <!-- Gender Compatibility Checker -->
                    @php
                        $userGender = $user->gender ?? null;
                        $kostType = strtolower($kost->type ?? 'campur');
                    @endphp

                    <div class="gender-check-box">
                        @if($kostType === 'putri')
                            @if($userGender === 'Perempuan')
                                <div class="check-alert success">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <div>
                                        <strong>Kesesuaian Kriteria: Sesuai</strong>
                                        <p>Kost ini khusus Putri dan data identitas KTP Anda terdaftar sebagai <strong>Perempuan</strong>.</p>
                                    </div>
                                </div>
                            @elseif($userGender === 'Laki-laki')
                                <div class="check-alert warning">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    <div>
                                        <strong>Peringatan Kesesuaian Gender</strong>
                                        <p>Kost ini khusus <strong>Putri</strong> sedangkan jenis kelamin akun Anda terdaftar sebagai <strong>Laki-laki</strong>. Pengelola berhak menolak pengajuan ini.</p>
                                    </div>
                                </div>
                            @else
                                <div class="check-alert info">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                    <div>
                                        <strong>Kost Khusus Putri</strong>
                                        <p>Pastikan Anda adalah calon penghuni putri/perempuan sebelum mengajukan booking.</p>
                                    </div>
                                </div>
                            @endif
                        @elseif($kostType === 'putra')
                            @if($userGender === 'Laki-laki')
                                <div class="check-alert success">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <div>
                                        <strong>Kesesuaian Kriteria: Sesuai</strong>
                                        <p>Kost ini khusus Putra dan data identitas KTP Anda terdaftar sebagai <strong>Laki-laki</strong>.</p>
                                    </div>
                                </div>
                            @elseif($userGender === 'Perempuan')
                                <div class="check-alert warning">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    <div>
                                        <strong>Peringatan Kesesuaian Gender</strong>
                                        <p>Kost ini khusus <strong>Putra</strong> sedangkan jenis kelamin akun Anda terdaftar sebagai <strong>Perempuan</strong>. Pengelola berhak menolak pengajuan ini.</p>
                                    </div>
                                </div>
                            @else
                                <div class="check-alert info">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                    <div>
                                        <strong>Kost Khusus Putra</strong>
                                        <p>Pastikan Anda adalah calon penghuni putra/laki-laki sebelum mengajukan booking.</p>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="check-alert info">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                <div>
                                    <strong>Kost Campur (Terbuka untuk Putra & Putri)</strong>
                                    <p>Hunian ini menerima penyewa putra maupun putri dengan tata tertib yang berlaku.</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Sewa Info Grid -->
                    <div class="info-table-wrap">
                        <div class="info-t-row">
                            <span class="t-label">Tanggal Mulai Sewa (Check-in)</span>
                            <strong class="t-val">{{ date('d F Y', strtotime($startDate)) }}</strong>
                        </div>
                        <div class="info-t-row">
                            <span class="t-label">Durasi Sewa</span>
                            <strong class="t-val">{{ $duration }} Bulan</strong>
                        </div>
                        <div class="info-t-row">
                            <span class="t-label">Estimasi Berakhir</span>
                            <strong class="t-val">{{ date('d F Y', strtotime($startDate . " +{$duration} month")) }}</strong>
                        </div>
                        <div class="info-t-row">
                            <span class="t-label">Tarif Sewa Kamar</span>
                            <span class="t-val">Rp {{ number_format($kost->price, 0, ',', '.') }} / bulan</span>
                        </div>
                        <div class="info-t-row">
                            <span class="t-label">Biaya Layanan KostiN</span>
                            <strong class="t-val" style="color: #16a34a;">GRATIS (Rp 0)</strong>
                        </div>
                        <div class="info-t-row total-row">
                            <span class="t-label" style="font-size: 15px; font-weight: 800;">Total Biaya Sewa</span>
                            <strong class="t-val" style="font-size: 18px; color: var(--primary);">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Data Diri Pemesan Sesuai KTP -->
                <div class="review-box-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 class="review-card-title" style="margin: 0;">
                            <span>Data Diri Pemesan (Sesuai KTP)</span>
                        </h3>
                        <a href="{{ route('user.profile') }}" target="_blank" style="font-size: 12px; color: var(--primary); font-weight: 700; text-decoration: none;">
                            Ubah Profil ↗
                        </a>
                    </div>

                    <div class="ktp-data-list">
                        <div class="ktp-item">
                            <span class="ktp-label">Nama Lengkap</span>
                            <strong class="ktp-val">{{ $user->name }}</strong>
                        </div>
                        <div class="ktp-item">
                            <span class="ktp-label">NIK KTP</span>
                            <strong class="ktp-val font-mono">{{ $user->nik ?? '-' }}</strong>
                        </div>
                        <div class="ktp-item">
                            <span class="ktp-label">Jenis Kelamin</span>
                            <strong class="ktp-val">
                                @if($user->gender)
                                    <span style="background: {{ $user->gender === 'Perempuan' ? '#fdf2f8' : '#eff6ff' }}; color: {{ $user->gender === 'Perempuan' ? '#db2777' : '#2563eb' }}; padding: 2px 8px; border-radius: 6px; font-weight: 800;">
                                        {{ $user->gender }}
                                    </span>
                                @else
                                    <span style="color: #ef4444; font-weight: 600;">Belum diisi di profil</span>
                                @endif
                            </strong>
                        </div>
                        <div class="ktp-item">
                            <span class="ktp-label">Tempat, Tgl Lahir</span>
                            <span class="ktp-val">
                                {{ $user->birth_place ?? '-' }}{{ $user->birth_date ? ', ' . date('d M Y', strtotime($user->birth_date)) : '' }}
                            </span>
                        </div>
                        <div class="ktp-item">
                            <span class="ktp-label">Alamat KTP</span>
                            <span class="ktp-val">{{ $user->address ?? '-' }}</span>
                        </div>
                        <div class="ktp-item">
                            <span class="ktp-label">No. WhatsApp / HP</span>
                            <span class="ktp-val font-mono">{{ $user->phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Pilihan Metode Pembayaran (Bank, E-Wallet, QRIS) & Tombol Booking Sekarang -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="review-box-card">
                    <h3 class="review-card-title" style="margin-bottom: 6px;">
                        <span>Pilih Metode Pembayaran</span>
                    </h3>
                    <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 16px;">
                        Pilih metode pembayaran yang akan digunakan setelah pengajuan di-ACC oleh admin.
                    </p>

                    <!-- Category 1: Transfer Bank / Virtual Account -->
                    <div class="pay-section-group">
                        <div class="pay-group-label">Virtual Account Bank (Verifikasi Otomatis)</div>
                        <div class="pay-options-grid">
                            <!-- BCA -->
                            <div class="pay-card-option active" onclick="setPaymentOption(this, 'BCA Virtual Account', 'bca')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="55" height="20">
                                        <rect width="100" height="32" rx="6" fill="#0060af"/>
                                        <text x="50" y="22" fill="#ffffff" font-family="'Arial', sans-serif" font-weight="900" font-size="18" text-anchor="middle" letter-spacing="1">BCA</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">BCA Virtual Account</span>
                                    <span class="p-sub">Verifikasi Otomatis 24/7</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- Mandiri -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'Mandiri Virtual Account', 'mandiri')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="60" height="20">
                                        <text x="5" y="22" fill="#003d79" font-family="'Arial', sans-serif" font-weight="900" font-size="16" letter-spacing="-0.5">mandırı</text>
                                        <path d="M72 10 Q85 6 95 14 Q88 18 78 16 Z" fill="#f59e0b"/>
                                        <path d="M76 18 Q86 16 94 22 Q86 24 79 23 Z" fill="#f59e0b" opacity="0.8"/>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">Mandiri Virtual Account</span>
                                    <span class="p-sub">Verifikasi Otomatis 24/7</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- BNI -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'BNI Virtual Account', 'bni')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="55" height="20">
                                        <text x="5" y="23" fill="#005e6a" font-family="'Arial', sans-serif" font-weight="900" font-size="20" letter-spacing="0">BNI</text>
                                        <path d="M68 6 L82 6 L92 20 L86 26 L68 26 Z" fill="#f15a24"/>
                                        <text x="78" y="21" fill="#ffffff" font-family="'Arial', sans-serif" font-weight="900" font-size="12" text-anchor="middle">46</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">BNI Virtual Account</span>
                                    <span class="p-sub">Verifikasi Otomatis 24/7</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- BRI -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'BRI Virtual Account', 'bri')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="55" height="20">
                                        <rect width="100" height="32" rx="6" fill="#00529c"/>
                                        <text x="50" y="22" fill="#ffffff" font-family="'Arial', sans-serif" font-weight="900" font-size="18" text-anchor="middle" letter-spacing="1">BRI</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">BRI BRIVA</span>
                                    <span class="p-sub">Verifikasi Otomatis 24/7</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>
                        </div>
                    </div>

                    <!-- Category 2: E-Wallet -->
                    <div class="pay-section-group" style="margin-top: 14px;">
                        <div class="pay-group-label">Dompet Digital (E-Wallet)</div>
                        <div class="pay-options-grid">
                            <!-- GoPay -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'GoPay', 'gopay')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="60" height="20">
                                        <circle cx="16" cy="16" r="12" fill="#00aed6"/>
                                        <circle cx="16" cy="16" r="5" fill="#ffffff"/>
                                        <text x="34" y="22" fill="#0081a7" font-family="'Arial', sans-serif" font-weight="900" font-size="16" letter-spacing="-0.5">gopay</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">GoPay</span>
                                    <span class="p-sub">Transfer Instan</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- OVO -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'OVO', 'ovo')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="50" height="20">
                                        <text x="50" y="23" fill="#4c3494" font-family="'Arial', sans-serif" font-weight="900" font-size="20" text-anchor="middle" letter-spacing="2">OVO</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">OVO</span>
                                    <span class="p-sub">Transfer Instan</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- DANA -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'DANA', 'dana')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 100 32" width="60" height="20">
                                        <rect width="100" height="32" rx="6" fill="#118eea"/>
                                        <text x="50" y="22" fill="#ffffff" font-family="'Arial', sans-serif" font-weight="900" font-size="16" text-anchor="middle" letter-spacing="2">DANA</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">DANA</span>
                                    <span class="p-sub">Transfer Instan</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>

                            <!-- ShopeePay -->
                            <div class="pay-card-option" onclick="setPaymentOption(this, 'ShopeePay', 'shopeepay')">
                                <div class="pay-logo-wrap">
                                    <svg viewBox="0 0 110 32" width="70" height="20">
                                        <text x="5" y="22" fill="#ee4d2d" font-family="'Arial', sans-serif" font-weight="900" font-size="14" letter-spacing="-0.2">ShopeePay</text>
                                    </svg>
                                </div>
                                <div class="pay-name-wrap">
                                    <span class="p-title">ShopeePay</span>
                                    <span class="p-sub">Transfer Instan</span>
                                </div>
                                <div class="p-radio-circle">✓</div>
                            </div>
                        </div>
                    </div>

                    <!-- Category 3: QRIS -->
                    <div class="pay-section-group" style="margin-top: 14px;">
                        <div class="pay-group-label">QRIS Standar Nasional (Scan Semua Bank & E-Wallet)</div>
                        <div class="pay-card-option" style="grid-column: 1 / -1;" onclick="setPaymentOption(this, 'QRIS Instant', 'qris')">
                            <div class="pay-logo-wrap">
                                <svg viewBox="0 0 100 32" width="60" height="20">
                                    <rect width="100" height="32" rx="6" fill="#ed1c24"/>
                                    <text x="50" y="22" fill="#ffffff" font-family="'Arial', sans-serif" font-weight="900" font-size="16" text-anchor="middle" letter-spacing="1">QRIS</text>
                                </svg>
                            </div>
                            <div class="pay-name-wrap">
                                <span class="p-title">QRIS (GPN / Semua Bank & E-Wallet)</span>
                                <span class="p-sub">Scan QR Code via BCA, Livin, BRImo, BNI, GoPay, OVO, Dana, ShopeePay</span>
                            </div>
                            <div class="p-radio-circle">✓</div>
                        </div>
                    </div>

                    <!-- Dynamic Payment Preview Box -->
                    <div id="dynamicPayPreview" class="pay-preview-box" style="margin-top: 16px;">
                        <!-- Will be updated dynamically via JS -->
                    </div>

                    <!-- Info Box Alur Pengajuan -->
                    <div class="booking-notice-box" style="margin-top: 16px;">
                        <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
                            Alur Setelah Menekan Tombol Booking:
                        </div>
                        <ol style="margin: 0; padding-left: 18px; font-size: 12px; color: #475569; line-height: 1.5;">
                            <li>Pengajuan sewa akan diverifikasi terlebih dahulu oleh pengelola kost.</li>
                            <li>Setelah disetujui (ACC) oleh admin, Anda dapat melakukan pembayaran di halaman <strong>Booking Saya</strong>.</li>
                            <li>Setelah Anda menyelesaikan pembayaran dan mengunggah bukti bayar, status kamar menjadi <strong>Aktif & Siap Ditempati</strong>.</li>
                        </ol>
                    </div>

                    <!-- Tombol Booking Sekarang -->
                    <button type="submit" class="btn btn-primary btn-block" style="height: 52px; font-size: 16px; font-weight: 800; letter-spacing: 0.3px; border-radius: 12px; margin-top: 18px; box-shadow: 0 6px 20px rgba(22, 117, 209, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <span>Booking Sekarang</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    /* Step Progress Bar */
    .booking-progress-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid var(--border-light);
        border-radius: 14px;
        padding: 12px 20px;
        margin-bottom: 12px;
    }

    .step-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        font-size: 12.5px;
        font-weight: 700;
    }

    .step-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        display: grid;
        place-items: center;
        font-size: 11px;
    }

    .step-active {
        color: #2563eb;
    }

    .step-active .step-num {
        background: #2563eb;
        color: #ffffff;
    }

    .step-done {
        color: #16a34a;
    }

    .step-done .step-num {
        background: #dcfce7;
        color: #15803d;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #e2e8f0;
        margin: 0 10px;
    }

    .step-line.active {
        background: #2563eb;
    }

    /* Cards */
    .review-box-card {
        background: #ffffff;
        border: 1px solid var(--border-light);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .review-card-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--secondary);
        margin: 0 0 16px;
    }

    /* Gender Check Box */
    .gender-check-box {
        margin-bottom: 16px;
    }

    .check-alert {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 12px 14px;
        border-radius: 12px;
        font-size: 12.5px;
        line-height: 1.4;
    }

    .check-alert strong {
        display: block;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .check-alert p {
        margin: 0;
    }

    .check-alert.success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .check-alert.warning {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
    }

    .check-alert.info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
    }

    /* Info Table */
    .info-table-wrap {
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
    }

    .info-t-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }

    .info-t-row.total-row {
        padding-top: 10px;
        border-top: 1px dashed #cbd5e1;
        margin-top: 2px;
    }

    .t-label {
        color: #64748b;
    }

    .t-val {
        color: #0f172a;
    }

    /* KTP Data List */
    .ktp-data-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
    }

    .ktp-item {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        font-size: 12.5px;
        gap: 12px;
    }

    .ktp-label {
        color: #64748b;
        width: 120px;
        flex-shrink: 0;
    }

    .ktp-val {
        color: #0f172a;
        text-align: right;
        word-break: break-word;
    }

    .font-mono {
        font-family: monospace;
    }

    /* Payment Option Groups */
    .pay-group-label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 8px;
        letter-spacing: 0.2px;
    }

    .pay-options-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .pay-card-option {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        transition: all 0.2s ease;
        position: relative;
    }

    .pay-card-option:hover {
        border-color: #93c5fd;
        background: #f8fafc;
    }

    .pay-card-option.active {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    .pay-logo-wrap {
        flex-shrink: 0;
        display: flex;
        align-items: center;
    }

    .pay-name-wrap {
        flex: 1;
        min-width: 0;
    }

    .p-title {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .p-sub {
        display: block;
        font-size: 10.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .p-radio-circle {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        display: grid;
        place-items: center;
        font-size: 10px;
        font-weight: 800;
        color: transparent;
        flex-shrink: 0;
    }

    .pay-card-option.active .p-radio-circle {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    /* Preview Box */
    .pay-preview-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 16px;
        font-size: 13px;
    }

    .booking-notice-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 12px 14px;
    }

    @media (max-width: 860px) {
        .pay-options-grid {
            grid-template-columns: 1fr;
        }
        .booking-progress-bar {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        .step-line {
            display: none;
        }
    }
<!-- Fullscreen Lightbox / Zoom Modal for QRIS -->
<div id="qrisZoomModal" class="qris-zoom-overlay" style="display: none;" onclick="closeQrisZoom()">
    <div class="qris-zoom-dialog" onclick="event.stopPropagation()">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div>
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">QRIS Pembayaran KostiN</h4>
                <div style="font-size: 12px; color: #64748b;">Merchant: ezyra • NMID: ID1026576744548</div>
            </div>
            <button type="button" onclick="closeQrisZoom()" style="background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-weight: 800; font-size: 14px;">✕</button>
        </div>

        <div style="text-align: center; background: #f8fafc; padding: 16px; border-radius: 14px; border: 1px solid #e2e8f0;">
            <img src="{{ asset('qris.jpeg') }}" alt="QRIS Large" style="width: 100%; max-width: 380px; height: auto; border-radius: 10px; display: block; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        </div>

        <div style="display: flex; gap: 10px; justify-content: center; margin-top: 16px; flex-wrap: wrap;">
            <a href="{{ asset('qris.jpeg') }}" download="QRIS-Pembayaran-KostiN.jpeg" class="btn btn-primary btn-sm" style="font-size: 13px; font-weight: 800; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <span>📥 Unduh / Download Gambar QRIS</span>
            </a>
            <button type="button" onclick="closeQrisZoom()" class="btn btn-outline btn-sm" style="font-size: 13px; padding: 8px 16px; border-radius: 8px;">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    .qris-zoom-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(6px);
        display: grid;
        place-items: center;
        z-index: 10000;
        padding: 20px;
    }

    .qris-zoom-dialog {
        background: #ffffff;
        border-radius: 20px;
        max-width: 480px;
        width: 100%;
        padding: 22px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
    }
</style>

<script>
    function openQrisZoom() {
        document.getElementById('qrisZoomModal').style.display = 'grid';
    }

    function closeQrisZoom() {
        document.getElementById('qrisZoomModal').style.display = 'none';
    }
    const payData = {
        'bca': {
            type: 'va',
            title: 'BCA Virtual Account',
            accountNo: '8088 0812 3456 7890',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BCA mobile, myBCA, KlikBCA, atau ATM BCA.'
        },
        'mandiri': {
            type: 'va',
            title: 'Mandiri Virtual Account',
            accountNo: '8902 2100 9876 5432',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via Livin\' by Mandiri, ATM Mandiri, atau Internet Banking.'
        },
        'bni': {
            type: 'va',
            title: 'BNI Virtual Account',
            accountNo: '9881 2345 6789 0123',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BNI Mobile Banking, BNI Direct, atau ATM BNI.'
        },
        'bri': {
            type: 'va',
            title: 'BRI BRIVA',
            accountNo: '1280 0812 9876 5432',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BRImo, ATM BRI, atau Internet Banking BRI.'
        },
        'gopay': {
            type: 'ewallet',
            title: 'GoPay',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL GOPAY',
            inst: 'Buka Gojek / GoPay > Transfer ke Nomor HP 0812-3456-7890.'
        },
        'ovo': {
            type: 'ewallet',
            title: 'OVO',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL OVO',
            inst: 'Buka OVO > Transfer > Ke Sesama OVO 0812-3456-7890.'
        },
        'dana': {
            type: 'ewallet',
            title: 'DANA',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL DANA',
            inst: 'Buka DANA > Kirim > Kirim ke Kontak Telepon 0812-3456-7890.'
        },
        'shopeepay': {
            type: 'ewallet',
            title: 'ShopeePay',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL SHOPEEPAY',
            inst: 'Buka Shopee > ShopeePay > Transfer ke Nomor HP 0812-3456-7890.'
        },
        'qris': {
            type: 'qris',
            title: 'QRIS (GPN)',
            merchant: 'ezyra',
            nmid: 'ID1026576744548',
            qrisImg: "{{ asset('qris.jpeg') }}",
            inst: 'Buka aplikasi m-Banking atau E-Wallet apa saja > Scan QR Code di atas.'
        }
    };

    function setPaymentOption(elem, methodValue, key) {
        document.querySelectorAll('.pay-card-option').forEach(el => el.classList.remove('active'));
        elem.classList.add('active');
        document.getElementById('selectedPaymentMethod').value = methodValue;
        renderPreview(key);
    }

    function renderPreview(key) {
        const p = payData[key] || payData['bca'];
        const box = document.getElementById('dynamicPayPreview');
        if (!box) return;

        if (p.type === 'qris') {
            box.innerHTML = `
                <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                    <div style="background: #ffffff; padding: 10px; border-radius: 14px; border: 1px solid #e2e8f0; text-align: center;">
                        <img src="${p.qrisImg}" alt="QRIS Code" onclick="openQrisZoom()" style="width: 130px; height: auto; border-radius: 8px; display: block; margin: 0 auto; cursor: zoom-in;" title="Klik untuk memperbesar QRIS">
                        <div style="display: flex; gap: 6px; justify-content: center; margin-top: 8px;">
                            <button type="button" onclick="openQrisZoom()" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; cursor: pointer;">
                                🔍 Perbesar
                            </button>
                            <a href="${p.qrisImg}" download="QRIS-Pembayaran-KostiN.jpeg" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 2px;">
                                📥 Download
                            </a>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Merchant: ${p.merchant}</div>
                        <div style="font-size: 11.5px; color: #64748b; font-family: monospace; margin-bottom: 6px;">NMID: ${p.nmid}</div>
                        <div style="font-size: 12px; color: #16a34a; font-weight: 700; background: #ecfdf5; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 6px;">
                            ✓ Satu QRIS untuk Semua Bank & E-Wallet
                        </div>
                        <div style="font-size: 12px; color: #475569;">${p.inst}</div>
                    </div>
                </div>
            `;
        } else if (p.type === 'va') {
            box.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                    <div>
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">Nomor ${p.title}:</span>
                        <div style="font-size: 17px; font-weight: 900; color: #2563eb; font-family: monospace; letter-spacing: 1px;">${p.accountNo}</div>
                    </div>
                    <span style="background: #eff6ff; color: #2563eb; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px;">Virtual Account</span>
                </div>
                <div style="font-size: 12.5px; color: #334155; margin-bottom: 6px;">
                    Nama Rekening: <strong>${p.accountName}</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b;">
                    💡 ${p.inst}
                </div>
            `;
        } else {
            box.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                    <div>
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">Nomor Akun ${p.title}:</span>
                        <div style="font-size: 17px; font-weight: 900; color: #0284c7; font-family: monospace; letter-spacing: 1px;">${p.accountNo}</div>
                    </div>
                    <span style="background: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 6px;">E-Wallet</span>
                </div>
                <div style="font-size: 12.5px; color: #334155; margin-bottom: 6px;">
                    Nama Penerima: <strong>${p.accountName}</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b;">
                    💡 ${p.inst}
                </div>
            `;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderPreview('bca');
    });
</script>
@endsection
