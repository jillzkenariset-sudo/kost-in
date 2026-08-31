<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostiN - @yield('title', 'Sewa Kost Mudah')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; }
        nav { background: #ffffff; padding: 20px 50px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .logo { font-size: 24px; font-weight: 800; color: #2563eb; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .logo span { background: #2563eb; color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px; }
        .nav-links a, .nav-links button { text-decoration: none; margin-left: 20px; font-weight: 600; color: #64748b; }
        .btn-login { background: #2563eb; color: white !important; padding: 10px 24px; border-radius: 10px; transition: 0.3s; border: none; cursor: pointer; font-size: 14px; }
        .btn-login:hover { background: #1d4ed8; }
        footer { text-align: center; padding: 30px; color: #94a3b8; border-top: 1px solid #f1f5f9; margin-top: 60px; }
        @yield('style')
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}" class="logo"><span>K</span>KostiN</a>
        <div class="nav-links">
            @if(auth()->check())
                <span style="color:#64748b;">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#ef4444; font-weight:600; cursor:pointer; font-size:14px;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">Masuk</a>
            @endif
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} KostiN. Dibuat dengan ❤️ di Indonesia.
    </footer>
</body>
</html>