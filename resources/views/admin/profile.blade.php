@extends('admin.layout')

@section('title', 'Profil Admin')
@section('breadcrumb', 'Profil Admin')

@section('content')
<!-- Header Area (Matching Screenshot 2) -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            Profil Admin
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Kelola informasi profil dan keamanan akun admin
        </p>
    </div>
    <a href="#ubahPasswordSection" class="btn-action-primary" style="background: #ffffff; color: #475569; border: 1px solid #e2e8f0; box-shadow: none;">
        <span>🔒</span>
        <span>Ubah Password</span>
    </a>
</div>

<!-- Card 1: Informasi Akun (Matching Screenshot 2) -->
<div class="detail-section-card">
    <h2 class="detail-card-heading">Informasi Akun</h2>

    <div style="display: grid; grid-template-columns: auto 1fr 1fr; gap: 32px; align-items: center;">
        <div style="position: relative; width: 100px; height: 100px;">
            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" id="adminAvatarHeaderImg" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ffffff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);">
            @else
                <div id="adminAvatarHeaderFallback" style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 100%); color: #ffffff; font-size: 40px; font-weight: 900; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <img src="" alt="" id="adminAvatarHeaderImg" style="display: none; width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ffffff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.3);">
            @endif
            <button type="button" onclick="document.getElementById('adminAvatarInput').click()" style="position: absolute; bottom: 0; right: 0; width: 32px; height: 32px; border-radius: 50%; background: #ffffff; border: 1.5px solid #cbd5e1; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.15s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" title="Ganti Foto Profil Admin">
                📷
            </button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 10px;">
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">Nama Lengkap</span>
                <div style="font-size: 16px; font-weight: 800; color: #0f172a;">{{ $user->name }}</div>
            </div>
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">Email</span>
                <div style="font-size: 14px; color: #475569;">{{ $user->email }}</div>
            </div>
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">Role</span>
                <div style="margin-top: 4px;">
                    <span style="background: #eff6ff; color: #2563eb; font-weight: 800; font-size: 12px; padding: 4px 12px; border-radius: 6px;">
                        Super Admin
                    </span>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 10px;">
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">Username</span>
                <div style="font-size: 14px; font-weight: 700; color: #0f172a;">admin</div>
            </div>
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">No. HP</span>
                <div style="font-size: 14px; color: #475569;">{{ $user->phone ?? '0812 3456 7890' }}</div>
            </div>
            <div>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">Bergabung Sejak</span>
                <div style="font-size: 13.5px; color: #475569;">{{ $user->created_at->format('d F Y, H:i') }} WIB</div>
            </div>
        </div>
    </div>
</div>

<!-- Card 2: Edit Profil (Matching Screenshot 2) -->
<div class="detail-section-card">
    <h2 class="detail-card-heading">Edit Profil</h2>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid-2col">
            <div>
                <label class="form-item-label" for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-item-input" value="{{ old('name', $user->name) }}" required>
            </div>

            <div>
                <label class="form-item-label" for="username">Username</label>
                <input type="text" name="username" id="username" class="form-item-input" value="admin" readonly style="background: #f8fafc;">
            </div>

            <div>
                <label class="form-item-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-item-input" value="{{ old('email', $user->email) }}" required>
            </div>

            <div>
                <label class="form-item-label" for="role">Role</label>
                <select name="role" id="role" class="form-item-select" disabled style="background: #f8fafc;">
                    <option selected>Super Admin</option>
                </select>
            </div>

            <div>
                <label class="form-item-label" for="phone">No. HP</label>
                <input type="text" name="phone" id="phone" class="form-item-input" value="{{ old('phone', $user->phone ?? '0812 3456 7890') }}">
            </div>

            <div>
                <label class="form-item-label" for="adminAvatarInput">Foto Profil Admin</label>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <input type="file" name="avatar" id="adminAvatarInput" accept="image/jpeg,image/png,image/jpg,image/webp" style="display: none;" onchange="previewAdminAvatar(this)">
                    <input type="text" id="avatarFileNameDisplay" readonly placeholder="{{ $user->avatar ? basename($user->avatar) : 'Pilih gambar baru...' }}" class="form-item-input" style="flex: 1; cursor: pointer; background: #ffffff;" onclick="document.getElementById('adminAvatarInput').click()">
                    <button type="button" class="btn-cancel" style="padding: 0 16px; height: 44px; font-weight: 700; border-radius: 10px; cursor: pointer; border: 1px solid #cbd5e1; background: #f8fafc;" onclick="document.getElementById('adminAvatarInput').click()">Browse</button>
                </div>
                <span style="font-size: 11px; color: #64748b; margin-top: 4px; display: block;">Format JPG, PNG, WEBP (Maks. 5MB)</span>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
            <button type="submit" class="btn-action-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Card 3: Ubah Password (Matching Screenshot 2) -->
<div class="detail-section-card" id="ubahPasswordSection">
    <h2 class="detail-card-heading">Ubah Password</h2>

    <form action="{{ route('admin.profile.password') }}" method="POST">
        @csrf
        <div style="display: flex; flex-direction: column; gap: 16px; max-width: 600px;">
            <div>
                <label class="form-item-label" for="current_password">Password Saat Ini</label>
                <input type="password" name="current_password" id="current_password" class="form-item-input" placeholder="Masukkan password saat ini" required>
            </div>

            <div>
                <label class="form-item-label" for="password">Password Baru</label>
                <input type="password" name="password" id="password" class="form-item-input" placeholder="Masukkan password baru" required>
            </div>

            <div>
                <label class="form-item-label" for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-item-input" placeholder="Konfirmasi password baru" required>
            </div>

            <div style="margin-top: 8px;">
                <button type="submit" class="btn-action-primary">
                    <span>🔒</span>
                    <span>Ubah Password</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Card 4: Aktivitas Login Terakhir (Matching Screenshot 2) -->
<div class="detail-section-card">
    <h2 class="detail-card-heading">Aktivitas Login Terakhir</h2>

    <div style="overflow-x: auto;">
        <table class="custom-admin-table">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Waktu Login</th>
                    <th>IP Address</th>
                    <th>Perangkat</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 700; color: #0f172a;">1</td>
                    <td style="font-weight: 600; color: #0f172a;">{{ now()->format('d M Y, H:i') }} WIB</td>
                    <td class="font-mono">127.0.0.1 (Localhost)</td>
                    <td>Windows 11 - Chrome</td>
                    <td>Depok, Jawa Barat</td>
                </tr>
                <tr>
                    <td style="font-weight: 700; color: #0f172a;">2</td>
                    <td style="font-weight: 600; color: #0f172a;">{{ now()->subDays(1)->format('d M Y, 09:15') }} WIB</td>
                    <td class="font-mono">180.254.12.45</td>
                    <td>Windows 11 - Chrome</td>
                    <td>Depok, Jawa Barat</td>
                </tr>
                <tr>
                    <td style="font-weight: 700; color: #0f172a;">3</td>
                    <td style="font-weight: 600; color: #0f172a;">{{ now()->subDays(2)->format('d M Y, 20:45') }} WIB</td>
                    <td class="font-mono">110.138.25.66</td>
                    <td>Android - Chrome</td>
                    <td>Jakarta, DKI Jakarta</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button type="button" class="btn-outline-pill">
            <span>👁️</span>
            <span>Lihat Semua Aktivitas</span>
        </button>
    </div>
</div>

<style>
    .detail-section-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 28px 32px;
        margin-bottom: 24px;
    }

    .detail-card-heading {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 20px;
        letter-spacing: -0.01em;
    }

    .form-grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-item-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .form-item-input,
    .form-item-select {
        width: 100%;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 12px 16px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }
    .form-item-input:focus {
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

    .btn-outline-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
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
        padding: 14px 16px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
        font-size: 13.5px;
    }
</style>

<script>
function previewAdminAvatar(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        document.getElementById('avatarFileNameDisplay').value = file.name;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('adminAvatarHeaderImg');
            const fallback = document.getElementById('adminAvatarHeaderFallback');
            if (img) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
            if (fallback) {
                fallback.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
