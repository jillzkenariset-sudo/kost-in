@extends('layouts.app')

@section('title', $kost->name . ' - KostiN')

@section('content')
<div class="page">
    <a href="{{ route('explore') }}" class="back-link">
        <span>←</span>
        <span>Kembali ke Pilihan Kost</span>
    </a>

    <div class="detail-grid">
        <!-- Main Column (Left) -->
        <div class="detail-card">
            <div style="position: relative;">
                <img id="mainDetailImage" src="{{ $kost->photo_url }}" class="detail-image" alt="{{ $kost->name }}">
                <div class="badge-overlay-top">
                    @php
                        $typeClass = match(strtolower($kost->type)) {
                            'putri' => 'badge-type-putri',
                            'putra' => 'badge-type-putra',
                            default => 'badge-type-campur',
                        };
                    @endphp
                    <span class="badge-type {{ $typeClass }}">{{ $kost->type }}</span>
                    <div class="badge-rating">
                        <span class="badge-rating-star">★</span>
                        <span>{{ $kost->rating_score }} ({{ $kost->review_count }} Ulasan)</span>
                    </div>
                </div>
            </div>

            @if(count($kost->gallery_photos) > 1)
            <div style="display: flex; gap: 8px; padding: 12px 24px; background: var(--bg-subtle); overflow-x: auto; align-items: center; border-bottom: 1px solid var(--border-light);">
                @foreach($kost->gallery_photos as $index => $gPhoto)
                    <img src="{{ $gPhoto }}" alt="Foto {{ $index + 1 }}" 
                         onclick="document.getElementById('mainDetailImage').src='{{ $gPhoto }}'; document.querySelectorAll('.gallery-thumb-btn').forEach(el => el.style.borderColor = 'transparent'); this.style.borderColor = 'var(--primary)';" 
                         class="gallery-thumb-btn"
                         style="width: 72px; height: 52px; object-fit: cover; border-radius: var(--radius-sm); cursor: pointer; border: 2px solid {{ $index === 0 ? 'var(--primary)' : 'transparent' }}; transition: all 0.2s ease; flex-shrink: 0;">
                @endforeach
            </div>
            @endif

            <div class="detail-body">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 8px;">
                    <h1 class="section-title" style="font-size: 26px; margin: 0;">{{ $kost->name }}</h1>
                    <a href="https://maps.google.com/?q={{ urlencode($kost->address) }}" target="_blank" class="btn btn-outline btn-sm" style="flex-shrink: 0;">
                        📍 Buka Peta
                    </a>
                </div>
                
                <p class="card-location" style="font-size: 14px; margin-bottom: 24px;">
                    <span class="card-location-icon">📍</span>
                    <span>{{ $kost->address }}</span>
                </p>

                @if(!empty($kost->description))
                <!-- Description Section -->
                <div style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-light);">
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--secondary); margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                        <span>📝</span>
                        <span>Deskripsi & Informasi Hunian</span>
                    </h3>
                    <p style="color: var(--text-muted); font-size: 14px; line-height: 1.7; margin: 0; white-space: pre-line;">{{ $kost->description }}</p>
                </div>
                @endif

                <!-- Facilities Section -->
                <h3 style="font-size: 17px; font-weight: 700; color: var(--secondary); margin-bottom: 12px;">Fasilitas Kamar & Bangunan</h3>
                <div class="fac-grid">
                    @foreach($kost->facilities_list as $facility)
                    <div class="fac-item">
                        <span style="color: var(--accent); font-weight: 800;">✓</span>
                        <span>{{ $facility }}</span>
                    </div>
                    @endforeach
                </div>


                <!-- Rules Section -->
                <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border-light);">
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--secondary); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                        <span>📋</span>
                        <span>Peraturan & Ketentuan Hunian</span>
                    </h3>
                    <ul style="color: var(--text-muted); font-size: 14px; line-height: 1.8; padding-left: 20px; margin: 0;">
                        @forelse($kost->rules_list as $rule)
                            <li style="margin-bottom: 6px;">{{ $rule }}</li>
                        @empty
                            <li style="margin-bottom: 6px;">Tamu menginap wajib konfirmasi kepada pengelola/penjaga kost.</li>
                            <li style="margin-bottom: 6px;">Dilarang merokok di dalam kamar ber-AC.</li>
                            <li style="margin-bottom: 6px;">Menjaga ketenangan bersama di atas pukul 22.00 WIB.</li>
                            <li style="margin-bottom: 6px;">Parkir kendaraan roda dua & empat pada area yang telah ditentukan.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Reviews & Rating Section -->
                <div id="reviews-section" style="margin-top: 36px; padding-top: 28px; border-top: 1px solid var(--border-light);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: var(--secondary); margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                                <span>⭐ Ulasan & Rating Penghuni</span>
                            </h3>
                            <p style="color: var(--text-muted); font-size: 13.5px; margin: 0;">
                                Ulasan nyata dan terverifikasi dari penyewa hunian {{ $kost->name }}.
                            </p>
                        </div>
                        <span class="badge-rating" style="padding: 6px 12px; font-size: 13px;">
                            <span class="badge-rating-star">★</span>
                            <strong>{{ $kost->rating_score }}</strong> / 5.0 ({{ $kost->review_count }} Ulasan)
                        </span>
                    </div>

                    @if(session('success'))
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
                            <span>✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 20px; font-size: 13.5px;">
                            <ul style="margin: 0; padding-left: 16px;">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Rating Overview Stats -->
                    <div class="review-stats-grid">
                        <div class="review-score-box">
                            <div class="review-score-number">{{ $kost->rating_score }}</div>
                            <div class="review-score-stars">
                                @php
                                    $scoreRound = round((float)$kost->rating_score);
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="color: {{ $i <= $scoreRound ? '#f59e0b' : '#cbd5e1' }}; font-size: 20px;">★</span>
                                @endfor
                            </div>
                            <div style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">
                                {{ $kost->review_count }} Total Ulasan Terverifikasi
                            </div>
                        </div>

                        <div class="review-breakdown-box">
                            @php $breakdown = $kost->rating_breakdown; @endphp
                            @foreach($breakdown as $star => $data)
                                <div class="breakdown-row">
                                    <span class="breakdown-label">{{ $star }} ★</span>
                                    <div class="breakdown-bar-bg">
                                        <div class="breakdown-bar-fill" style="width: {{ $data['percentage'] }}%;"></div>
                                    </div>
                                    <span class="breakdown-count">{{ $data['count'] }} ({{ $data['percentage'] }}%)</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Add / Edit Review Form -->
                    <div class="review-form-card" style="margin-top: 24px;">
                        @if(auth()->check())
                            @if($userReview)
                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: 18px 20px; display: flex; align-items: flex-start; gap: 14px;">
                                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #22c55e; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; font-weight: 800;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 style="font-size: 15.5px; font-weight: 800; color: #15803d; margin-bottom: 4px;">
                                            Anda Sudah Memberikan Rating & Ulasan
                                        </h4>
                                        <p style="font-size: 13px; color: #166534; margin: 0 0 10px; line-height: 1.5;">
                                            Terima kasih! Ulasan Anda telah tersimpan secara permanen untuk membantu calon penghuni lainnya. Ulasan yang sudah dikirim tidak dapat diubah kembali.
                                        </p>
                                        <div style="display: inline-flex; align-items: center; gap: 8px; background: #ffffff; padding: 4px 14px; border-radius: 9999px; border: 1px solid #bbf7d0; font-size: 13px; font-weight: 700; color: #15803d;">
                                            <span>Rating yang Anda Berikan:</span>
                                            <span style="color: #f59e0b; font-size: 15px;">★</span>
                                            <span>{{ $userReview->rating }}.0 / 5.0</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <h4 style="font-size: 16px; font-weight: 800; color: var(--secondary); margin-bottom: 6px;">
                                    <span>Beri Rating & Tulis Ulasan Anda</span>
                                </h4>
                                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                                    Pendapat dan pengalamanmu sangat membantu calon penghuni lain memilih hunian yang tepat. Ulasan yang dikirim bersifat permanen.
                                </p>

                                <form action="{{ route('kost.review.store', $kost->id) }}" method="POST">
                                    @csrf
                                    <!-- Interactive Star Rating Input -->
                                    <div class="form-group" style="margin-bottom: 14px;">
                                        <label class="form-label" style="margin-bottom: 6px;">Pilih Bintang Rating (1 - 5): <span style="color: #e11d48;">*</span></label>
                                        
                                        <div class="star-rating-widget" id="starRatingWidget">
                                            <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}" required>
                                            <div class="stars-interactive" id="starsContainer">
                                                @for($s = 1; $s <= 5; $s++)
                                                    <button type="button" class="star-btn {{ $s <= old('rating', 5) ? 'active' : '' }}" data-value="{{ $s }}" title="{{ $s }} Bintang">
                                                        ★
                                                    </button>
                                                @endfor
                                            </div>
                                            <span id="starRatingLabel" class="star-rating-text">
                                                🤩 Sangat Bagus & Memuaskan
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Review Comment Input -->
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label class="form-label" for="reviewComment">
                                            <span class="form-label-title">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                                <span>Ulasan / Testimoni Anda</span>
                                            </span>
                                            <span class="form-label-hint">(Opsional)</span>
                                        </label>
                                        <textarea 
                                            name="comment" 
                                            id="reviewComment" 
                                            rows="4" 
                                            class="form-control" 
                                            placeholder="Ceritakan pengalaman Anda tinggal di sini... (Kondisi kamar, kebersihan, fasilitas WiFi, keramahan pengelola, kenyamanan lingkungan, dll)" 
                                            maxlength="1000" 
                                            style="font-size: 14px; min-height: 110px;">{{ old('comment') }}</textarea>
                                        <div class="form-footer-meta">
                                            <span>💡 Ulasan yang informatif membantu calon penghuni lainnya.</span>
                                            <span class="char-counter" id="reviewCharCounter">0 / 1.000 karakter</span>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 700; padding: 11px 24px; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 2L11 13"></path><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                        <span>Kirim Rating & Ulasan</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                                <div>
                                    <h4 style="font-size: 15px; font-weight: 700; color: var(--secondary); margin-bottom: 4px;">Ingin memberi ulasan & rating untuk kost ini?</h4>
                                    <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Silakan masuk ke akun Anda untuk membagikan pengalaman tinggal.</p>
                                </div>
                                <a href="{{ route('login') }}" class="btn btn-outline btn-sm">
                                    🔑 Masuk untuk Beri Ulasan
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Reviews List -->
                    <div style="margin-top: 30px;">
                        <h4 style="font-size: 16px; font-weight: 800; color: var(--secondary); margin-bottom: 16px;">
                            Daftar Ulasan Penghuni ({{ $kost->reviews->count() }})
                        </h4>

                        @if($kost->reviews->isEmpty())
                            <div style="text-align: center; padding: 36px 20px; background: var(--bg-subtle); border-radius: var(--radius-md); border: 1px dashed var(--border-light);">
                                <div style="font-size: 32px; margin-bottom: 8px;">💬</div>
                                <div style="font-weight: 700; color: var(--secondary); font-size: 14px;">Belum Ada Ulasan</div>
                                <p style="color: var(--text-muted); font-size: 13px; margin: 4px 0 0;">Jadilah penghuni pertama yang memberikan rating & ulasan untuk hunian ini!</p>
                            </div>
                        @else
                            <div class="reviews-list-container">
                                @foreach($kost->reviews as $review)
                                    <div class="review-item-card" style="background: #ffffff; border: 1px solid var(--border-light); border-radius: 14px; padding: 18px; margin-bottom: 14px;">
                                        <div class="review-header">
                                            <div class="review-author-wrap">
                                                <div class="review-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: #eff6ff; color: #2563eb; font-weight: 800;">
                                                    @if($review->user && $review->user->avatar_url)
                                                        <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                    @else
                                                        {{ strtoupper(substr($review->user->name ?? 'User', 0, 1)) }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="review-author-name">
                                                        {{ $review->user->name ?? 'Pengguna KostiN' }}
                                                        @if(auth()->check() && auth()->id() === $review->user_id)
                                                            <span class="user-review-badge">Ulasan Anda</span>
                                                        @endif
                                                    </div>
                                                    <div class="review-date">
                                                        {{ $review->created_at ? $review->created_at->diffForHumans() : 'Baru saja' }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="review-stars-badge">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <span style="color: {{ $i <= $review->rating ? '#f59e0b' : '#cbd5e1' }};">★</span>
                                                @endfor
                                                <span style="font-size: 12.5px; font-weight: 700; margin-left: 4px; color: var(--secondary);">{{ $review->rating }}.0</span>
                                            </div>
                                        </div>

                                        @if($review->comment)
                                            <p class="review-comment-text" style="font-size: 13.5px; color: #334155; margin: 10px 0 0; line-height: 1.6;">
                                                "{{ $review->comment }}"
                                            </p>
                                        @else
                                            <p class="review-comment-text" style="color: var(--text-subtle); font-style: italic; font-size: 13px; margin: 8px 0 0;">
                                                (Pengguna hanya memberikan rating bintang tanpa komentar ulasan tertulis)
                                            </p>
                                        @endif

                                        <!-- Respon / Balasan Admin Pengelola -->
                                        @if($review->admin_reply)
                                            <div style="margin-top: 12px; background: #f8fafc; border-left: 3px solid #2563eb; border-radius: 0 10px 10px 0; padding: 10px 14px; font-size: 13px;">
                                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                                                    <div style="display: flex; align-items: center; gap: 6px; font-weight: 700; color: #2563eb; font-size: 12.5px;">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                        <span>Respon Pengelola KostiN</span>
                                                    </div>
                                                    <span style="font-size: 11px; color: #64748b;">{{ $review->replied_at ? $review->replied_at->diffForHumans() : '' }}</span>
                                                </div>
                                                <p style="margin: 0; color: #334155; line-height: 1.5;">{{ $review->admin_reply }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Booking Widget (Right) -->
        <div>
            <div class="booking-box">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 16px;">
                    <div>
                        <span style="font-size: 12px; color: var(--text-muted); display: block;">Mulai dari</span>
                        <span class="price-value" style="font-size: 26px;">Rp {{ number_format($kost->price, 0, ',', '.') }}</span>
                        <span class="price-period">/bulan</span>
                    </div>
                    <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: var(--radius-full);">
                        Tersedia
                    </span>
                </div>

                @if(auth()->check())
                <form action="{{ route('booking.review', $kost->id) }}" method="GET">
                    <div class="form-group">
                        <label class="form-label" for="start_date">Tanggal Mulai Sewa (Check-in)</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="duration">Durasi Sewa (Bulan)</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="number" name="duration" id="duration" class="form-control" required min="1" max="60" value="1" placeholder="Masukkan jumlah bulan (cth: 1, 3, 6, 12)" style="padding-right: 70px;">
                            <span style="position: absolute; right: 14px; color: var(--text-muted); font-size: 13px; font-weight: 700; pointer-events: none;">Bulan</span>
                        </div>
                    </div>

                    <div style="background: var(--bg-subtle); padding: 14px; border-radius: var(--radius-md); margin-bottom: 20px; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="color: var(--text-muted);">Sewa Kamar:</span>
                            <span id="labelSubtotal" style="font-weight: 600;">Rp {{ number_format($kost->price, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: var(--text-muted);">Biaya Layanan KostiN:</span>
                            <span style="color: var(--accent); font-weight: 700;">GRATIS (Rp 0)</span>
                        </div>
                        <div style="border-top: 1px dashed var(--border-light); padding-top: 8px; display: flex; justify-content: space-between; font-size: 15px; font-weight: 800; color: var(--secondary);">
                            <span>Estimasi Total:</span>
                            <span id="labelTotal" style="color: var(--primary);">Rp {{ number_format($kost->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="height: 48px; font-size: 16px; font-weight: 800; letter-spacing: 0.2px;">
                        Pesan
                    </button>
                </form>
                @else
                <div style="background: var(--bg-subtle); border-radius: var(--radius-md); padding: 20px; text-align: center;">
                    <p style="color: var(--text-muted); font-size: 13.5px; margin-bottom: 16px;">
                        Silakan masuk atau daftar akun terlebih dahulu untuk melanjutkan proses sewa kamar ini.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-block" style="margin-bottom: 10px;">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-block">
                        Daftar Akun Baru
                    </a>
                </div>
                @endif

                <div style="margin-top: 20px; font-size: 12px; color: var(--text-subtle); line-height: 1.5; text-align: center;">
                    🔒 Jaminan Transaksi Aman KostiN Protection & Verifikasi Resmi Pengelola.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePrice = {{ $kost->price }};
    const durationInput = document.getElementById('duration');
    const labelSubtotal = document.getElementById('labelSubtotal');
    const labelTotal = document.getElementById('labelTotal');

    function calculateTotal() {
        if (!durationInput) return;
        let months = parseInt(durationInput.value, 10);
        if (isNaN(months) || months < 1) {
            months = 1;
        }
        const total = basePrice * months;
        const formatted = 'Rp ' + total.toLocaleString('id-ID');
        if (labelSubtotal) labelSubtotal.textContent = formatted;
        if (labelTotal) labelTotal.textContent = formatted;
    }

    if (durationInput) {
        durationInput.addEventListener('input', calculateTotal);
        durationInput.addEventListener('change', calculateTotal);
        durationInput.addEventListener('keyup', calculateTotal);
    }

    // Interactive Star Rating Logic
    const starsContainer = document.getElementById('starsContainer');
    const ratingInput = document.getElementById('ratingInput');
    const starLabel = document.getElementById('starRatingLabel');

    if (starsContainer && ratingInput) {
        const starButtons = starsContainer.querySelectorAll('.star-btn');
        const labels = {
            1: '😡 1.0 - Sangat Buruk',
            2: '🙁 2.0 - Kurang Memuaskan',
            3: '😐 3.0 - Cukup',
            4: '😊 4.0 - Bagus & Nyaman',
            5: '🤩 5.0 - Sangat Bagus & Memuaskan'
        };

        function renderStars(val) {
            starButtons.forEach(btn => {
                const starVal = parseInt(btn.getAttribute('data-value'), 10);
                if (starVal <= val) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            if (starLabel && labels[val]) {
                starLabel.textContent = labels[val];
            }
        }

        starButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const val = parseInt(this.getAttribute('data-value'), 10);
                ratingInput.value = val;
                renderStars(val);
            });

            btn.addEventListener('mouseenter', function () {
                const hoverVal = parseInt(this.getAttribute('data-value'), 10);
                renderStars(hoverVal);
            });
        });

        starsContainer.addEventListener('mouseleave', function () {
            const currentVal = parseInt(ratingInput.value, 10) || 5;
            renderStars(currentVal);
        });
    }

    // Dynamic Character Counter for Review Textarea
    const reviewComment = document.getElementById('reviewComment');
    const reviewCharCounter = document.getElementById('reviewCharCounter');

    if (reviewComment && reviewCharCounter) {
        function updateCounter() {
            const len = reviewComment.value.length;
            const max = reviewComment.getAttribute('maxlength') || 1000;
            reviewCharCounter.textContent = `${len.toLocaleString('id-ID')} / ${parseInt(max).toLocaleString('id-ID')} karakter`;
            if (len >= max * 0.9) {
                reviewCharCounter.classList.add('near-limit');
            } else {
                reviewCharCounter.classList.remove('near-limit');
            }
        }
        
        reviewComment.addEventListener('input', updateCounter);
        reviewComment.addEventListener('keyup', updateCounter);
        updateCounter(); // Initial count
    }
});
</script>
@endsection
