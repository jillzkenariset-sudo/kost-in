@extends('layouts.app')

@section('title', 'Profil Pengguna - KostiN')

@section('content')
<div class="page" style="padding-top: 32px; padding-bottom: 60px;">
    <h1 style="font-size: 24px; font-weight: 800; color: var(--secondary); margin-bottom: 24px; letter-spacing: -0.02em;">
        Pengaturan Akun & Profil
    </h1>

    @if(session('success'))
        <div style="background: #dcfce7; border: 1px solid #86efac; color: #15803d; padding: 12px 18px; border-radius: var(--radius-md); font-size: 13.5px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('errors'))
        <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; padding: 12px 18px; border-radius: var(--radius-md); font-size: 13.5px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span>{{ session('errors')->first() }}</span>
        </div>
    @endif

    <div class="profile-grid">
        <!-- Profile Left Info Card -->
        <div>
            <div class="profile-card-summary">
                <div style="position: relative; width: 100px; height: 100px; margin: 0 auto 16px;">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" id="leftAvatarPreview" class="profile-big-avatar" style="object-fit: cover; width: 100px; height: 100px; border-radius: 50%; border: 3px solid #ffffff; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);">
                    @else
                        <div class="profile-big-avatar" id="leftAvatarFallback" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 38px; font-weight: 900; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #ffffff;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img src="" alt="" id="leftAvatarPreview" style="display: none; object-fit: cover; width: 100px; height: 100px; border-radius: 50%; border: 3px solid #ffffff; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);">
                    @endif
                    <button type="button" onclick="document.getElementById('avatar').click()" style="position: absolute; bottom: 0; right: 0; width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid #cbd5e1; display: flex; align-items: center; justify-content: center; color: #2563eb; box-shadow: 0 2px 8px rgba(0,0,0,0.12); cursor: pointer; transition: transform 0.15s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" title="Ubah Foto Profil">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                    </button>
                </div>

                <h2 style="font-size: 18px; font-weight: 800; color: var(--secondary); margin: 0 0 4px;">{{ $user->name }}</h2>
                <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">{{ $user->email }}</div>
                <span style="display: inline-flex; align-items: center; gap: 4px; background: #e0f2fe; color: #0284c7; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: var(--radius-full); text-transform: uppercase;">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    Akun Terverifikasi
                </span>

                <div class="profile-stat-box">
                    <div class="profile-stat-item">
                        <div class="profile-stat-num">{{ $bookingsCount }}</div>
                        <div class="profile-stat-text">Total Booking</div>
                    </div>
                    <div class="profile-stat-item">
                        <div class="profile-stat-num">{{ $activeRentCount }}</div>
                        <div class="profile-stat-text">Sewa Aktif</div>
                    </div>
                </div>

                <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--border-light); text-align: left;">
                    <div style="font-size: 12.5px; color: var(--text-muted); line-height: 2;">
                        <div>Terdaftar: <strong>{{ date('d M Y', strtotime($user->created_at)) }}</strong></div>
                        <div>WhatsApp: <strong>{{ $user->phone ?? 'Belum diisi' }}</strong></div>
                        <div>NIK KTP: <strong>{{ $user->nik ?? 'Belum diisi' }}</strong></div>
                        <div>Jenis Kelamin: <strong>{{ $user->gender ?? 'Belum diisi' }}</strong></div>
                        <div>Pekerjaan: <strong>{{ $user->occupation ?? 'Belum diisi' }}</strong></div>
                        <div>Alamat KTP: <strong>{{ $user->address ? \Illuminate\Support\Str::limit($user->address, 30) : 'Belum diisi' }}</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form (Right) -->
        <div style="background: #ffffff; border: 1px solid var(--border-light); border-radius: var(--radius-xl); padding: 28px; box-shadow: var(--shadow-sm);">
            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h3 style="font-size: 17px; font-weight: 800; color: var(--secondary); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span>Foto Profil Akun</span>
                </h3>

                <!-- Upload Foto Profil -->
                <div class="form-group" style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 14px; padding: 16px; margin-bottom: 24px;">
                    <label class="form-label" style="margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Ubah Foto Avatar Pengguna</span>
                        <span style="font-size: 11px; color: #64748b; font-weight: normal;">Maks 5MB (JPG, PNG, WEBP)</span>
                    </label>
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div id="formAvatarThumbWrap" style="width: 56px; height: 56px; border-radius: 50%; overflow: hidden; background: #e2e8f0; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="Preview" id="formAvatarPreview" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <span id="formAvatarFallback" style="font-size: 22px; font-weight: 800; color: #64748b;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                <img src="" alt="Preview" id="formAvatarPreview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                        <div style="flex: 1;">
                            <input type="file" name="avatar" id="avatar" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewUserAvatar(this)">
                            <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">
                                Foto profil otomatis sinkron pada bilah navigasi dan data akun.
                            </span>
                        </div>
                    </div>
                </div>

                <h3 style="font-size: 17px; font-weight: 800; color: var(--secondary); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>Informasi Biodata & KTP</span>
                </h3>

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="nik">Nomor NIK KTP (16 Digit)</label>
                        <input type="text" name="nik" id="nik" class="form-control" maxlength="16" pattern="[0-9]{16}" inputmode="numeric" value="{{ old('nik', $user->nik) }}" placeholder="3201xxxxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="gender">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('gender', $user->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender', $user->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Foto KTP Section (Protected with Password Verification, No Re-upload) -->
                <div class="form-group" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-bottom: 20px;">
                    <label class="form-label" style="margin-bottom: 6px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Foto KTP Terdaftar</span>
                        <span style="font-size: 11px; color: #15803d; font-weight: 700; background: #dcfce7; padding: 2px 8px; border-radius: 4px;">
                            Data Registrasi
                        </span>
                    </label>

                    @if($user->ktp_image)
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 42px; height: 42px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                </div>
                                <div>
                                    <div style="font-size: 13px; font-weight: 700; color: #0f172a;">Foto KTP Tersimpan dengan Aman</div>
                                    <div style="font-size: 11.5px; color: #64748b;">Terkunci untuk keamanan privasi data identitas Anda.</div>
                                </div>
                            </div>
                            <button type="button" onclick="openKtpPasswordModal()" class="btn btn-outline btn-sm" style="font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <span>Lihat Foto KTP</span>
                            </button>
                        </div>
                    @else
                        <div style="font-size: 12.5px; color: #64748b; padding: 6px 0;">
                            Belum ada foto KTP yang diunggah saat registrasi akun.
                        </div>
                    @endif
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="birth_place">Tempat Lahir</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control" value="{{ old('birth_place', $user->birth_place) }}" placeholder="Contoh: Bandung">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="birth_date">Tanggal Lahir</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="occupation">Pekerjaan / Profesi</label>
                    <select name="occupation" id="occupation" class="form-control">
                        <option value="">-- Pilih Pekerjaan / Profesi --</option>
                        <option value="Mahasiswa / Pelajar" {{ old('occupation', $user->occupation) == 'Mahasiswa / Pelajar' ? 'selected' : '' }}>Mahasiswa / Pelajar</option>
                        <option value="Karyawan Swasta" {{ old('occupation', $user->occupation) == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                        <option value="Pegawai Negeri (PNS/BUMN)" {{ old('occupation', $user->occupation) == 'Pegawai Negeri (PNS/BUMN)' ? 'selected' : '' }}>Pegawai Negeri (PNS/BUMN)</option>
                        <option value="Wiraswasta / Freelancer" {{ old('occupation', $user->occupation) == 'Wiraswasta / Freelancer' ? 'selected' : '' }}>Wiraswasta / Freelancer</option>
                        <option value="Lainnya" {{ old('occupation', $user->occupation) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat Lengkap (Sesuai KTP)</label>
                    <textarea name="address" id="address" class="form-control" rows="2" placeholder="Jl. Nama Jalan No. XX, RT/RW, Kelurahan, Kecamatan, Kota/Kab">{{ old('address', $user->address) }}</textarea>
                </div>

                <h3 style="font-size: 17px; font-weight: 800; color: var(--secondary); margin: 28px 0 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    <span>Kontak & Akun</span>
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor WhatsApp / HP</label>
                        <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789">
                    </div>
                </div>

                <h3 style="font-size: 17px; font-weight: 800; color: var(--secondary); margin: 32px 0 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <span>Ganti Kata Sandi (Opsional)</span>
                </h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: -10px; margin-bottom: 16px;">
                    Kosongkan jika Anda tidak ingin mengubah kata sandi akun saat ini.
                </p>

                <div class="form-group">
                    <label class="form-label" for="current_password">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Masukkan kata sandi lama">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="new_password">Kata Sandi Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new_password_confirmation">Konfirmasi Sandi Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; gap: 12px; align-items: center;">
                    <button type="submit" class="btn btn-primary" style="padding: 0 28px; height: 46px;">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-outline" style="height: 46px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Password Verification for Viewing KTP -->
<div id="ktpPasswordModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(4px); z-index: 9999; place-items: center; padding: 20px;" onclick="closeKtpPasswordModal()">
    <div style="background: #ffffff; border-radius: 20px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 25px 60px rgba(0,0,0,0.3);" onclick="event.stopPropagation()">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                </div>
                <div>
                    <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Verifikasi Kata Sandi</h4>
                    <div style="font-size: 12px; color: #64748b;">Keamanan Akses Foto KTP</div>
                </div>
            </div>
            <button type="button" onclick="closeKtpPasswordModal()" style="background: none; border: none; font-size: 18px; cursor: pointer; color: #94a3b8;">✕</button>
        </div>

        <p style="font-size: 13px; color: #475569; margin-bottom: 16px; line-height: 1.5;">
            Untuk melindungi data privasi Anda, silakan masukkan kata sandi akun untuk melihat foto KTP asli yang terdaftar.
        </p>

        <div id="ktpModalError" style="display: none; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 8px; padding: 10px 12px; font-size: 12px; margin-bottom: 14px; font-weight: 600;">
        </div>

        <form id="ktpPasswordForm" onsubmit="submitKtpPasswordVerification(event)">
            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label" for="ktpVerificationPassword">Kata Sandi Akun</label>
                <input type="password" id="ktpVerificationPassword" class="form-control" placeholder="Masukkan kata sandi akun" required autofocus>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeKtpPasswordModal()" class="btn btn-outline btn-sm" style="padding: 8px 16px;">
                    Batal
                </button>
                <button type="submit" id="btnSubmitKtpPassword" class="btn btn-primary btn-sm" style="padding: 8px 20px; font-weight: 700;">
                    Verifikasi & Buka Foto
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lightbox Modal for Displaying KTP after Password Verified -->
<div id="ktpViewModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(6px); z-index: 10000; place-items: center; padding: 20px;" onclick="closeKtpViewModal()">
    <div style="background: #ffffff; border-radius: 20px; max-width: 580px; width: 100%; padding: 22px; box-shadow: 0 25px 60px rgba(0,0,0,0.4);" onclick="event.stopPropagation()">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <div>
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Foto KTP Terverifikasi</h4>
                <div style="font-size: 12px; color: #16a34a; font-weight: 600;">✓ Terverifikasi Aman</div>
            </div>
            <button type="button" onclick="closeKtpViewModal()" style="background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; font-size: 14px; cursor: pointer; color: #64748b; font-weight: 800;">✕</button>
        </div>

        <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; max-height: 70vh; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; padding: 10px;">
            <img id="ktpFullImg" src="" alt="Foto KTP Penuh" style="max-width: 100%; max-height: 60vh; object-fit: contain; border-radius: 8px;">
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;">
            <a id="ktpDownloadBtn" href="" download class="btn btn-primary btn-sm" style="font-size: 12px; padding: 8px 16px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Unduh Foto</span>
            </a>
            <button type="button" onclick="closeKtpViewModal()" class="btn btn-outline btn-sm" style="padding: 8px 16px; font-size: 12px;">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function previewUserAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Update left preview
            const leftImg = document.getElementById('leftAvatarPreview');
            const leftFallback = document.getElementById('leftAvatarFallback');
            if (leftImg) {
                leftImg.src = e.target.result;
                leftImg.style.display = 'block';
            }
            if (leftFallback) {
                leftFallback.style.display = 'none';
            }

            // Update form thumb preview
            const formImg = document.getElementById('formAvatarPreview');
            const formFallback = document.getElementById('formAvatarFallback');
            if (formImg) {
                formImg.src = e.target.result;
                formImg.style.display = 'block';
            }
            if (formFallback) {
                formFallback.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function openKtpPasswordModal() {
    const modal = document.getElementById('ktpPasswordModal');
    const err = document.getElementById('ktpModalError');
    const pwdInput = document.getElementById('ktpVerificationPassword');
    if (err) err.style.display = 'none';
    if (pwdInput) pwdInput.value = '';
    if (modal) modal.style.display = 'grid';
}

function closeKtpPasswordModal() {
    const modal = document.getElementById('ktpPasswordModal');
    if (modal) modal.style.display = 'none';
}

function closeKtpViewModal() {
    const modal = document.getElementById('ktpViewModal');
    if (modal) modal.style.display = 'none';
}

function submitKtpPasswordVerification(e) {
    e.preventDefault();
    const pwdInput = document.getElementById('ktpVerificationPassword');
    const errBox = document.getElementById('ktpModalError');
    const btn = document.getElementById('btnSubmitKtpPassword');

    if (!pwdInput || !pwdInput.value) return;

    btn.disabled = true;
    btn.textContent = 'Memverifikasi...';

    fetch("{{ route('user.profile.verify-ktp') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ password: pwdInput.value })
    })
    .then(res => res.json().then(data => ({ status: res.status, body: data })))
    .then(({ status, body }) => {
        btn.disabled = false;
        btn.textContent = 'Verifikasi & Buka Foto';

        if (status === 200 && body.success) {
            closeKtpPasswordModal();
            const viewModal = document.getElementById('ktpViewModal');
            const ktpImg = document.getElementById('ktpFullImg');
            const downloadBtn = document.getElementById('ktpDownloadBtn');
            if (viewModal && ktpImg) {
                ktpImg.src = body.ktp_url;
                if (downloadBtn) downloadBtn.href = body.ktp_url;
                viewModal.style.display = 'grid';
            }
        } else {
            errBox.textContent = body.message || 'Kata sandi salah. Akses foto KTP ditolak.';
            errBox.style.display = 'block';
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Verifikasi & Buka Foto';
        errBox.textContent = 'Terjadi kesalahan sistem saat verifikasi. Silakan coba lagi.';
        errBox.style.display = 'block';
    });
}
</script>
@endsection
