<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KostiN Management</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo/logo.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --bg-page: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: linear-gradient(180deg, #f0f7ff 0%, #f8fafc 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 16px 28px;
            color: var(--text-main);
            position: relative;
            overflow-x: hidden;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        /* Logo Brand */
        .brand-logo-wrap {
            margin-bottom: 24px;
            text-align: center;
        }

        .brand-logo-img {
            height: 60px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
            display: block;
        }

        /* Shield Badge & Header (Clean Plain Icon) */
        .shield-icon-badge {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.12);
        }

        .login-title {
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
            text-align: center;
        }

        .login-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 24px;
        }

        /* Main Form Card */
        .login-card {
            background: #ffffff;
            width: 100%;
            border-radius: 24px;
            padding: 32px 28px;
            border: 1px solid #eef2f6;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.06);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control-input {
            width: 100%;
            height: 48px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 0 42px 0 44px;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-control-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn-toggle-password {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            transition: color 0.2s ease;
        }
        .btn-toggle-password:hover {
            color: #475569;
        }

        /* Submit Button */
        .btn-submit-admin {
            width: 100%;
            height: 48px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            margin-top: 22px;
        }

        .btn-submit-admin:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 22px 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .auth-divider span {
            padding: 0 12px;
        }

        /* Back to Website Button */
        .btn-back-website {
            width: 100%;
            height: 46px;
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-back-website:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* Alert Akses Terbatas Card */
        .limited-access-card {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 16px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            width: 100%;
            margin-top: 20px;
        }

        .info-circle-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .limited-access-text strong {
            display: block;
            font-size: 13.5px;
            font-weight: 800;
            color: #1e40af;
            margin-bottom: 2px;
        }

        .limited-access-text p {
            font-size: 12px;
            color: #475569;
            line-height: 1.45;
            margin: 0;
        }

        /* Page Footer */
        .login-footer {
            margin-top: 32px;
            font-size: 12.5px;
            color: #94a3b8;
            text-align: center;
        }

        .error-alert-box {
            background: #fef2f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Logo Image Top -->
        <div class="brand-logo-wrap">
            <img src="{{ asset('logo/logo.jpeg') }}" alt="KostiN Logo" class="brand-logo-img">
        </div>

        <!-- Plain Shield Badge (SVG) & Title -->
        <div class="shield-icon-badge">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="M12 8v4"></path>
                <path d="M12 16h.01"></path>
            </svg>
        </div>
        <h1 class="login-title">Login Admin</h1>
        <p class="login-subtitle">Masuk untuk mengakses dashboard admin</p>

        <!-- Main Card -->
        <div class="login-card">
            @if($errors->any())
                <div class="error-alert-box">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" id="adminLoginForm">
                @csrf
                
                <!-- Username Input with Plain SVG User Icon -->
                <div class="form-group">
                    <label class="form-label" for="adminEmail">Username</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon-left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" 
                               name="email" 
                               id="adminEmail" 
                               class="form-control-input" 
                               placeholder="Masukkan username" 
                               value="{{ old('email', 'admin@gmail.com') }}" 
                               required 
                               autocomplete="username">
                    </div>
                </div>

                <!-- Password Input with Plain SVG Lock Icon & Toggle -->
                <div class="form-group">
                    <label class="form-label" for="adminPassword">Password</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon-left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" 
                               name="password" 
                               id="adminPassword" 
                               class="form-control-input" 
                               placeholder="Masukkan password" 
                               value="admin123"
                               required 
                               autocomplete="current-password">
                        <button type="button" class="btn-toggle-password" id="togglePasswordBtn" title="Lihat/Sembunyikan Password">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button with Plain SVG Shield -->
                <button type="submit" class="btn-submit-admin">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                    <span>Masuk sebagai Admin</span>
                </button>

                <!-- Divider -->
                <div class="auth-divider">
                    <span>atau kembali ke halaman utama</span>
                </div>

                <!-- Back to Website Button with Plain SVG Arrow -->
                <a href="{{ route('home') }}" class="btn-back-website">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Kembali ke Website</span>
                </a>
            </form>
        </div>

        <!-- Limited Access Info Box with Plain SVG Info Icon -->
        <div class="limited-access-card">
            <div class="info-circle-badge">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
            </div>
            <div class="limited-access-text">
                <strong>Akses Terbatas</strong>
                <p>Halaman ini hanya untuk admin. Pastikan Anda memiliki hak akses untuk masuk.</p>
            </div>
        </div>

        <!-- Footer -->
        <footer class="login-footer">
            © 2026 KostiN. All rights reserved.
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('adminPassword');
            const eyeIcon = document.getElementById('eyeIcon');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function() {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        if (eyeIcon) {
                            eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                        }
                    } else {
                        passwordInput.type = 'password';
                        if (eyeIcon) {
                            eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
