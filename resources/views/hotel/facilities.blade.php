<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fasilitas - Grand Luxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --hotel-ink:#17211f; --hotel-green:#203832; --hotel-gold:#c8a96b; --hotel-paper:#f5f2eb; }
        body { background:var(--hotel-paper); color:var(--hotel-ink); }
        .hotel-nav { min-height:76px; background:rgba(23,33,31,.98); }
        .hotel-brand { color:var(--hotel-gold); letter-spacing:.08em; text-transform:uppercase; }
        .nav-link-hotel { color:rgba(255,255,255,.82); font-size:.82rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; text-decoration:none; }
        .nav-link-hotel:hover { color:var(--hotel-gold); }
        .section-kicker { color:#8d7447; font-size:.75rem; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
        .section-title { font-family:Georgia,'Times New Roman',serif; color:var(--hotel-ink); }
        .facility-card { border:1px solid rgba(32,56,50,.08); border-radius:1rem; overflow:hidden; transition:.35s; }
        .facility-card:hover { transform:translateY(-7px); border-color:rgba(200,169,107,.55); box-shadow:0 18px 35px rgba(23,33,31,.13)!important; }
        .facility-img { height:230px; object-fit:cover; width:100%; transition:.6s; }
        .facility-card:hover .facility-img { transform:scale(1.05); }
        .facility-card .card-body { padding:1.35rem; }
        .facility-card .btn-detail { color:#806638; border-color:rgba(200,169,107,.7); }
        .facility-card .btn-detail:hover { color:#fff; background:var(--hotel-green); border-color:var(--hotel-green); }
        .facility-modal .modal-content { overflow:hidden; border:0; border-radius:1.25rem; box-shadow:0 24px 70px rgba(0,0,0,.24); }
        .facility-modal .modal-header { border:0; padding:1rem 1rem 0; }
        .facility-modal-img { width:100%; height:100%; min-height:300px; object-fit:cover; }
        .detail-copy { color:#65706b; line-height:1.75; }
        .detail-list { list-style:none; padding:0; margin:1.25rem 0 1.5rem; }
        .detail-list li { padding:.55rem 0; border-bottom:1px solid #eee9df; }
        .detail-list li::before { content:"✦"; color:var(--hotel-gold); margin-right:.65rem; }
        .modal-title { font-family:Georgia,'Times New Roman',serif; color:var(--hotel-ink); }
        .btn,.navbar a,.navbar button { transition:.2s; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark hotel-nav px-3 px-md-4 py-3">
    <a href="{{ route('hotel.home') }}" class="navbar-brand hotel-brand mb-0 h1 fs-6 fs-md-5 text-decoration-none">Grand Luxury Hotel</a>
    <div class="d-none d-md-flex align-items-center gap-4">
        <a href="{{ route('hotel.home') }}" class="nav-link-hotel">Beranda</a>
        <a href="{{ route('hotel.facilities') }}" class="nav-link-hotel">Fasilitas</a>
        <a href="{{ route('hotel.reservation') }}" class="nav-link-hotel">Reservasi</a>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('hotel.bookings') }}" class="btn btn-outline-warning btn-sm text-uppercase fw-bold">Pesanan Saya</a>
        <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline-light btn-sm text-uppercase fw-bold">Keluar</button></form>
    </div>
</nav>
<main class="container my-5">
    <div class="mb-4">
        <div class="section-kicker mb-2">Dirancang untuk kenyamanan Anda</div>
        <h1 class="section-title display-5 mb-2">Fasilitas eksklusif</h1>
        <p class="text-secondary mb-0">Setiap detail menghadirkan ruang untuk bersantai, menikmati, dan terhubung kembali.</p>
    </div>
    @php
        $facilities = [
            ['title'=>'Kamar Tidur Suite','desc'=>'Tempat tidur king-size mewah dengan pemandangan kota.','detail'=>'Beristirahat dengan suasana tenang di kamar suite yang dirancang untuk kenyamanan sepanjang waktu.','highlights'=>['Tempat tidur king-size','Pemandangan kota','Ruang pribadi untuk beristirahat'],'img'=>asset('images/kamar-hotel.png')],
            ['title'=>'Restoran Sarapan & Makan Malam','desc'=>'Prasmanan internasional untuk sarapan pagi dan makan malam romantis.','detail'=>'Awali hari dengan sajian prasmanan internasional atau nikmati suasana makan malam yang istimewa.','highlights'=>['Prasmanan internasional','Pilihan sarapan dan makan malam','Suasana nyaman untuk bersantap'],'img'=>asset('images/restoran-hotel.png')],
            ['title'=>'Kolam Renang Infinity','desc'=>'Kolam renang air hangat luas dengan area bersantai.','detail'=>'Luangkan waktu untuk berenang dan melepas penat di kolam infinity yang luas.','highlights'=>['Kolam renang air hangat','Desain infinity','Area bersantai di sekitar kolam'],'img'=>asset('images/kolam-renang-hotel.png')],
            ['title'=>'VIP Karaoke Lounge','desc'=>'Ruang karaoke kedap suara dengan sistem audio premium.','detail'=>'Nikmati waktu bersama teman atau keluarga di lounge karaoke privat.','highlights'=>['Ruang karaoke privat','Ruangan kedap suara','Sistem audio premium'],'img'=>asset('images/karaoke-hotel.png')],
            ['title'=>'Arena Billiard','desc'=>'Meja billiard standar turnamen untuk hiburan malam Anda.','detail'=>'Tantang teman bermain billiard dan nikmati hiburan santai setelah beraktivitas.','highlights'=>['Meja standar turnamen','Hiburan untuk dimainkan bersama','Aktivitas di dalam hotel'],'img'=>asset('images/billiard.png')],
            ['title'=>'Ruang Tenis Meja','desc'=>'Fasilitas olahraga tenis meja indoor ber-AC.','detail'=>'Tetap aktif selama menginap dengan bermain tenis meja di ruang indoor ber-AC.','highlights'=>['Fasilitas indoor','Ruangan ber-AC','Cocok untuk olahraga ringan'],'img'=>asset('images/tenis-meja-hotel.png')],
        ];
    @endphp
    <div class="row g-4">
        @foreach($facilities as $item)
        <div class="col-md-4">
            <div class="card facility-card h-100 shadow-sm">
                <img src="{{ $item['img'] }}" class="facility-img card-img-top" alt="{{ $item['title'] }}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $item['title'] }}</h5>
                    <p class="card-text text-muted">{{ $item['desc'] }}</p>
                    <button type="button" class="btn btn-outline-secondary btn-detail mt-auto align-self-start" data-bs-toggle="modal" data-bs-target="#facility-modal-{{ $loop->index }}">Lihat detail <span>→</span></button>
                </div>
            </div>
            <div class="modal fade facility-modal" id="facility-modal-{{ $loop->index }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                    <div class="modal-content">
                        <div class="modal-header position-absolute top-0 end-0 z-1"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                        <div class="modal-body p-0">
                            <div class="row g-0">
                                <div class="col-md-5"><img src="{{ $item['img'] }}" class="facility-modal-img" alt="{{ $item['title'] }}"></div>
                                <div class="col-md-7 p-4 p-lg-5">
                                    <div class="section-kicker mb-2">Pengalaman eksklusif</div>
                                    <h2 class="modal-title h3 mb-3">{{ $item['title'] }}</h2>
                                    <p class="detail-copy mb-0">{{ $item['detail'] }}</p>
                                    <ul class="detail-list">@foreach($item['highlights'] as $highlight)<li>{{ $highlight }}</li>@endforeach</ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
