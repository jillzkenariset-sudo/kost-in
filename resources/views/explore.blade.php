@extends('layouts.app')

@section('title', 'Pilih & Cari Kost Idaman - KostiN')

@section('content')
<div class="explore-header">
    <div class="container-wide">
        <h1 style="font-size: 26px; font-weight: 800; color: var(--secondary); margin-bottom: 6px; letter-spacing: -0.03em;">
            Pilih Kost & Kamar Idamanmu
        </h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">
            Temukan hunian nyaman, aman, dan berfasilitas lengkap di lokasi paling strategis.
        </p>

        <!-- Desktop Filter Form -->
        <form method="GET" action="{{ route('explore') }}" class="explore-filter-bar">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kost, jalan, atau area kampus..." class="explore-search-input">
            
            <select name="city" class="explore-select">
                <option value="">Semua Kota</option>
                <option value="Jakarta" {{ request('city') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                <option value="Bandung" {{ request('city') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                <option value="Yogyakarta" {{ request('city') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                <option value="Surabaya" {{ request('city') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                <option value="Semarang" {{ request('city') == 'Semarang' ? 'selected' : '' }}>Semarang</option>
                <option value="Tangerang" {{ request('city') == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
            </select>

            <select name="type" class="explore-select">
                <option value="">Semua Tipe</option>
                <option value="Putri" {{ request('type') == 'Putri' ? 'selected' : '' }}>Kost Putri</option>
                <option value="Putra" {{ request('type') == 'Putra' ? 'selected' : '' }}>Kost Putra</option>
                <option value="Campur" {{ request('type') == 'Campur' ? 'selected' : '' }}>Kost Campur</option>
            </select>

            @if(isset($categories) && $categories->isNotEmpty())
            <select name="category" class="explore-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                        {{ $cat->icon ?? '🏠' }} {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @endif

            <select name="max_price" class="explore-select">
                <option value="">Semua Budget</option>
                <option value="1000000" {{ request('max_price') == '1000000' ? 'selected' : '' }}>< Rp 1 Juta</option>
                <option value="1500000" {{ request('max_price') == '1500000' ? 'selected' : '' }}>< Rp 1.5 Juta</option>
                <option value="2000000" {{ request('max_price') == '2000000' ? 'selected' : '' }}>< Rp 2 Juta</option>
                <option value="3000000" {{ request('max_price') == '3000000' ? 'selected' : '' }}>< Rp 3 Juta</option>
            </select>

            <select name="sort" class="explore-select">
                <option value="recommended" {{ request('sort') == 'recommended' ? 'selected' : '' }}>Rekomendasi</option>
                <option value="rating_desc" {{ request('sort') == 'rating_desc' ? 'selected' : '' }}>⭐ Rating Tertinggi</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            </select>

            <button type="submit" class="btn btn-primary" style="height: 44px; padding: 0 20px;">
                <span>Terapkan</span>
            </button>

            @if(request()->hasAny(['q', 'city', 'type', 'max_price', 'facility', 'sort']))
                <a href="{{ route('explore') }}" class="btn btn-outline" style="height: 44px; padding: 0 16px;">
                    Reset
                </a>
            @endif
        </form>

        <!-- Quick Filter Chips Row -->
        <div class="explore-chip-row">
            <a href="{{ route('explore') }}" class="filter-chip-btn {{ !request('type') && !request('facility') ? 'active' : '' }}">
                Semua Kost
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['type' => 'Putri'])) }}" class="filter-chip-btn {{ request('type') == 'Putri' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"></circle><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"></path></svg>
                <span>Kost Putri</span>
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['type' => 'Putra'])) }}" class="filter-chip-btn {{ request('type') == 'Putra' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                <span>Kost Putra</span>
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['type' => 'Campur'])) }}" class="filter-chip-btn {{ request('type') == 'Campur' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>Kost Campur</span>
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['facility' => 'Kamar Mandi Dalam'])) }}" class="filter-chip-btn {{ request('facility') == 'Kamar Mandi Dalam' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6h11a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1"></path></svg>
                <span>KM Dalam</span>
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['facility' => 'AC'])) }}" class="filter-chip-btn {{ request('facility') == 'AC' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"></path></svg>
                <span>Full AC</span>
            </a>
            <a href="{{ route('explore', array_merge(request()->all(), ['facility' => 'WiFi'])) }}" class="filter-chip-btn {{ request('facility') == 'WiFi' ? 'active' : '' }}" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>
                <span>WiFi Cepat</span>
            </a>
        </div>
    </div>
</div>

<div class="container-wide" style="padding-bottom: 60px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <span style="font-size: 14px; font-weight: 600; color: var(--text-muted);">
            Menampilkan <strong style="color: var(--secondary);">{{ $kosts->count() }}</strong> pilihan kost tersedia
        </span>
    </div>

    @if($kosts->isEmpty())
        <div style="text-align: center; padding: 60px 20px; background: #ffffff; border-radius: var(--radius-xl); border: 1px dashed var(--border-light);">
            <div style="font-size: 48px; margin-bottom: 14px;">🔍</div>
            <h3 style="font-size: 18px; font-weight: 700; color: var(--secondary); margin-bottom: 6px;">Kost Tidak Ditemukan</h3>
            <p style="font-size: 14px; color: var(--text-muted); max-width: 420px; margin: 0 auto 20px;">
                Coba sesuaikan kata kunci pencarian atau reset filter untuk melihat opsi kamar lainnya.
            </p>
            <a href="{{ route('explore') }}" class="btn btn-primary btn-sm">Reset Semua Filter</a>
        </div>
    @else
        <div class="catalog-grid">
            @foreach($kosts as $kost)
                @php
                    $typeClass = match(strtolower($kost->type)) {
                        'putri' => 'badge-type-putri',
                        'putra' => 'badge-type-putra',
                        default => 'badge-type-campur',
                    };
                @endphp
                <article class="kost-card">
                    <div class="card-media">
                        <img src="{{ $kost->photo_url }}" alt="{{ $kost->name }}" loading="lazy" class="card-thumb">
                        <div class="badge-overlay-top">
                            <span class="badge-type {{ $typeClass }}">{{ $kost->type }}</span>
                            <div class="badge-rating">
                                <span class="badge-rating-star">★</span>
                                <span>{{ $kost->rating_score }} ({{ $kost->review_count }})</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-location">
                            <span class="card-location-icon">📍</span>
                            <span>{{ $kost->address }}</span>
                        </div>
                        
                        <h3 class="card-name">
                            <a href="{{ route('kost.detail', $kost->id) }}">{{ $kost->name }}</a>
                        </h3>

                        <div class="card-facilities">
                            @foreach(array_slice($kost->facilities_list, 0, 3) as $fac)
                                <span class="facility-pill">{{ $fac }}</span>
                            @endforeach
                        </div>

                        <div class="card-footer">
                            <div class="card-price-group">
                                <span class="price-label">Mulai dari</span>
                                <span class="price-value">Rp {{ number_format($kost->price, 0, ',', '.') }}<span class="price-period">/bln</span></span>
                            </div>
                            <a href="{{ route('kost.detail', $kost->id) }}" class="btn-card-action">
                                <span>Pilih Kost</span>
                                <span class="action-arrow">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
