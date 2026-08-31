@extends('admin.layout')

@section('title', isset($kost) ? 'Edit Kost' : 'Tambah Kost')

@section('content')
<!-- Back button & Header -->
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.kosts.index') }}" class="btn-back-link">
        <span>←</span>
        <span>Kembali ke Daftar Kost</span>
    </a>

    <div style="margin-top: 14px;">
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.02em;">
            {{ isset($kost) ? 'Edit Kost & Kelola Galeri Foto' : 'Tambah Kost Baru' }}
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            {{ isset($kost) ? 'Perbarui informasi kost, tambah foto baru, atau hapus foto lama dari galeri.' : 'Lengkapi informasi kost dan unggah banyak foto untuk galeri kost.' }}
        </p>
    </div>
</div>

@if($errors->any())
    <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 16px 20px; margin-bottom: 24px; font-size: 13.5px;">
        <strong style="display: block; margin-bottom: 6px;">Harap periksa isian formulir:</strong>
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Master Form Card -->
<div class="form-master-card">
    <form action="{{ isset($kost) ? route('admin.kosts.update', $kost->id) : route('admin.kosts.store') }}" method="POST" enctype="multipart/form-data" id="kostForm">
        @csrf
        @if(isset($kost))
            @method('PUT')
            <input type="hidden" name="existing_images_submitted" value="1">
        @endif

        <!-- 1. Informasi Kost -->
        <div class="form-section-block">
            <h2 class="form-section-heading">Informasi Kost</h2>

            <div class="form-grid-2col">
                <div>
                    <label class="form-item-label" for="name">Nama Kost <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" id="name" class="form-item-input" 
                           placeholder="Contoh: Kost Podomoro Exclusive Setiabudi" required
                           value="{{ old('name', $kost->name ?? '') }}">
                </div>

                <div>
                    <label class="form-item-label" for="category_id">Kategori <span style="color: #ef4444;">*</span></label>
                    <select name="category_id" id="category_id" class="form-item-select" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $kost->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-item-label" for="price">Harga per Bulan (Rp) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="price" id="price" class="form-item-input" 
                           placeholder="Contoh: 1500000" required min="0" step="10000" max="999999999999"
                           value="{{ old('price', $kost->price ?? '') }}">
                </div>

                <div>
                    <label class="form-item-label" for="address">Alamat / Lokasi Lengkap <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="address" id="address" class="form-item-input" 
                           placeholder="Contoh: Jl. Setiabudi Tengah No. 45, Jakarta Selatan" required
                           value="{{ old('address', $kost->address ?? '') }}">
                </div>

                <div>
                    <label class="form-item-label" for="type">Tipe Penghuni Kost</label>
                    <select name="type" id="type" class="form-item-select">
                        <option value="Campur" {{ old('type', $kost->type ?? 'Campur') == 'Campur' ? 'selected' : '' }}>Campur (Putra & Putri)</option>
                        <option value="Putri" {{ old('type', $kost->type ?? '') == 'Putri' ? 'selected' : '' }}>Khusus Putri (Cewek)</option>
                        <option value="Putra" {{ old('type', $kost->type ?? '') == 'Putra' ? 'selected' : '' }}>Khusus Putra (Cowok)</option>
                    </select>
                </div>

                <div>
                    <label class="form-item-label" for="is_available">Status Ketersediaan</label>
                    <select name="is_available" id="is_available" class="form-item-select">
                        <option value="1" {{ old('is_available', $kost->is_available ?? 1) == 1 ? 'selected' : '' }}>✓ Tersedia (Kamar Kosong / Bisa Dipesan)</option>
                        <option value="0" {{ old('is_available', $kost->is_available ?? 1) == 0 ? 'selected' : '' }}>✕ Penuh (Tidak Tersedia)</option>
                    </select>
                </div>

                <div style="grid-column: span 2;">
                    <label class="form-item-label" for="description">Deskripsi & Gambaran Umum Kost</label>
                    <textarea name="description" id="description" class="form-item-textarea" rows="3"
                              placeholder="Deskripsi fasilitas kamar, lingkungan sekitar hunian, akses strategis jalan raya / kampus...">{{ old('description', $kost->description ?? '') }}</textarea>
                </div>

                <div style="grid-column: span 2;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap; gap: 4px;">
                        <label class="form-item-label" for="rules" style="margin-bottom: 0;">📜 Peraturan & Ketentuan Hunian</label>
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">(Tulis satu aturan per baris atau klik opsi cepat di bawah)</span>
                    </div>
                    <textarea name="rules" id="rules" class="form-item-textarea" rows="4"
                              placeholder="Contoh:
- Tamu menginap wajib konfirmasi kepada pengelola
- Dilarang merokok di dalam kamar ber-AC
- Menjaga ketenangan bersama di atas pukul 22.00 WIB
- Parkir kendaraan roda dua & empat pada area yang telah ditentukan">{{ old('rules', $kost->rules ?? '') }}</textarea>

                    <!-- Quick Preset Rules Tags -->
                    <div style="margin-top: 10px;">
                        <div style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>⚡</span>
                            <span>Opsi Cepat Tambah Aturan (Klik untuk langsung memasukkan):</span>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Tamu menginap wajib konfirmasi kepada pengelola/penjaga kost.')">+ Tamu Wajib Lapor</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Dilarang merokok di dalam kamar ber-AC.')">+ Dilarang Merokok</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Menjaga ketenangan bersama di atas pukul 22.00 WIB.')">+ Jam Tenang > 22.00</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Jam malam gerbang ditutup pukul 23.00 WIB.')">+ Jam Malam 23.00</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Akses kunci gerbang 24 jam bebas.')">+ Bebas Jam Malam (24 Jam)</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Tamu lawan jenis dilarang masuk ke dalam kamar tidur.')">+ Tamu Lawan Jenis Dilarang Masuk</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Dilarang membawa atau memelihara hewan peliharaan.')">+ Dilarang Hewan Peliharaan</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Parkir kendaraan roda dua & empat pada area yang telah ditentukan.')">+ Parkir di Area Khusus</button>
                            <button type="button" class="btn-rule-preset" onclick="addRulePreset('Wajib menjaga kebersihan kamar dan fasilitas bersama.')">+ Jaga Kebersihan Bersama</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="form-divider">

        <!-- 2. Foto Galeri Kost (Multi-Image Support: Tambah Banyak, Hapus Per Foto) -->
        <div class="form-section-block">
            <div style="margin-bottom: 12px;">
                <h2 class="form-section-heading" style="margin: 0 0 4px;">📸 Galeri Foto Kost</h2>
                <p style="font-size: 13px; color: #64748b; margin: 0;">
                    Anda dapat mengunggah <strong>banyak foto sekaligus</strong> (kamar tidur, kamar mandi, tampak depan, dapur, parkiran).
                </p>
            </div>

            <div class="photo-info-banner">
                <span style="font-size: 20px;">💡</span>
                <div>
                    <strong>Tips Foto:</strong> Foto pertama akan menjadi <strong>Foto Sampul (Utama)</strong> di halaman pencarian.
                    <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Format: JPG, JPEG, PNG, WEBP. Maksimal 5MB per foto.</div>
                </div>
            </div>

            @if(isset($kost))
                @php
                    $existingList = !empty($kost->images) && is_array($kost->images) ? $kost->images : ($kost->image ? [$kost->image] : []);
                @endphp

                <!-- Current Existing Photos Management Grid -->
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <span>Foto Saat Ini (<span id="existingCount">{{ count($existingList) }}</span> foto):</span>
                        <span style="font-size: 12px; color: #64748b; font-weight: 600;">Klik tombol ✕ merah pada foto jika ingin menghapusnya</span>
                    </div>

                    <div id="existingGalleryGrid" class="gallery-photo-grid">
                        @forelse($existingList as $idx => $imgPath)
                            @php
                                $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset($imgPath);
                            @endphp
                            <div class="gallery-item-card" id="existingPhotoCard_{{ $idx }}">
                                <input type="hidden" name="existing_images[]" value="{{ $imgPath }}" class="existing-img-input">
                                
                                <div class="gallery-thumb-wrap">
                                    <img src="{{ $imgUrl }}" alt="Foto Kost" class="gallery-thumb-img">
                                    
                                    @if($idx === 0)
                                        <span class="gallery-cover-badge">★ Sampul Utama</span>
                                    @endif

                                    <button type="button" class="gallery-delete-btn" onclick="removeExistingPhoto({{ $idx }})" title="Hapus foto ini dari galeri">
                                        ✕
                                    </button>
                                </div>

                                <div class="gallery-thumb-meta">
                                    <span class="thumb-name">{{ basename($imgPath) }}</span>
                                </div>
                            </div>
                        @empty
                            <div id="emptyExistingMsg" style="grid-column: 1 / -1; padding: 24px; text-align: center; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px; color: #64748b; font-size: 13px;">
                                Belum ada foto yang diunggah. Silakan pilih foto baru di bawah.
                            </div>
                        @endforelse
                    </div>
                </div>
            @endif

            <!-- Upload New Photos Dropzone -->
            <div style="margin-top: 16px;">
                <label class="form-item-label" style="margin-bottom: 8px;">
                    {{ isset($kost) ? 'Unggah Foto Tambahan Baru ke Galeri:' : 'Pilih Banyak Foto untuk Galeri Kost:' }}
                </label>

                <!-- Hidden Multi-file input -->
                <input type="file" name="image_files[]" id="image_files" multiple accept="image/jpeg,image/png,image/jpg,image/webp" style="display: none;" onchange="handleNewImagesUpload(this)">

                <div class="photo-upload-dropzone" onclick="document.getElementById('image_files').click()">
                    <div style="width: 52px; height: 52px; border-radius: 16px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px;">
                        📷
                    </div>
                    <div style="font-size: 15px; font-weight: 800; color: #1e293b;">Klik untuk Pilih Banyak Foto dari Komputer</div>
                    <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;">Anda dapat memilih beberapa file foto sekaligus (Tekan Ctrl / Shift saat memilih file)</div>
                    <span class="btn-select-files">📂 Pilih Berkas Foto</span>
                </div>

                <!-- Preview Grid for Newly Selected Photos -->
                <div id="newPhotosPreviewSection" style="display: none; margin-top: 20px;">
                    <div style="font-size: 14px; font-weight: 800; color: #16a34a; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                        <span>✓ Foto Baru yang Dipilih (<span id="newPhotosCount">0</span> foto):</span>
                    </div>

                    <div id="newPhotosGrid" class="gallery-photo-grid">
                        <!-- Dynamic JS cards rendered here -->
                    </div>
                </div>
            </div>
        </div>

        <hr class="form-divider">

        <!-- 3. Fasilitas Kost -->
        <div class="form-section-block">
            <h2 class="form-section-heading">Fasilitas Kost</h2>

            @php
                $currentFacs = explode(',', old('facilities', $kost->facilities ?? 'WiFi, AC, Kamar Mandi Dalam, Kasur, Lemari, Meja Belajar, Parkir'));
                $currentFacs = array_map('trim', $currentFacs);
                $facilityOptions = [
                    'WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari',
                    'Meja Belajar', 'Dapur', 'Parkir', 'CCTV', 'Lainnya'
                ];
            @endphp

            <div class="facility-checkbox-grid">
                @foreach($facilityOptions as $f)
                    <label class="facility-chip-label">
                        <input type="checkbox" name="facility_list[]" value="{{ $f }}" 
                               {{ in_array($f, $currentFacs) ? 'checked' : '' }} class="facility-checkbox">
                        <span>{{ $f }}</span>
                    </label>
                @endforeach
            </div>
            <input type="hidden" name="facilities" id="hiddenFacilities" value="{{ old('facilities', $kost->facilities ?? '') }}">
        </div>

        <!-- Form Action Buttons -->
        <div class="form-actions-footer">
            <a href="{{ route('admin.kosts.index') }}" class="btn-cancel">
                Batal
            </a>
            <button type="submit" class="btn-submit-kost">
                <span>✓ Simpan & Perbarui Kost</span>
            </button>
        </div>
    </form>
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
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
    }
    .btn-back-link:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .btn-rule-preset {
        padding: 5px 12px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        user-select: none;
    }
    .btn-rule-preset:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
        color: #0f172a;
        transform: translateY(-1px);
    }
    .btn-rule-preset:active {
        transform: translateY(0);
    }

    .form-master-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        padding: 32px 36px;
    }

    .form-section-block {
        margin-bottom: 24px;
    }

    .form-section-heading {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 18px;
        letter-spacing: -0.01em;
    }

    .form-grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .form-grid-2col {
            grid-template-columns: 1fr;
        }
        .form-grid-2col > div[style*="span 2"] {
            grid-column: span 1 !important;
        }
        .form-master-card {
            padding: 20px 18px;
        }
    }

    .form-item-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .form-item-input,
    .form-item-select,
    .form-item-textarea {
        width: 100%;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 12px 16px;
        font-size: 14px;
        color: #0f172a;
        font-family: inherit;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .form-item-input:focus,
    .form-item-select:focus,
    .form-item-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .form-divider {
        border: none;
        border-top: 1px solid #f1f5f9;
        margin: 28px 0;
    }

    .photo-info-banner {
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: #1e40af;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .btn-outline-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #ffffff;
        border: 1.5px solid #2563eb;
        border-radius: 8px;
        color: #2563eb;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-outline-pill:hover {
        background: #eff6ff;
    }

    /* Gallery Grid Styles */
    .gallery-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 16px;
    }

    .gallery-item-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .gallery-item-card:hover {
        border-color: #93c5fd;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.1);
    }

    .gallery-thumb-wrap {
        position: relative;
        width: 100%;
        height: 125px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .gallery-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .gallery-cover-badge {
        position: absolute;
        bottom: 6px;
        left: 6px;
        background: #2563eb;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }

    .gallery-delete-btn {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(220, 38, 38, 0.9);
        color: #ffffff;
        border: none;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all 0.15s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }

    .gallery-delete-btn:hover {
        background: #b91c1c;
        transform: scale(1.1);
    }

    .gallery-thumb-meta {
        padding: 8px 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
        border-top: 1px solid #f1f5f9;
        gap: 6px;
    }

    .thumb-name {
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-family: monospace;
    }

    .btn-thumb-delete {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .btn-thumb-delete:hover {
        background: #fecaca;
    }

    /* Dropzone */
    .photo-upload-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 28px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .photo-upload-dropzone:hover {
        border-color: #2563eb;
        background: #eff6ff;
    }

    .btn-select-files {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 18px;
        background: #2563eb;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    }

    .facility-checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 12px;
    }

    .facility-chip-label {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.15s ease;
    }

    .facility-chip-label:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .facility-checkbox {
        width: 17px;
        height: 17px;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .form-actions-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px solid #f1f5f9;
    }

    .btn-cancel {
        padding: 10px 24px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .btn-submit-kost {
        padding: 12px 32px;
        border-radius: 12px;
        border: none;
        background: #2563eb;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease;
    }
    .btn-submit-kost:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
    }
</style>

<script>
    // 1. Remove existing photo from gallery
    function removeExistingPhoto(idx) {
        const card = document.getElementById('existingPhotoCard_' + idx);
        if (card) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.remove();
                updateExistingCount();
            }, 200);
        }
    }

    function updateExistingCount() {
        const countSpan = document.getElementById('existingCount');
        const cards = document.querySelectorAll('.existing-img-input');
        if (countSpan) {
            countSpan.textContent = cards.length;
        }
        const grid = document.getElementById('existingGalleryGrid');
        if (cards.length === 0 && grid) {
            grid.innerHTML = '<div style="grid-column: 1 / -1; padding: 20px; text-align: center; background: #fff1f2; border: 1px dashed #fecdd3; border-radius: 12px; color: #9f1239; font-size: 13px; font-weight: 600;">Semua foto lama telah dihapus. Pastikan mengunggah foto baru di bawah!</div>';
        }
    }

    // 2. Multi-File Accumulation with DataTransfer & Drag-and-Drop
    const selectedFilesDT = new DataTransfer();

    function handleNewImagesUpload(input) {
        if (!input.files || input.files.length === 0) return;

        // Add newly selected files to the accumulator
        Array.from(input.files).forEach(file => {
            // Check if file is already added (by name and size)
            let exists = false;
            for (let i = 0; i < selectedFilesDT.items.length; i++) {
                const f = selectedFilesDT.items[i].getAsFile();
                if (f && f.name === file.name && f.size === file.size) {
                    exists = true;
                    break;
                }
            }
            if (!exists) {
                selectedFilesDT.items.add(file);
            }
        });

        // Sync input files with accumulator
        input.files = selectedFilesDT.files;
        renderNewPhotosPreview();
    }

    function removeNewSelectedFile(fileIndex) {
        // Create new DataTransfer without the removed file
        const newDT = new DataTransfer();
        for (let i = 0; i < selectedFilesDT.items.length; i++) {
            if (i !== fileIndex) {
                const file = selectedFilesDT.items[i].getAsFile();
                if (file) newDT.items.add(file);
            }
        }

        // Replace selectedFilesDT items
        selectedFilesDT.items.clear();
        for (let i = 0; i < newDT.items.length; i++) {
            selectedFilesDT.items.add(newDT.items[i].getAsFile());
        }

        const input = document.getElementById('image_files');
        if (input) {
            input.files = selectedFilesDT.files;
        }

        renderNewPhotosPreview();
    }

    function renderNewPhotosPreview() {
        const previewSection = document.getElementById('newPhotosPreviewSection');
        const grid = document.getElementById('newPhotosGrid');
        const countSpan = document.getElementById('newPhotosCount');

        if (!grid || !previewSection) return;

        const files = Array.from(selectedFilesDT.files);
        if (countSpan) countSpan.textContent = files.length;

        if (files.length === 0) {
            grid.innerHTML = '';
            previewSection.style.display = 'none';
            return;
        }

        previewSection.style.display = 'block';
        grid.innerHTML = '';

        files.forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'gallery-item-card';
            card.id = 'newPhotoCard_' + index;

            const reader = new FileReader();
            reader.onload = function(e) {
                card.innerHTML = `
                    <div class="gallery-thumb-wrap">
                        <img src="${e.target.result}" alt="${file.name}" class="gallery-thumb-img">
                        <span style="position: absolute; top: 6px; left: 6px; background: #16a34a; color: #ffffff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px; box-shadow: 0 1px 4px rgba(0,0,0,0.3);">
                            + Foto #${index + 1}
                        </span>
                        <button type="button" class="gallery-delete-btn" onclick="removeNewSelectedFile(${index})" title="Batal unggah foto ini">
                            ✕
                        </button>
                    </div>
                    <div class="gallery-thumb-meta">
                        <span class="thumb-name" title="${file.name}">${file.name}</span>
                        <span style="font-size: 10px; color: #64748b; font-weight: 600;">${(file.size / 1024).toFixed(0)} KB</span>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
            grid.appendChild(card);
        });
    }

    // 3. Drag & Drop Support
    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.querySelector('.photo-upload-dropzone');
        const fileInput = document.getElementById('image_files');

        if (dropzone && fileInput) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.style.borderColor = '#2563eb';
                    dropzone.style.background = '#dbeafe';
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.style.borderColor = '#cbd5e1';
                    dropzone.style.background = '#f8fafc';
                }, false);
            });

            dropzone.addEventListener('drop', function(e) {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    handleNewImagesUpload(dt);
                }
            }, false);
        }

        // 4. Sync facilities checkboxes
        const form = document.getElementById('kostForm');
        const checkboxes = document.querySelectorAll('.facility-checkbox');
        const hiddenFacilities = document.getElementById('hiddenFacilities');

        if (form && hiddenFacilities) {
            form.addEventListener('submit', function() {
                const selected = [];
                checkboxes.forEach(cb => {
                    if (cb.checked) selected.push(cb.value);
                });
                if (selected.length > 0) {
                    hiddenFacilities.value = selected.join(', ');
                }
            });
        }
        // 5. Rule Preset Helper
        window.addRulePreset = function(ruleText) {
            const rulesTextarea = document.getElementById('rules');
            if (!rulesTextarea) return;
            let currentVal = rulesTextarea.value.trim();
            if (currentVal.length > 0) {
                if (!currentVal.toLowerCase().includes(ruleText.toLowerCase())) {
                    rulesTextarea.value = currentVal + '\n' + ruleText;
                }
            } else {
                rulesTextarea.value = ruleText;
            }
            rulesTextarea.focus();
        };
    });
</script>
@endsection
