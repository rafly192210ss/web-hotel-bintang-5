<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservasi - Grand Luxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --hotel-ink:#17211f; --hotel-gold:#c8a96b; --hotel-paper:#f5f2eb; }
        body { background:var(--hotel-paper); color:var(--hotel-ink); }
        .hotel-nav { min-height:76px; background:rgba(23,33,31,.98); }
        .hotel-brand { color:var(--hotel-gold); letter-spacing:.08em; text-transform:uppercase; }
        .nav-link-hotel { color:rgba(255,255,255,.82); font-size:.82rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; text-decoration:none; }
        .nav-link-hotel:hover { color:var(--hotel-gold); }
        .section-kicker { color:#8d7447; font-size:.75rem; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
        .section-title { font-family:Georgia,'Times New Roman',serif; color:var(--hotel-ink); }
        .booking-card { border:0; border-radius:1.25rem; box-shadow:0 18px 50px rgba(23,33,31,.1); }
        .form-control,.form-select { border-color:#ded9ce; border-radius:.65rem; min-height:46px; }
        .form-control:focus,.form-select:focus { border-color:var(--hotel-gold); box-shadow:0 0 0 .22rem rgba(200,169,107,.2); }
        .price-summary { background:#f7f5ef; border-color:#e5dfd1!important; border-radius:.9rem; }
        .btn-gold { background:var(--hotel-gold); border-color:var(--hotel-gold); color:#1b211d; }
        .btn-gold:hover { background:#e0c58d; border-color:#e0c58d; color:#1b211d; }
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
    @if(session('success'))<div class="alert alert-success fw-bold">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><strong>Booking belum dapat diproses. Periksa kembali data berikut:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="card booking-card p-4 p-md-5">
        <div class="section-kicker mb-2">Mulai perjalanan Anda</div>
        <h1 class="section-title display-5 mb-2">Reservasi kamar</h1>
        <p class="text-secondary mb-4">Pilih tanggal dan kamar untuk melihat rincian harga sebelum melanjutkan.</p>
        <form action="{{ route('hotel.book') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-lg-3 col-md-6"><label class="form-label">Pilih Tipe Kamar</label><select id="booking-room" name="room_id" class="form-select" required>@foreach($rooms as $room)<option value="{{ $room->id }}" data-price-per-night="{{ $room->price_per_night }}" @selected(old('room_id') == $room->id)>{{ $room->name }} - Rp {{ number_format($room->price_per_night,0,',','.') }}/malam</option>@endforeach</select></div>
                <div class="col-lg-2 col-md-6"><label class="form-label">Tanggal Check-In</label><input type="date" name="check_in" class="form-control" min="{{ today()->toDateString() }}" value="{{ old('check_in') }}" required></div>
                <div class="col-lg-2 col-md-6"><label class="form-label">Jumlah Malam</label><input id="booking-nights" type="number" name="nights" class="form-control" min="1" value="{{ old('nights',1) }}" required></div>
                <div class="col-lg-3 col-md-6"><label class="form-label">Tanggal Check-Out</label><input id="booking-check-out" type="date" class="form-control" readonly></div>
                <div class="col-lg-2 col-md-6"><label class="form-label">Pembayaran</label><select name="payment_method" class="form-select" required><option value="Transfer Bank" @selected(old('payment_method','Transfer Bank') === 'Transfer Bank')>Transfer Bank</option><option value="Kartu Kredit" @selected(old('payment_method') === 'Kartu Kredit')>Kartu Kredit</option><option value="QRIS / E-Wallet" @selected(old('payment_method') === 'QRIS / E-Wallet')>QRIS / E-Wallet</option></select></div>
            </div>
            <div class="price-summary border p-3 p-md-4 mt-4" aria-live="polite">
                <h5 class="fw-bold mb-3">Rincian Harga</h5>
                <div class="d-flex justify-content-between"><span>Harga per malam</span><span id="booking-nightly-price">-</span></div>
                <div class="d-flex justify-content-between"><span>Lama menginap</span><span id="booking-night-count">Pilih tanggal</span></div>
                <div class="d-flex justify-content-between"><span>Subtotal</span><span id="booking-subtotal">Rp 0</span></div>
                <div class="d-flex justify-content-between text-success"><span>Diskon</span><span id="booking-discount">Rp 0</span></div>
                <hr><div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span id="booking-total">Rp 0</span></div>
                <small class="text-muted">Diskon 2 malam Rp200.000, 3 malam Rp400.000, dan 4 malam atau lebih Rp500.000.</small>
            </div>
            <button type="submit" class="btn btn-gold mt-4 px-5 py-2 fw-bold">Bayar & Konfirmasi Booking</button>
        </form>
    </section>
</main>
<script>
    const roomSelect=document.getElementById('booking-room'),checkInInput=document.querySelector('[name="check_in"]'),nightsInput=document.getElementById('booking-nights'),checkOutInput=document.getElementById('booking-check-out');
    const rupiah=amount=>`Rp ${new Intl.NumberFormat('id-ID',{maximumFractionDigits:0}).format(amount)}`;
    function updateCheckOutDate(){const nights=Number.parseInt(nightsInput.value,10);if(!checkInInput.value||!Number.isInteger(nights)||nights<1){checkOutInput.value='';updateBookingPrice();return}const [y,m,d]=checkInInput.value.split('-').map(Number),out=new Date(y,m-1,d);out.setDate(out.getDate()+nights);checkOutInput.value=`${out.getFullYear()}-${String(out.getMonth()+1).padStart(2,'0')}-${String(out.getDate()).padStart(2,'0')}`;updateBookingPrice()}
    function updateBookingPrice(){const room=roomSelect.selectedOptions[0],price=Number.parseFloat(room?.dataset.pricePerNight||'0'),inDate=checkInInput.value,outDate=checkOutInput.value;document.getElementById('booking-nightly-price').textContent=rupiah(price);if(!inDate||!outDate)return;const date=s=>{const[y,m,d]=s.split('-').map(Number);return Date.UTC(y,m-1,d)},nights=Math.round((date(outDate)-date(inDate))/86400000);if(nights<=0)return;const subtotal=price*nights,discount=Math.min(nights===2?200000:nights===3?400000:nights>=4?500000:0,subtotal);document.getElementById('booking-night-count').textContent=`${nights} malam`;document.getElementById('booking-subtotal').textContent=rupiah(subtotal);document.getElementById('booking-discount').textContent=`- ${rupiah(discount)}`;document.getElementById('booking-total').textContent=rupiah(subtotal-discount)}
    roomSelect.addEventListener('change',updateBookingPrice);checkInInput.addEventListener('change',updateCheckOutDate);nightsInput.addEventListener('input',updateCheckOutDate);updateCheckOutDate();
</script>
</body>
</html>
