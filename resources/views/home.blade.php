@extends('layouts.app')

@section('title', 'Platform Sewa Kost Modern & Terpercaya di Indonesia')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-badge-wrap">
            <div class="hero-pill-badge">
                <span>✨</span>
                <span>#1 Platform Sewa Kost Pilihan Mahasiswa & Profesional</span>
            </div>
        </div>

        <div class="hero-content">
            <h1 class="hero-title">
                Temukan Kost Nyaman, <br>
                <span class="hero-title-highlight">Hidup Lebih Tenang & Produktif.</span>
            </h1>
            <p class="hero-desc">
                Cari ribuan pilihan kamar kost terverifikasi dengan foto asli, fasilitas lengkap, dan proses booking instan tanpa perantara.
            </p>

            <!-- Search Form Widget -->
            <div class="hero-search-box" id="searchWidget">
                <div class="search-field">
                    <div class="search-icon">📍</div>
                    <div class="search-input-wrap">
                        <label class="search-label" for="searchLocation">Lokasi / Nama Kost</label>
                        <input type="text" id="searchLocation" placeholder="Contoh: Setiabudi, Dago, UGM, SCBD..." autocomplete="off">
                    </div>
                </div>

                <div class="search-field">
                    <div class="search-icon">🏷️</div>
                    <div class="search-input-wrap">
                        <label class="search-label" for="searchType">Tipe Kost</label>
                        <select id="searchType">
                            <option value="">Semua Tipe</option>
                            <option value="Putri">Khusus Putri</option>
                            <option value="Putra">Khusus Putra</option>
                            <option value="Campur">Campur</option>
                        </select>
                    </div>
                </div>

                <div class="search-field">
                    <div class="search-icon">💰</div>
                    <div class="search-input-wrap">
                        <label class="search-label" for="searchPrice">Maksimal Budget</label>
                        <select id="searchPrice">
                            <option value="">Semua Harga</option>
                            <option value="1200000">≤ Rp 1.2 Juta / bln</option>
                            <option value="2000000">≤ Rp 2.0 Juta / bln</option>
                            <option value="3000000">≤ Rp 3.0 Juta / bln</option>
                            <option value="99999999">> Rp 3.0 Juta / bln</option>
                        </select>
                    </div>
                </div>

                <button type="button" id="btnHeroSearch" class="btn btn-primary hero-search-btn">
                    <span>Cari Kamar</span>
                    <span>→</span>
                </button>
            </div>

            <!-- Quick City Filters -->
            <div class="quick-cities">
                <span>Pencarian Populer:</span>
                <button type="button" class="city-pill" data-city="Jakarta">Jakarta Selatan</button>
                <button type="button" class="city-pill" data-city="Bandung">Bandung (Dago)</button>
                <button type="button" class="city-pill" data-city="Yogyakarta">Yogyakarta (UGM)</button>
                <button type="button" class="city-pill" data-city="Surabaya">Surabaya</button>
                <button type="button" class="city-pill" data-city="Semarang">Semarang</button>
                <button type="button" class="city-pill" data-city="BSD">BSD Serpong</button>
            </div>

            <!-- Hero Trust Stats -->
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-icon">🛡️</div>
                    <span><strong>100%</strong> Foto & Lokasi Terverifikasi</span>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">⚡</div>
                    <span><strong>Booking Instan</strong> Konfirmasi Otomatis</span>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">⭐</div>
                    <span><strong>4.9 / 5.0</strong> Dari 12.000+ Ulasan Penghuni</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Catalog Section -->
<section class="section" id="catalog">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Pilihan Terbaik</span>
                <h2 class="section-title">Katalog Kost Rekomendasi</h2>
                <p class="section-subtitle">
                    Menampilkan <strong id="visibleCount">{{ $kosts->count() }}</strong> hunian kost siap huni dan terawat dengan baik
                </p>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs" id="typeFilterTabs">
                <button type="button" class="filter-tab active" data-type="">Semua Kost</button>
                <button type="button" class="filter-tab" data-type="Putri">🌸 Kost Putri</button>
                <button type="button" class="filter-tab" data-type="Putra">⚡ Kost Putra</button>
                <button type="button" class="filter-tab" data-type="Campur">🏡 Campur</button>
            </div>
        </div>

        <!-- Kost Grid -->
        <div class="kost-grid" id="kostListContainer">
            @forelse($kosts as $kost)
                @php
                    $typeClass = match(strtolower($kost->type)) {
                        'putri' => 'badge-type-putri',
                        'putra' => 'badge-type-putra',
                        default => 'badge-type-campur',
                    };
                    $facilities = $kost->facilities_list;
                @endphp
                <article class="kost-card" 
                         data-name="{{ strtolower($kost->name) }}" 
                         data-address="{{ strtolower($kost->address) }}" 
                         data-type="{{ $kost->type }}" 
                         data-price="{{ (int) $kost->price }}">
                    
                    <div class="card-media">
                        <img src="{{ $kost->photo_url }}" class="card-img" alt="{{ $kost->name }}" loading="lazy">
                        
                        <div class="badge-overlay-top">
                            <span class="badge-type {{ $typeClass }}">{{ $kost->type }}</span>
                            <div class="badge-rating">
                                <span class="badge-rating-star">★</span>
                                <span>{{ $kost->rating_score }} ({{ $kost->review_count }})</span>
                            </div>
                        </div>

                        <div class="badge-verified">
                            <span>✓</span>
                            <span>Terverifikasi</span>
                        </div>
                    </div>

                    <div class="card-content">
                        <h3 class="card-title">{{ $kost->name }}</h3>
                        
                        <p class="card-location">
                            <span class="card-location-icon">📍</span>
                            <span>{{ $kost->address }}</span>
                        </p>

                        <div class="card-facilities">
                            @foreach(array_slice($facilities, 0, 3) as $fac)
                                <span class="facility-chip">{{ $fac }}</span>
                            @endforeach
                            @if(count($facilities) > 3)
                                <span class="facility-chip facility-chip-more">+{{ count($facilities) - 3 }} lainnya</span>
                            @endif
                        </div>

                        <div class="card-footer">
                            <div class="price-wrap">
                                <span class="price-tag">Mulai dari</span>
                                <div class="price-value">
                                    Rp {{ number_format($kost->price, 0, ',', '.') }}
                                    <span class="price-unit">/bln</span>
                                </div>
                            </div>
                            <a href="{{ route('kost.detail', $kost->id) }}" class="btn btn-primary card-btn">
                                <span>Lihat Kamar</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">🏠</div>
                    <h3 class="empty-title">Belum ada listing kost tersedia</h3>
                    <p class="empty-desc">Silakan periksa kembali beberapa saat lagi atau hubungi admin untuk mendaftarkan properti baru.</p>
                </div>
            @endforelse

            <!-- No Search Results (Hidden by default, shown by JS when 0 matches) -->
            <div id="noResultsState" class="empty-state" style="display: none;">
                <div class="empty-icon">🔍</div>
                <h3 class="empty-title">Tidak ada kost yang cocok</h3>
                <p class="empty-desc">Coba ubah kata kunci pencarian, filter tipe, atau perluas rentang budget kamu.</p>
                <button type="button" id="btnResetFilters" class="btn btn-outline btn-sm">Reset Semua Filter</button>
            </div>
        </div>
    </div>
</section>

<!-- Value Propositions / Features -->
<section class="section section-alt" id="features">
    <div class="container">
        <div class="section-header-center">
            <span class="section-eyebrow">Kenapa Memilih KostiN</span>
            <h2 class="section-title">Solusi Cerdas & Praktis untuk Kebutuhan Kost Kamu</h2>
            <p class="section-subtitle">
                Kami merancang pengalaman sewa hunian yang aman, transparan, dan bebas dari kerumitan calo atau informasi palsu.
            </p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon-box">⚡</div>
                <h3 class="feature-title">Booking Instan & Pasti</h3>
                <p class="feature-desc">
                    Pilih tanggal masuk, durasi, dan lakukan pembayaran langsung. Kamar langsung terkunci untukmu tanpa perlu menunggu konfirmasi berhari-hari.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon-box">🛡️</div>
                <h3 class="feature-title">100% Foto & Data Asli</h3>
                <p class="feature-desc">
                    Setiap kamar kost telah disurvei dan divalidasi keaslian fasilitasnya oleh tim kurator KostiN. Apa yang kamu lihat adalah yang kamu dapatkan.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon-box">💳</div>
                <h3 class="feature-title">Transaksi Aman & Transparan</h3>
                <p class="feature-desc">
                    Mendukung pembayaran transfer bank dan Virtual Account resmi. Bebas biaya tersembunyi dan bukti pembayaran tercatat rapi secara digital.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon-box">🤝</div>
                <h3 class="feature-title">Customer Care Siaga</h3>
                <p class="feature-desc">
                    Tim bantuan KostiN siap mendampingi mulai dari proses pencarian hingga bantuan saat masa tinggal jika terdapat kendala fasilitas.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section" id="how-it-works">
    <div class="container">
        <div class="section-header-center">
            <span class="section-eyebrow">Alur Sewa</span>
            <h2 class="section-title">3 Langkah Mudah Menemukan Kost Idaman</h2>
            <p class="section-subtitle">
                Proses cepat dan simpel tanpa perlu repot datang survei berkali-kali.
            </p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">🔎</div>
                <h3 class="step-title">Cari & Pilih Kamar</h3>
                <p class="step-desc">
                    Gunakan filter lokasi, tipe kamar, fasilitas AC/WiFi, dan rentang harga sesuai kenyamanan anggaranmu.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">📅</div>
                <h3 class="step-title">Tentukan Tanggal & Bayar</h3>
                <p class="step-desc">
                    Tentukan tanggal mulai sewa serta durasi bulan. Selesaikan pembayaran aman melalui metode favoritmu.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">🔑</div>
                <h3 class="step-title">Check-in & Tempati</h3>
                <p class="step-desc">
                    Tunjukkan bukti digital dari aplikasi KostiN ke penjaga kost pada tanggal masuk dan nikmati hunian barumu!
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section section-alt" id="testimonials">
    <div class="container">
        <div class="section-header-center">
            <span class="section-eyebrow">Testimoni Penghuni</span>
            <h2 class="section-title">Apa Kata Mereka yang Sudah Tinggal?</h2>
            <p class="section-subtitle">
                Cerita nyata dari mahasiswa dan pekerja profesional yang menemukan tempat tinggal terbaik bersama KostiN.
            </p>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-quote">
                        "Dulu cari kost di sekitar SCBD capek banget harus muter-muter pas jam istirahat. Pakai KostiN tinggal filter yang ada parkir mobil & AC, langsung dapet yang pas dan fotonya beneran sesuai kondisi aslinya!"
                    </p>
                </div>
                <div class="testimonial-user">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" class="testimonial-avatar" alt="Anindya Putri">
                    <div>
                        <div class="testimonial-name">Anindya Putri</div>
                        <div class="testimonial-role">Product Designer · Jakarta Selatan</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-quote">
                        "Sebagai maba UGM asal luar Jawa, sempat bingung cari kost aman di Jogja. Untung ada KostiN, pembayarannya transparan dan ada kwitansi digital resmi yang bisa langsung dikirim ke orang tua."
                    </p>
                </div>
                <div class="testimonial-user">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=120&q=80" class="testimonial-avatar" alt="Rizky Pratama">
                    <div>
                        <div class="testimonial-name">Rizky Pratama</div>
                        <div class="testimonial-role">Mahasiswa Teknik UGM · Yogyakarta</div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-quote">
                        "Kost di Bandung deket ITB Dago yang saya sewa lewat KostiN sinyal WiFi-nya kencang banget buat kerja remote dan lingkungan sekitarnya tenang. Proses booking-nya cuma butuh 3 menit!"
                    </p>
                </div>
                <div class="testimonial-user">
                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=120&q=80" class="testimonial-avatar" alt="Farhan Maulana">
                    <div>
                        <div class="testimonial-name">Farhan Maulana</div>
                        <div class="testimonial-role">Software Engineer · Bandung</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Landlord / Mitra CTA Banner -->
<section class="banner-section" id="mitra">
    <div class="container">
        <div class="partner-banner">
            <div>
                <span class="partner-tag">Kemitraan Pemilik Kost</span>
                <h2 class="partner-title">Punya Properti Kost? Maksimalkan Okupansi Bersama KostiN</h2>
                <p class="partner-desc">
                    Gabung dengan ribuan pemilik kost di seluruh Indonesia. Dapatkan calon penyewa berkualitas, kelola pembayaran otomatis, dan pantau ketersediaan kamar tanpa ribet.
                </p>
                <div class="partner-actions">
                    <a href="{{ route('login') }}" class="btn btn-white btn-lg">Daftarkan Kost Sekarang</a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-outline btn-lg" style="color: #ffffff; border-color: rgba(255,255,255,0.3);">
                        <span>Konsultasi Gratis</span>
                        <span>💬</span>
                    </a>
                </div>
            </div>

            <div class="partner-perks">
                <div class="perk-item">
                    <div class="perk-icon">✓</div>
                    <div><strong>Tingkat Okupansi 95%+</strong> dengan ribuan pencari kost aktif tiap hari</div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon">✓</div>
                    <div><strong>Pencatatan Otomatis</strong> invoice & bukti bayar masuk tanpa perlu follow-up manual</div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon">✓</div>
                    <div><strong>Proteksi & Verifikasi</strong> data penyewa resmi dan terdaftar</div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon">✓</div>
                    <div><strong>Bebas Biaya Pendaftaran</strong> untuk listing pertama propertimu</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection