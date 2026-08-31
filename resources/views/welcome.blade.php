<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostiN - Sewa Kost Mudah</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; }
        nav { background: #ffffff; padding: 20px 50px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .logo { font-size: 24px; font-weight: 800; color: #2563eb; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .logo span { background: #2563eb; color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 18px; }
        .btn-login { background: #2563eb; color: white; padding: 10px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; }
        .hero { background: linear-gradient(to bottom, #eff6ff, #ffffff); padding: 60px 20px; text-align: center; }
        .hero h1 { font-size: 36px; margin-bottom: 15px; }
        .hero p { color: #64748b; max-width: 600px; margin: 0 auto 30px; line-height: 1.6; }
        .search-bar { max-width: 500px; margin: 0 auto; position: relative; }
        .search-bar input { width: 100%; padding: 15px 20px; border: 1px solid #e2e8f0; border-radius: 15px; font-size: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); outline: none; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
        .card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; transition: 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card-img { width: 100%; height: 200px; object-fit: cover; }
        .card-body { padding: 20px; }
        .badge { background: #eff6ff; color: #2563eb; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .card-title { font-size: 18px; margin: 10px 0 5px; }
        .card-loc { color: #64748b; font-size: 14px; margin-bottom: 15px; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; }
        .price { font-weight: 800; }
        .btn-detail { background: #2563eb; color: white; text-decoration: none; padding: 8px 16px; border-radius: 10px; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>
    <nav>
        <a href="#" class="logo"><span>K</span>KostiN</a>
        <a href="#" class="btn-login">Masuk</a>
    </nav>

    <section class="hero">
        <h1>Mau kost nyaman tanpa ribet?</h1>
        <p>Temukan rumah keduamu. Booking mudah, proses cepat, langsung pindah hari ini!</p>
        <div class="search-bar">
            <input type="text" placeholder="Cari lokasi / nama kost...">
        </div>
    </section>

    <div class="container">
        <div class="grid">
            <div class="card">
                <img src="{{ asset('gambarkossementara/WhatsApp Image 2026-08-19 at 17.55.27.jpeg') }}" class="card-img">
                <div class="card-body">
                    <span class="badge">Putri</span>
                    <h3 class="card-title">Kost Harmony Putri</h3>
                    <p class="card-loc">📍 Jl. Melati No. 12, Jakarta</p>
                    <div class="card-footer">
                        <div class="price">Rp 1.500.000 <small style="font-weight:400; color:#94a3b8;">/bln</small></div>
                        <a href="#" class="btn-detail">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="card">
                <img src="{{ asset('gambarkossementara/WhatsApp Image 2026-08-19 at 17.55.28.jpeg') }}" class="card-img">
                <div class="card-body">
                    <span class="badge">Putra</span>
                    <h3 class="card-title">Kost Melati Putra</h3>
                    <p class="card-loc">📍 Jl. Mawar No. 5, Bandung</p>
                    <div class="card-footer">
                        <div class="price">Rp 1.200.000 <small style="font-weight:400; color:#94a3b8;">/bln</small></div>
                        <a href="#" class="btn-detail">Lihat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>