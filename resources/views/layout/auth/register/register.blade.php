<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar Akun Baru KostiN - Nyaman Aman, Pilihan Tepat">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    <title>Daftar Akun - KostiN</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Public CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    
    <!-- Public JS -->
    <script src="{{ asset('js/auth.js') }}" defer></script>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card auth-card-wide">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="auth-brand" title="Kembali ke Beranda">
            <img src="{{ asset('logo/logo.jpeg') }}" alt="KostiN - Nyaman Aman, Pilihan Tepat" class="auth-brand-logo">
        </a>

        <!-- Center Icon Badge -->
        <div class="auth-icon-badge">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <line x1="20" y1="8" x2="20" y2="14"/>
                <line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
        </div>

        <!-- Heading -->
        <h1 class="auth-title">Daftar Akun Baru</h1>
        <p class="auth-subtitle">Lengkapi biodata diri dan identitas Anda untuk kemudahan verifikasi dan sewa kost di KostiN.</p>

        <!-- Errors -->
        @if(session('errors'))
            <div class="auth-alert">{{ session('errors')->first() }}</div>
        @endif

        <!-- Register Form -->
        <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data" class="auth-form">
            @csrf
            
            <!-- Bagian 1: Data Identitas KTP -->
            <div class="auth-section-heading">
                <span class="auth-section-icon">🪪</span>
                <span class="auth-section-text">Data Diri & Identitas KTP</span>
            </div>

            <div class="auth-field">
                <label for="name" class="auth-label">Nama Lengkap (Sesuai KTP) <span style="color: #ef4444;">*</span></label>
                <div class="auth-input-wrap">
                    <input type="text" id="name" name="name" class="auth-input" required 
                           placeholder="Contoh: Dimas Aditya Pratama" 
                           value="{{ old('name') }}" autofocus>
                </div>
            </div>

            <div class="auth-grid-2">
                <div class="auth-field">
                    <label for="nik" class="auth-label">Nomor NIK KTP (16 Digit)</label>
                    <div class="auth-input-wrap">
                        <input type="text" id="nik" name="nik" class="auth-input" maxlength="16" pattern="[0-9]{16}" inputmode="numeric"
                               placeholder="Contoh: 3201xxxxxxxxxxxx" 
                               value="{{ old('nik') }}">
                    </div>
                </div>

                <div class="auth-field">
                    <label for="gender" class="auth-label">Jenis Kelamin</label>
                    <div class="auth-input-wrap">
                        <select id="gender" name="gender" class="auth-select">
                            <option value="" disabled {{ old('gender') ? '' : 'selected' }}>-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Upload Foto KTP -->
            <div class="auth-field">
                <label class="auth-label">Foto KTP / Kartu Identitas Fisik</label>
                <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 14px; text-align: center; cursor: pointer; transition: all 0.2s;" onclick="document.getElementById('ktp_image').click();">
                    <input type="file" id="ktp_image" name="ktp_image" accept="image/jpeg,image/png,image/jpg,image/webp" style="display: none;" onchange="previewKtpImage(this)">
                    <div id="ktpUploadPlaceholder">
                        <span style="font-size: 24px; display: block; margin-bottom: 2px;">📷</span>
                        <span style="font-size: 13px; font-weight: 700; color: #2563eb; display: block;">Klik untuk Unggah Foto KTP</span>
                        <span style="font-size: 11px; color: #94a3b8; display: block; margin-top: 2px;">Format JPG, PNG, atau WEBP (Maksimal 5MB)</span>
                    </div>
                    <div id="ktpPreviewContainer" style="display: none; margin-top: 6px;">
                        <img id="ktpPreviewImg" src="" alt="Preview KTP" style="max-height: 130px; max-width: 100%; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain; display: block; margin: 0 auto;">
                        <span style="font-size: 11px; font-weight: 700; color: #16a34a; margin-top: 6px; display: block;">✓ Foto KTP terpilih (Klik untuk ganti)</span>
                    </div>
                </div>
            </div>

            <div class="auth-grid-2">
                <div class="auth-field">
                    <label for="birth_place" class="auth-label">Tempat Lahir</label>
                    <div class="auth-input-wrap">
                        <input type="text" id="birth_place" name="birth_place" class="auth-input" 
                               placeholder="Contoh: Bandung" 
                               value="{{ old('birth_place') }}">
                    </div>
                </div>

                <div class="auth-field">
                    <label for="birth_date" class="auth-label">Tanggal Lahir</label>
                    <div class="auth-input-wrap">
                        <input type="date" id="birth_date" name="birth_date" class="auth-input" 
                               value="{{ old('birth_date') }}">
                    </div>
                </div>
            </div>

            <div class="auth-field">
                <label for="occupation" class="auth-label">Pekerjaan / Profesi</label>
                <div class="auth-input-wrap">
                    <select id="occupation" name="occupation" class="auth-select">
                        <option value="" disabled {{ old('occupation') ? '' : 'selected' }}>-- Pilih Pekerjaan / Profesi --</option>
                        <option value="Mahasiswa / Pelajar" {{ old('occupation') == 'Mahasiswa / Pelajar' ? 'selected' : '' }}>Mahasiswa / Pelajar</option>
                        <option value="Karyawan Swasta" {{ old('occupation') == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                        <option value="Pegawai Negeri (PNS/BUMN)" {{ old('occupation') == 'Pegawai Negeri (PNS/BUMN)' ? 'selected' : '' }}>Pegawai Negeri (PNS/BUMN)</option>
                        <option value="Wiraswasta / Freelancer" {{ old('occupation') == 'Wiraswasta / Freelancer' ? 'selected' : '' }}>Wiraswasta / Freelancer</option>
                        <option value="Lainnya" {{ old('occupation') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="auth-field">
                <label for="address" class="auth-label">Alamat Lengkap (Sesuai KTP)</label>
                <div class="auth-input-wrap">
                    <textarea id="address" name="address" class="auth-textarea" rows="2" 
                              placeholder="Jl. Nama Jalan No. XX, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten">{{ old('address') }}</textarea>
                </div>
            </div>

            <!-- Bagian 2: Data Kontak & Keamanan Akun -->
            <div class="auth-section-heading">
                <span class="auth-section-icon">🔐</span>
                <span class="auth-section-text">Data Akun & Keamanan</span>
            </div>

            <div class="auth-grid-2">
                <div class="auth-field">
                    <label for="email" class="auth-label">Alamat Email <span style="color: #ef4444;">*</span></label>
                    <div class="auth-input-wrap">
                        <input type="email" id="email" name="email" class="auth-input" required 
                               placeholder="nama@email.com" 
                               value="{{ old('email') }}">
                    </div>
                </div>

                <div class="auth-field">
                    <label for="phone" class="auth-label">Nomor WhatsApp / HP</label>
                    <div class="auth-input-wrap">
                        <input type="tel" id="phone" name="phone" class="auth-input" 
                               placeholder="0812xxxxxxxx" 
                               value="{{ old('phone') }}">
                    </div>
                </div>
            </div>

            <div class="auth-grid-2">
                <div class="auth-field">
                    <label for="reg_password" class="auth-label">Kata Sandi <span style="color: #ef4444;">*</span></label>
                    <div class="auth-input-wrap">
                        <input type="password" id="reg_password" name="password" class="auth-input auth-input-password" required 
                               placeholder="Min. 6 karakter">
                        <button type="button" class="btn-toggle-password" data-target="reg_password" title="Tampilkan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="password_confirmation" class="auth-label">Konfirmasi Sandi <span style="color: #ef4444;">*</span></label>
                    <div class="auth-input-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="auth-input auth-input-password" required 
                               placeholder="Ulangi sandi">
                        <button type="button" class="btn-toggle-password" data-target="password_confirmation" title="Tampilkan kata sandi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-auth-primary" style="margin-top: 14px;">
                <span>Daftar Akun Sekarang</span>
            </button>
        </form>

        <div class="auth-divider">
            <span>atau daftar dengan</span>
        </div>

        <!-- Social Logins -->
        <div class="auth-social-buttons">
            <button type="button" class="btn-social btn-social-google" onclick="alert('Daftar Google akan segera hadir.');">
                <svg class="social-icon-svg" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </button>

            <button type="button" class="btn-social btn-social-facebook" onclick="alert('Daftar Facebook akan segera hadir.');">
                <svg class="social-icon-svg" viewBox="0 0 24 24" fill="#ffffff">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <span>Daftar dengan Facebook</span>
            </button>
        </div>

        <!-- Switch Link -->
        <div class="auth-switch">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>

<script>
    function previewKtpImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('ktpPreviewImg').src = e.target.result;
                document.getElementById('ktpPreviewContainer').style.display = 'block';
                document.getElementById('ktpUploadPlaceholder').style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>
