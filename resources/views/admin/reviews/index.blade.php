@extends('admin.layout')

@section('title', 'Kelola Ulasan & Rating Kost')
@section('breadcrumb', 'Ulasan & Rating')

@section('content')
<!-- Header Area -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 6px; letter-spacing: -0.02em;">
            Ulasan & Rating Penghuni
        </h1>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Pantau kepuasan penyewa, reputasi kamar kost, dan berikan tanggapan resmi pengelola secara langsung.
        </p>
    </div>
</div>

@if(session('success'))
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 14px; padding: 14px 18px; margin-bottom: 24px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.08);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- 4 Modern Stat Summary Cards -->
<div class="stats-overview-grid">
    <!-- 1. Total Ulasan -->
    <div class="review-stat-card">
        <div class="review-stat-icon-wrap icon-blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        </div>
        <div>
            <div class="review-stat-title">Total Ulasan</div>
            <div class="review-stat-num">{{ $totalReviews }}</div>
            <div class="review-stat-sub">Dari seluruh penyewa</div>
        </div>
    </div>

    <!-- 2. Rata-Rata Rating -->
    <div class="review-stat-card">
        <div class="review-stat-icon-wrap icon-yellow">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
        </div>
        <div>
            <div class="review-stat-title">Skor Kepuasan</div>
            <div class="review-stat-num" style="color: #b45309; display: flex; align-items: baseline; gap: 4px;">
                <span>{{ $avgRating }}</span>
                <span style="font-size: 14px; font-weight: 600; color: #94a3b8;">/ 5.0</span>
            </div>
            <div class="star-rating-mini">
                @for($s = 1; $s <= 5; $s++)
                    <span style="color: {{ $s <= round($avgRating) ? '#f59e0b' : '#cbd5e1' }};">★</span>
                @endfor
            </div>
        </div>
    </div>

    <!-- 3. Belum Dibalas -->
    <div class="review-stat-card">
        <div class="review-stat-icon-wrap icon-orange">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <div>
            <div class="review-stat-title">Menunggu Balasan</div>
            <div class="review-stat-num" style="color: #d97706;">{{ $unrepliedCount }}</div>
            <div class="review-stat-sub" style="color: #d97706; font-weight: 700;">Perlu tanggapan admin</div>
        </div>
    </div>

    <!-- 4. Sudah Dibalas -->
    <div class="review-stat-card">
        <div class="review-stat-icon-wrap icon-green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <div>
            <div class="review-stat-title">Telah Dibalas</div>
            <div class="review-stat-num" style="color: #059669;">{{ $totalReviews - $unrepliedCount }}</div>
            <div class="review-stat-sub" style="color: #059669; font-weight: 700;">Tanggapan terkirim</div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="review-filter-box">
    <form action="{{ route('admin.reviews.index') }}" method="GET" style="display: flex; gap: 14px; flex-wrap: wrap; width: 100%;">
        <!-- Search Input -->
        <div class="filter-input-wrap" style="flex: 2; min-width: 240px;">
            <span class="filter-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama penyewa, nama kost, atau kata ulasan..." class="filter-control-input">
        </div>

        <!-- Kost Dropdown -->
        <div style="flex: 1.3; min-width: 180px;">
            <select name="kost_id" class="filter-control-dropdown" onchange="this.form.submit()">
                <option value="">Semua Hunian Kost</option>
                @foreach($allKosts as $k)
                    <option value="{{ $k->id }}" {{ request('kost_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Rating Dropdown -->
        <div style="flex: 1; min-width: 160px;">
            <select name="rating" class="filter-control-dropdown" onchange="this.form.submit()">
                <option value="">Semua Rating</option>
                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>★★★★★ (5 Bintang)</option>
                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>★★★★☆ (4 Bintang)</option>
                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>★★★☆☆ (3 Bintang)</option>
                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>★★☆☆☆ (2 Bintang)</option>
                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>★☆☆☆☆ (1 Bintang)</option>
            </select>
        </div>

        <!-- Status Balasan Dropdown -->
        <div style="flex: 1.1; min-width: 170px;">
            <select name="status" class="filter-control-dropdown" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="unreplied" {{ request('status') === 'unreplied' ? 'selected' : '' }}>⏳ Belum Dibalas</option>
                <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>✓ Sudah Dibalas</option>
            </select>
        </div>

        @if(request()->hasAny(['q', 'kost_id', 'rating', 'status']))
            <a href="{{ route('admin.reviews.index') }}" class="btn-filter-reset-btn">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Reviews Cards List -->
<div style="display: flex; flex-direction: column; gap: 18px;">
    @forelse($reviews as $review)
        @php
            $u = $review->user;
            $k = $review->kost;
            $starColor = match($review->rating) {
                5 => '#15803d',
                4 => '#2563eb',
                3 => '#d97706',
                default => '#dc2626',
            };
            $starBg = match($review->rating) {
                5 => '#f0fdf4',
                4 => '#eff6ff',
                3 => '#fefce8',
                default => '#fef2f2',
            };
            $starBorder = match($review->rating) {
                5 => '#bbf7d0',
                4 => '#bfdbfe',
                3 => '#fef08a',
                default => '#fecaca',
            };
            $ratingLabel = match($review->rating) {
                5 => 'Luar Biasa',
                4 => 'Sangat Bagus',
                3 => 'Cukup',
                2 => 'Kurang Memuaskan',
                default => 'Sangat Buruk',
            };
        @endphp
        <div class="review-item-card-admin">
            <!-- Top Header: User Profile & Rating Badge -->
            <div class="review-card-header">
                <!-- User Identity -->
                <div class="review-user-info-box">
                    <div class="review-user-avatar">
                        @if($u && $u->avatar_url)
                            <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}">
                        @else
                            {{ strtoupper(substr($u->name ?? 'User', 0, 2)) }}
                        @endif
                    </div>

                    <div>
                        <div class="review-user-name-row">
                            <h3 class="review-user-name">{{ $u->name ?? 'Penyewa #' . $review->user_id }}</h3>
                            <span class="review-verified-badge">Penyewa Terverifikasi</span>
                        </div>
                        <div class="review-kost-meta">
                            <span>Kost:</span>
                            <a href="{{ route('kost.detail', $k->id ?? 1) }}" target="_blank" class="review-kost-link">
                                {{ $k->name ?? 'Kost #' . $review->kost_id }}
                            </a>
                            <span class="review-meta-dot">•</span>
                            <span>{{ $review->created_at ? $review->created_at->format('d M Y, H:i') : '-' }} WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Star Rating Badge & Delete Action -->
                <div class="review-rating-actions-box">
                    <div class="review-star-pill" style="background: {{ $starBg }}; border-color: {{ $starBorder }}; color: {{ $starColor }};">
                        <span style="color: #f59e0b; font-size: 15px;">★</span>
                        <span>{{ $review->rating }}.0</span>
                        <span class="review-star-sentiment">({{ $ratingLabel }})</span>
                    </div>

                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan dari {{ addslashes($u->name ?? 'User') }}?');" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-review-delete-btn" title="Hapus Ulasan">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Comment Bubble -->
            <div class="review-comment-bubble">
                <div style="display: flex; gap: 12px; align-items: flex-start;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <div style="flex: 1;">
                        @if($review->comment)
                            <p class="review-comment-content">
                                "{{ $review->comment }}"
                            </p>
                        @else
                            <p class="review-comment-empty">
                                (Penyewa memberikan rating {{ $review->rating }} bintang tanpa menyertakan pesan ulasan tertulis)
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Admin Reply Thread -->
            @if($review->admin_reply)
                <div class="admin-reply-thread-box">
                    <div class="admin-reply-thread-header">
                        <div class="admin-reply-thread-title">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Tanggapan Resmi Pengelola KostiN</span>
                        </div>
                        <span class="admin-reply-time">{{ $review->replied_at ? $review->replied_at->format('d M Y, H:i') : '' }} WIB</span>
                    </div>
                    <p class="admin-reply-text">
                        {{ $review->admin_reply }}
                    </p>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="button" onclick="openReplyModal({{ $review->id }}, '{{ addslashes($review->user->name ?? 'User') }}', '{{ addslashes($review->admin_reply) }}')" class="btn-edit-reply-btn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        <span>Ubah Balasan</span>
                    </button>
                </div>
            @else
                <div class="review-card-footer-action">
                    <div class="unreplied-indicator">
                        <span class="unreplied-dot"></span>
                        <span class="unreplied-text">Belum Dibalas Pengelola</span>
                    </div>
                    <button type="button" onclick="openReplyModal({{ $review->id }}, '{{ addslashes($review->user->name ?? 'User') }}', '')" class="btn-reply-action-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        <span>Balas Ulasan Ini</span>
                    </button>
                </div>
            @endif
        </div>
    @empty
        <div class="empty-reviews-state">
            <div class="empty-reviews-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            </div>
            <div class="empty-reviews-title">Belum Ada Ulasan Masuk</div>
            <p class="empty-reviews-desc">Ulasan dan testimoni rating dari para penyewa kost akan tampil di sini secara otomatis.</p>
        </div>
    @endforelse

    <!-- Pagination -->
    <div class="custom-pagination-wrap" style="margin-top: 10px;">
        {{ $reviews->links('pagination::bootstrap-4') }}
    </div>
</div>

<!-- Modal Balas Ulasan -->
<div id="replyModal" class="reply-modal-backdrop" onclick="closeReplyModal()">
    <div class="reply-modal-container" onclick="event.stopPropagation()">
        <div class="reply-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="reply-modal-icon-badge">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </div>
                <div>
                    <h4 class="reply-modal-title">Balas Ulasan Penghuni</h4>
                    <div id="replyModalUserSubtitle" class="reply-modal-subtitle">Untuk penyewa</div>
                </div>
            </div>
            <button type="button" onclick="closeReplyModal()" class="reply-modal-close-btn">✕</button>
        </div>

        <!-- Quick Template Buttons -->
        <div style="margin-bottom: 16px;">
            <span style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.03em;">Template Balasan Instan:</span>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <button type="button" onclick="insertTemplate('Terima kasih banyak atas ulasan dan rating positifnya! Senang bisa memberikan pengalaman tinggal yang nyaman di hunian KostiN.')" class="btn-template-chip">
                    + Terima Kasih Positif
                </button>
                <button type="button" onclick="insertTemplate('Terima kasih atas masukannya. Kami mohon maaf atas kendala yang dialami dan akan segera menindaklanjuti untuk perbaikan fasilitas ke depan.')" class="btn-template-chip">
                    + Respon Evaluasi
                </button>
            </div>
        </div>

        <form id="replyModalForm" action="" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label for="replyTextarea" class="reply-textarea-label">
                    Teks Balasan Resmi Admin:
                </label>
                <textarea name="admin_reply" id="replyTextarea" rows="4" class="reply-textarea-input" placeholder="Tuliskan ucapan terima kasih atau tanggapan ramah atas ulasan penyewa..." required></textarea>
                <span class="reply-textarea-hint">
                    Balasan ini akan tampil secara publik di halaman detail kost dan dapat dibaca oleh seluruh calon penyewa.
                </span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeReplyModal()" class="btn-modal-cancel">
                    Batal
                </button>
                <button type="submit" class="btn-modal-submit">
                    Kirim Balasan Resmi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Stats Overview Grid */
    .stats-overview-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .review-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .review-stat-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-yellow { background: #fefce8; color: #ca8a04; }
    .icon-orange { background: #fff7ed; color: #ea580c; }
    .icon-green { background: #ecfdf5; color: #059669; }

    .review-stat-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .review-stat-num {
        font-size: 26px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
        margin: 2px 0;
    }

    .review-stat-sub {
        font-size: 12px;
        color: #64748b;
    }

    .star-rating-mini {
        display: flex;
        gap: 2px;
        font-size: 12px;
    }

    /* Filter Bar Box */
    .review-filter-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .filter-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .filter-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        pointer-events: none;
        display: flex;
        align-items: center;
    }

    .filter-control-input {
        width: 100%;
        height: 44px;
        padding: 0 16px 0 42px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13.5px;
        color: #0f172a;
        background: #f8fafc;
        outline: none;
        transition: all 0.2s ease;
    }

    .filter-control-input:focus {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .filter-control-dropdown {
        width: 100%;
        height: 44px;
        padding: 0 36px 0 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13.5px;
        color: #0f172a;
        background: #f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 12px center;
        appearance: none;
        outline: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .filter-control-dropdown:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .btn-filter-reset-btn {
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        background: #ffffff;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-filter-reset-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* Review Item Card */
    .review-item-card-admin {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .review-item-card-admin:hover {
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
    }

    .review-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .review-user-info-box {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .review-user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        background: #2563eb;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        flex-shrink: 0;
    }

    .review-user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .review-user-name-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .review-user-name {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .review-verified-badge {
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
    }

    .review-kost-meta {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .review-kost-link {
        font-weight: 800;
        color: #2563eb;
        text-decoration: none;
    }

    .review-meta-dot {
        color: #cbd5e1;
    }

    .review-rating-actions-box {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .review-star-pill {
        padding: 6px 14px;
        border-radius: 9999px;
        border-width: 1px;
        border-style: solid;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 13.5px;
    }

    .review-star-sentiment {
        font-size: 12px;
        font-weight: 600;
        opacity: 0.9;
    }

    .btn-review-delete-btn {
        background: #ffffff;
        border: 1px solid #fecaca;
        color: #dc2626;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .btn-review-delete-btn:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* Comment Bubble */
    .review-comment-bubble {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        margin-bottom: 16px;
    }

    .review-comment-content {
        font-size: 14px;
        color: #1e293b;
        margin: 0;
        line-height: 1.65;
        font-weight: 500;
    }

    .review-comment-empty {
        font-size: 13.5px;
        color: #94a3b8;
        margin: 0;
        font-style: italic;
    }

    /* Admin Reply Thread Box */
    .admin-reply-thread-box {
        background: #f0f7ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 0 14px 14px 0;
        padding: 16px 18px;
        margin-bottom: 14px;
    }

    .admin-reply-thread-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .admin-reply-thread-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #1d4ed8;
    }

    .admin-reply-time {
        font-size: 11.5px;
        color: #64748b;
    }

    .admin-reply-text {
        font-size: 13.5px;
        color: #1e3a8a;
        margin: 0;
        line-height: 1.6;
    }

    .btn-edit-reply-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 12.5px;
        padding: 7px 16px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-edit-reply-btn:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: #eff6ff;
    }

    /* Unreplied & Action Footer */
    .review-card-footer-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 4px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .unreplied-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .unreplied-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #f59e0b;
    }

    .unreplied-text {
        font-size: 12.5px;
        color: #b45309;
        font-weight: 700;
    }

    .btn-reply-action-primary {
        background: #2563eb;
        color: #ffffff;
        border: none;
        font-size: 13px;
        padding: 9px 20px;
        border-radius: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-reply-action-primary:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    }

    /* Empty State */
    .empty-reviews-state {
        text-align: center;
        padding: 56px 20px;
        background: #ffffff;
        border-radius: 18px;
        border: 1px dashed #cbd5e1;
        color: #64748b;
    }

    .empty-reviews-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        color: #94a3b8;
    }

    .empty-reviews-title {
        font-weight: 800;
        font-size: 16px;
        color: #0f172a;
    }

    .empty-reviews-desc {
        font-size: 13.5px;
        margin: 6px 0 0;
        color: #64748b;
    }

    /* Reply Modal Backdrop & Box */
    .reply-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(4px);
        z-index: 9999;
        place-items: center;
        padding: 20px;
    }

    .reply-modal-container {
        background: #ffffff;
        border-radius: 20px;
        max-width: 540px;
        width: 100%;
        padding: 26px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.3);
    }

    .reply-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .reply-modal-icon-badge {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .reply-modal-title {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .reply-modal-subtitle {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .reply-modal-close-btn {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #94a3b8;
        padding: 4px;
    }

    .btn-template-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        color: #334155;
        transition: all 0.15s ease;
    }

    .btn-template-chip:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    .reply-textarea-label {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        display: block;
    }

    .reply-textarea-input {
        width: 100%;
        padding: 12px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.55;
        min-height: 110px;
        color: #0f172a;
        background: #f8fafc;
        outline: none;
        resize: vertical;
        transition: all 0.2s ease;
    }

    .reply-textarea-input:focus {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .reply-textarea-hint {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 6px;
        display: block;
    }

    .btn-modal-cancel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .btn-modal-submit {
        background: #2563eb;
        border: none;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        padding: 10px 24px;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        transition: all 0.2s ease;
    }

    .btn-modal-submit:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    @media (max-width: 1024px) {
        .stats-overview-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .stats-overview-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
function openReplyModal(reviewId, userName, currentReply) {
    const modal = document.getElementById('replyModal');
    const form = document.getElementById('replyModalForm');
    const sub = document.getElementById('replyModalUserSubtitle');
    const textarea = document.getElementById('replyTextarea');

    if (form) form.action = "/admin/ulasan/" + reviewId + "/reply";
    if (sub) sub.textContent = "Balasan untuk ulasan dari " + userName;
    if (textarea) textarea.value = currentReply;
    if (modal) modal.style.display = 'grid';
}

function insertTemplate(text) {
    const textarea = document.getElementById('replyTextarea');
    if (textarea) {
        textarea.value = text;
        textarea.focus();
    }
}

function closeReplyModal() {
    const modal = document.getElementById('replyModal');
    if (modal) modal.style.display = 'none';
}
</script>
@endsection
