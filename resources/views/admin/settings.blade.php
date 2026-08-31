@extends('admin.layout')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')

@section('content')
<!-- Header Area (Matching Screenshot 3) -->
<div style="margin-bottom: 24px;">
    <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
        Pengaturan
    </h1>
    <p style="font-size: 14px; color: #64748b; margin: 0;">
        Kelola konfigurasi sistem dan preferensi aplikasi
    </p>
</div>

<!-- Nav Tabs (Matching Screenshot 3) -->
<div class="settings-nav-tabs">
    <a href="#" class="settings-tab-btn active">
        <span>⚙️</span>
        <span>Umum</span>
    </a>
    <a href="#" class="settings-tab-btn">
        <span>💳</span>
        <span>Pembayaran</span>
    </a>
    <a href="#" class="settings-tab-btn">
        <span>🔔</span>
        <span>Notifikasi</span>
    </a>
    <a href="#" class="settings-tab-btn">
        <span>🛡️</span>
        <span>Keamanan</span>
    </a>
    <a href="#" class="settings-tab-btn">
        <span>💾</span>
        <span>Backup & Data</span>
    </a>
</div>

<!-- Card 1: Informasi Sistem (Matching Screenshot 3) -->
<div class="settings-section-card">
    <div class="settings-card-header">
        <span style="font-size: 18px;">ℹ️</span>
        <h2 class="settings-card-heading">Informasi Sistem</h2>
    </div>

    <form action="{{ route('admin.settings.save') }}" method="POST">
        @csrf
        <div class="settings-form-grid">
            <div class="settings-field-row">
                <label class="settings-label">Nama Aplikasi</label>
                <input type="text" name="app_name" value="KostiN" class="settings-input">
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Deskripsi</label>
                <input type="text" name="app_desc" value="Sistem Booking Kost Online" class="settings-input">
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Versi Aplikasi</label>
                <input type="text" name="app_version" value="1.0.0" readonly class="settings-input" style="background: #f8fafc;">
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Email Kontak</label>
                <input type="email" name="contact_email" value="admin@gmail.com" class="settings-input">
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Copyright</label>
                <input type="text" name="copyright" value="© 2025 KostiN. All rights reserved." class="settings-input">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="submit" class="btn-action-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Card 2: Pengaturan Tampilan (Matching Screenshot 3) -->
<div class="settings-section-card">
    <div class="settings-card-header">
        <span style="font-size: 18px;">🖥️</span>
        <h2 class="settings-card-heading">Pengaturan Tampilan</h2>
    </div>

    <form action="{{ route('admin.settings.save') }}" method="POST">
        @csrf
        <div class="settings-form-grid">
            <div class="settings-field-row">
                <label class="settings-label">Tema</label>
                <select name="theme" class="settings-select">
                    <option selected>Terang</option>
                    <option>Gelap (Dark Mode)</option>
                    <option>Otomatis Sesuai Sistem</option>
                </select>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Warna Utama</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 24px; height: 24px; border-radius: 6px; background: #2563eb;"></div>
                    <input type="text" name="theme_color" value="#2563EB" class="settings-input">
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Bahasa</label>
                <select name="lang" class="settings-select">
                    <option selected>Bahasa Indonesia</option>
                    <option>English (US)</option>
                </select>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Zona Waktu</label>
                <select name="timezone" class="settings-select">
                    <option selected>Asia/Jakarta (WIB)</option>
                    <option>Asia/Makassar (WITA)</option>
                    <option>Asia/Jayapura (WIT)</option>
                </select>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="submit" class="btn-action-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Card 3: Pengaturan Booking (Matching Screenshot 3) -->
<div class="settings-section-card">
    <div class="settings-card-header">
        <span style="font-size: 18px;">📅</span>
        <h2 class="settings-card-heading">Pengaturan Booking</h2>
    </div>

    <form action="{{ route('admin.settings.save') }}" method="POST">
        @csrf
        <div class="settings-form-grid">
            <div class="settings-field-row">
                <label class="settings-label">Minimal Durasi Sewa</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="number" name="min_duration" value="1" min="1" class="settings-input" style="max-width: 120px;">
                    <span style="color: #64748b; font-size: 13.5px;">Bulan</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Maksimal Durasi Sewa</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="number" name="max_duration" value="12" min="1" class="settings-input" style="max-width: 120px;">
                    <span style="color: #64748b; font-size: 13.5px;">Bulan</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Batas Hari Pembayaran</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="number" name="pay_limit_days" value="3" min="1" class="settings-input" style="max-width: 120px;">
                    <span style="color: #64748b; font-size: 13.5px;">hari setelah booking dibuat</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Otomatis Batalkan</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label class="switch-toggle">
                        <input type="checkbox" name="auto_cancel" checked>
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size: 13px; color: #475569;">Batalkan booking jika belum dibayar</span>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="submit" class="btn-action-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Card 4: Pengaturan Lainnya (Matching Screenshot 3) -->
<div class="settings-section-card">
    <div class="settings-card-header">
        <span style="font-size: 18px;">⚙️</span>
        <h2 class="settings-card-heading">Pengaturan Lainnya</h2>
    </div>

    <form action="{{ route('admin.settings.save') }}" method="POST">
        @csrf
        <div class="settings-form-grid">
            <div class="settings-field-row">
                <label class="settings-label">Registrasi User Baru</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label class="switch-toggle">
                        <input type="checkbox" name="allow_registration" checked>
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size: 13px; color: #475569;">Izinkan user melakukan registrasi</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Verifikasi Email</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label class="switch-toggle">
                        <input type="checkbox" name="email_verification" checked>
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size: 13px; color: #475569;">Wajib verifikasi email saat registrasi</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Tampilkan Stok Kamar</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label class="switch-toggle">
                        <input type="checkbox" name="show_stock" checked>
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size: 13px; color: #475569;">Tampilkan jumlah kamar tersedia di halaman publik</span>
                </div>
            </div>

            <div class="settings-field-row">
                <label class="settings-label">Mode Perawatan (Maintenance)</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <label class="switch-toggle">
                        <input type="checkbox" name="maintenance_mode">
                        <span class="slider round"></span>
                    </label>
                    <span style="font-size: 13px; color: #475569;">Aktifkan mode perawatan website</span>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
            <button type="submit" class="btn-action-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<style>
    .settings-nav-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
        overflow-x: auto;
    }

    .settings-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .settings-tab-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .settings-tab-btn.active {
        background: #eff6ff;
        color: #2563eb;
    }

    .settings-section-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 28px 32px;
        margin-bottom: 24px;
    }

    .settings-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }

    .settings-card-heading {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .settings-form-grid {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .settings-field-row {
        display: grid;
        grid-template-columns: 240px 1fr;
        align-items: center;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .settings-field-row {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }

    .settings-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
    }

    .settings-input,
    .settings-select {
        width: 100%;
        max-width: 540px;
        height: 44px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 0 16px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }
    .settings-input:focus,
    .settings-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .btn-action-primary {
        background: #2563eb;
        color: #ffffff;
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
        transition: all 0.2s ease;
    }
    .btn-action-primary:hover {
        background: #1d4ed8;
    }

    /* Switch Toggle Slider */
    .switch-toggle {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }
    .switch-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: .3s;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
    }
    input:checked + .slider {
        background-color: #2563eb;
    }
    input:checked + .slider:before {
        transform: translateX(20px);
    }
    .slider.round {
        border-radius: 34px;
    }
    .slider.round:before {
        border-radius: 50%;
    }
</style>
@endsection
