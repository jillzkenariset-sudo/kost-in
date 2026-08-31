<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KostiN - Platform sewa kost modern, aman, dan terpercaya di Indonesia. Nyaman Aman, Pilihan Tepat.">
    <meta name="theme-color" content="#2563eb">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    <title>KostiN - @yield('title', 'Platform Sewa Kost Modern & Terpercaya')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- External Public CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('style')
    
    <!-- External Public JS -->
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<div class="app-shell">
    <!-- Top Navigation Header -->
    <header class="app-topbar">
        <div class="topbar-container">
            <a href="{{ route('home') }}" class="brand" title="KostiN - Beranda">
                <img src="{{ asset('logo/logo.jpeg') }}" alt="KostiN - Nyaman Aman, Pilihan Tepat" class="app-logo-img">
            </a>
            
            <nav class="topbar-nav">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('explore') }}" class="nav-link {{ request()->routeIs('explore') ? 'active' : '' }}">Cari Kost</a>
                @if(auth()->check())
                    <a href="{{ route('chat') }}" class="nav-link {{ request()->routeIs('chat') ? 'active' : '' }}">Pesan</a>
                    <a href="{{ route('user.bookings') }}" class="nav-link {{ request()->routeIs('user.bookings') ? 'active' : '' }}">Booking Saya</a>
                @else
                    <a href="{{ route('home') }}#features" class="nav-link">Keunggulan</a>
                    <a href="{{ route('home') }}#how-it-works" class="nav-link">Cara Sewa</a>
                    <a href="{{ route('home') }}#mitra" class="nav-link">Mitra Pemilik</a>
                @endif
            </nav>

            <div class="topbar-actions">
                @if(auth()->check())
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm" style="background: #1e293b; color: #60a5fa; border: 1px solid #3b82f6; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                            <span>Panel Admin</span>
                        </a>
                    @endif
                    <a href="{{ route('user.profile') }}" class="user-badge" style="text-decoration: none;">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="user-avatar" style="object-fit: cover; width: 28px; height: 28px; border-radius: 50%;">
                        @else
                            <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-danger-link">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main style="flex: 1;">
        @yield('content')
    </main>

    <!-- Comprehensive Professional Clean Light Footer -->
    <footer class="app-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Info -->
                <div>
                    <a href="{{ route('home') }}" class="brand" title="KostiN">
                        <img src="{{ asset('logo/logo.jpeg') }}" alt="KostiN" class="app-logo-footer">
                    </a>
                    <p class="footer-brand-desc">
                        Platform pencarian dan sewa kost modern di Indonesia. Menghubungkan pencari hunian dengan pemilik kost secara transparan, aman, dan mudah.
                    </p>
                    <div class="footer-socials">
                        <a href="#" class="social-link" title="Instagram" aria-label="Instagram">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        </a>
                        <a href="#" class="social-link" title="Twitter / X" aria-label="Twitter">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn" aria-label="LinkedIn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                        </a>
                    </div>
                </div>

                <!-- Popular Cities -->
                <div>
                    <h4 class="footer-title">Kota Populer</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('explore') }}?city=Jakarta">Kost Jakarta Selatan</a></li>
                        <li><a href="{{ route('explore') }}?city=Bandung">Kost Bandung Dago</a></li>
                        <li><a href="{{ route('explore') }}?city=Yogyakarta">Kost Yogyakarta UGM</a></li>
                        <li><a href="{{ route('explore') }}?city=Surabaya">Kost Surabaya Gubeng</a></li>
                        <li><a href="{{ route('explore') }}?city=Semarang">Kost Semarang Undip</a></li>
                        <li><a href="{{ route('explore') }}?city=Tangerang">Kost BSD Tangerang</a></li>
                    </ul>
                </div>

                <!-- Kost Categories -->
                <div>
                    <h4 class="footer-title">Kategori Kost</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('explore') }}?type=Putri">Kost Putri</a></li>
                        <li><a href="{{ route('explore') }}?type=Putra">Kost Putra</a></li>
                        <li><a href="{{ route('explore') }}?type=Campur">Kost Campur</a></li>
                        <li><a href="{{ route('explore') }}?facility=Kamar Mandi Dalam">Kost Kamar Mandi Dalam</a></li>
                        <li><a href="{{ route('explore') }}?facility=WiFi">Kost WiFi Kencang</a></li>
                        <li><a href="{{ route('explore') }}?facility=AC">Kost Full AC</a></li>
                    </ul>
                </div>

                <!-- Contact & Legal -->
                <div>
                    <h4 class="footer-title">Bantuan & Kontak</h4>
                    <div class="footer-contact-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Jl. Sudirman No. 88, SCBD, Jakarta</span>
                    </div>
                    <div class="footer-contact-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <span>WhatsApp: +62 812-3456-7890</span>
                    </div>
                    <div class="footer-contact-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span>bantuan@kostin.id</span>
                    </div>
                    <ul class="footer-links" style="margin-top: 10px;">
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('admin.login') }}" style="color: var(--primary); font-weight: 700;">Portal Administrator</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>
                    &copy; {{ date('Y') }} <strong>KostiN Indonesia</strong>. Seluruh hak cipta dilindungi.
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    <span>Platform Sewa Kost Terpercaya Indonesia</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation (5 Menus) -->
    <nav class="bottom-nav">
        <!-- 1. Beranda -->
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span>Beranda</span>
        </a>

        <!-- 2. Cari / Jelajah -->
        <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <span>Cari</span>
        </a>

        <!-- 3. Pesan / Chat -->
        <a href="{{ auth()->check() ? route('chat') : route('login') }}" class="{{ request()->routeIs('chat') ? 'active' : '' }}">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span>Pesan</span>
        </a>

        <!-- 4. Booking / Aktivitas -->
        <a href="{{ auth()->check() ? route('user.bookings') : route('login') }}" class="{{ request()->routeIs('user.bookings') ? 'active' : '' }}">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                <line x1="16" x2="16" y1="2" y2="6"/>
                <line x1="8" x2="8" y1="2" y2="6"/>
                <line x1="3" x2="21" y1="10" y2="10"/>
            </svg>
            <span>Booking</span>
        </a>

        <!-- 5. Profil -->
        <a href="{{ auth()->check() ? route('user.profile') : route('login') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span>Profil</span>
        </a>
    </nav>
</div>
@yield('script')
</body>
</html>