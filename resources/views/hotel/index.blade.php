<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grand Luxury 5-Star Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --hotel-ink: #17211f;
            --hotel-green: #203832;
            --hotel-gold: #c8a96b;
            --hotel-paper: #f5f2eb;
        }

        html, body { width: 100%; min-height: 100%; }
        body { margin: 0; overflow-x: hidden; background: var(--hotel-ink); color: var(--hotel-ink); }
        .hotel-nav { min-height: 76px; background: rgba(23, 33, 31, .98); backdrop-filter: blur(12px); }
        .hotel-brand { color: var(--hotel-gold); letter-spacing: .08em; text-transform: uppercase; }
        .hotel-brand:hover { color: #e4ca91; }
        .nav-link-hotel { color: rgba(255,255,255,.82); font-size: .82rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; text-decoration: none; }
        .nav-link-hotel:hover { color: var(--hotel-gold); }
        .hero {
            min-height: calc(100vh - 76px);
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            border-radius: 0;
            background: var(--hotel-ink);
            box-shadow: none;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(rgba(14, 24, 21, .88), rgba(14, 24, 21, .72)),
                url("{{ asset('images/hotel.png') }}") center 52% / cover;
            animation: hero-arrive 1.2s ease-out both;
        }
        .hero-content { max-width: 900px; width: 100%; padding: clamp(2rem, 7vw, 5.5rem); color: #fff; animation: rise-in .8s .15s both; }
        .eyebrow { color: var(--hotel-gold); font-size: .78rem; font-weight: 800; letter-spacing: .28em; text-transform: uppercase; }
        .hero h1 { max-width: 900px; margin-inline: auto; font-family: Georgia, 'Times New Roman', serif; font-size: clamp(2.8rem, 7vw, 5.8rem); font-weight: 800; line-height: .98; text-transform: uppercase; }
        .hero h1 span { color: var(--hotel-gold); }
        .hero p { max-width: 620px; margin-inline: auto; color: rgba(255,255,255,.82); font-size: 1.05rem; }
        .btn-gold { background: var(--hotel-gold); border-color: var(--hotel-gold); color: #1b211d; }
        .btn-gold:hover { background: #e0c58d; border-color: #e0c58d; color: #1b211d; transform: translateY(-2px); }
        .section-kicker { color: #8d7447; font-size: .75rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .section-title { font-family: Georgia, 'Times New Roman', serif; color: var(--hotel-ink); }
        .facility-card {
            border: 1px solid rgba(32, 56, 50, .08);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
        }
        .facility-card:hover { transform: translateY(-7px); border-color: rgba(200, 169, 107, .55); box-shadow: 0 18px 35px rgba(23, 33, 31, .13) !important; }
        .facility-img { height: 230px; object-fit: cover; width: 100%; transition: transform .6s ease; }
        .facility-card:hover .facility-img { transform: scale(1.05); }
        .facility-card .card-body { padding: 1.35rem; }
        .facility-card .btn-detail { color: #806638; border-color: rgba(200, 169, 107, .7); }
        .facility-card .btn-detail:hover { color: #fff; background: var(--hotel-green); border-color: var(--hotel-green); }
        .facility-modal .modal-content { overflow: hidden; border: 0; border-radius: 1.25rem; box-shadow: 0 24px 70px rgba(0,0,0,.24); }
        .facility-modal .modal-header { border: 0; padding: 1rem 1rem 0; }
        .facility-modal .modal-body { padding: 0 1.5rem 1.5rem; }
        .facility-modal-img { width: 100%; height: 100%; min-height: 300px; object-fit: cover; }
        .facility-modal .detail-copy { color: #65706b; line-height: 1.75; }
        .facility-modal .detail-list { list-style: none; padding: 0; margin: 1.25rem 0 1.5rem; }
        .facility-modal .detail-list li { padding: .55rem 0; border-bottom: 1px solid #eee9df; }
        .facility-modal .detail-list li::before { content: "✦"; color: var(--hotel-gold); margin-right: .65rem; }
        .facility-modal .modal-title { font-family: Georgia, 'Times New Roman', serif; color: var(--hotel-ink); }
        .facility-modal.fade .modal-dialog { transform: translateY(14px); transition: transform .3s ease-out; }
        .facility-modal.show .modal-dialog { transform: translateY(0); }
        .booking-card { border: 0; border-radius: 1.25rem; box-shadow: 0 18px 50px rgba(23, 33, 31, .1); }
        .form-control, .form-select { border-color: #ded9ce; border-radius: .65rem; min-height: 46px; }
        .form-control:focus, .form-select:focus { border-color: var(--hotel-gold); box-shadow: 0 0 0 .22rem rgba(200, 169, 107, .2); }
        .price-summary { background: #f7f5ef; border-color: #e5dfd1 !important; border-radius: .9rem; }
        .btn, .navbar a, .navbar button { transition: transform .2s ease, color .2s ease, background-color .2s ease, box-shadow .2s ease; }
        .alert { border: 0; border-radius: .85rem; animation: rise-in .35s ease both; }
        @keyframes hero-arrive { from { transform: scale(1.06); opacity: .7; } to { transform: scale(1); opacity: 1; } }
        @keyframes rise-in { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
        @media (max-width: 575.98px) {
            .facility-modal-img { min-height: 210px; max-height: 240px; }
            .facility-modal .modal-body { padding: 0 1.15rem 1.25rem; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark hotel-nav px-3 px-md-4 py-3">
    <a href="{{ route('hotel.home') }}" class="navbar-brand hotel-brand mb-0 h1 fs-6 fs-md-5 text-decoration-none">Grand Luxury Hotel</a>
    <div class="d-none d-md-flex align-items-center gap-4">
        <a href="{{ route('hotel.home') }}" class="nav-link-hotel">Beranda</a>
        <a href="{{ route('hotel.facilities') }}" class="nav-link-hotel">Fasilitas</a>
        <a href="{{ route('hotel.reservation') }}" class="nav-link-hotel">Reservasi</a>
    </div>
    <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 text-white">
        <a href="{{ route('hotel.bookings') }}" class="btn btn-outline-warning btn-sm text-uppercase fw-bold">Pesanan Saya</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm text-uppercase fw-bold">Keluar</button>
        </form>
    </div>
</nav>

<main>
    <section class="hero">
        <div class="hero-content">
            <div class="eyebrow mb-3">Pengalaman menginap istimewa</div>
            <h1 class="mb-4">Temukan <span>kemewahan</span> sejati.</h1>
            <p class="mb-4">Nikmati kenyamanan, pelayanan penuh perhatian, dan suasana eksklusif dalam setiap momen menginap Anda.</p>
            <a href="{{ route('hotel.facilities') }}" class="btn btn-gold fw-bold px-5 py-3 text-uppercase">Jelajahi sekarang <span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
