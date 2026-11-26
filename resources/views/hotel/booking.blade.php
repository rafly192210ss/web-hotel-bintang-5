<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Booking #{{ $booking->id }} - Grand Luxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-shell { max-width: 800px; }
        .room-thumb { width: 120px; height: 96px; object-fit: cover; }
    </style>
</head>
<body class="bg-black text-light">
<main class="container booking-shell py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        $checkIn = \Carbon\Carbon::parse($booking->check_in);
        $checkOut = \Carbon\Carbon::parse($booking->check_out);
        $nights = max(1, (int) $checkIn->diffInDays($checkOut));
        $subtotal = (float) $booking->total_price + (float) $booking->discount_amount;
        $pricePerNight = $subtotal / $nights;
        $isCancelled = $booking->status === 'Cancelled';
        $bookingNumber = 'GLH-' . $booking->created_at->format('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
    @endphp

    <section class="border border-secondary rounded-4 p-3 p-md-4">
        <div class="rounded-4 p-3 text-center mb-3 {{ $isCancelled ? 'bg-danger' : 'bg-success' }}">
            <div class="fs-3" aria-hidden="true">{{ $isCancelled ? '×' : '✓' }}</div>
            <h1 class="h5 fw-bold">{{ $isCancelled ? 'Booking Dibatalkan' : 'Booking Berhasil!' }}</h1>
            <p class="mb-0">{{ $isCancelled ? 'Status pesanan kamar Anda telah dibatalkan.' : 'Pesanan kamar Anda telah berhasil dibuat.' }}</p>
        </div>

        <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-3">
            <strong class="fs-5">Grand Luxury Hotel</strong>
            <span class="badge rounded-pill {{ $isCancelled ? 'text-bg-danger' : 'text-bg-success' }}">{{ $isCancelled ? 'Dibatalkan' : 'Terpesan' }}</span>
        </div>

        <div class="d-flex gap-3 align-items-center border-bottom border-secondary pb-3 mb-3">
            @if($booking->room->image_url)
                <img src="{{ $booking->room->image_url }}" class="room-thumb rounded-4" alt="{{ $booking->room->name }}">
            @endif
            <div>
                <h2 class="h6 fw-bold mb-1">{{ $booking->room->name }}</h2>
                <div class="text-info">1 kamar</div>
                <div class="text-success fw-semibold">Rp {{ number_format($pricePerNight, 0, ',', '.') }} / malam</div>
            </div>
        </div>

        <div class="row align-items-center border-bottom border-secondary pb-3 mb-3">
            <div class="col">
                <div class="small text-info">Check-in</div>
                <strong>{{ $checkIn->locale('id')->translatedFormat('d F Y') }}</strong>
                <div>14.00 WIB</div>
            </div>
            <div class="col-auto text-secondary" aria-hidden="true">&rarr;</div>
            <div class="col text-end">
                <div class="small text-info">Check-out</div>
                <strong>{{ $checkOut->locale('id')->translatedFormat('d F Y') }}</strong>
                <div>12.00 WIB</div>
            </div>
        </div>

        <div class="border-bottom border-secondary pb-3 mb-3">
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Nama pemesan</span>
                <strong class="text-end">{{ $booking->user->name }}</strong>
            </div>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Nomor booking</span>
                <strong class="text-warning">{{ $bookingNumber }}</strong>
            </div>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Diskon</span>
                <strong class="text-success">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between gap-3">
                <span>Total pembayaran</span>
                <strong class="text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>

        <p class="text-center text-success fw-semibold mb-0">
            {{ $isCancelled ? 'Silakan hubungi hotel jika Anda membutuhkan bantuan.' : 'Terima kasih telah memilih Grand Luxury Hotel!' }}
        </p>
    </section>

    <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
        <a href="{{ route('hotel.bookings') }}" class="btn btn-outline-light">Riwayat Pesanan</a>
        <div class="d-flex flex-wrap gap-2">
            @if(!$isCancelled && today()->lt($checkIn->copy()->startOfDay()))
                <a href="{{ route('hotel.booking.cancel.confirm', $booking) }}" class="btn btn-outline-danger">Batalkan Booking</a>
            @endif
            <a href="{{ route('hotel.home') }}" class="btn btn-success">Kembali ke Hotel</a>
        </div>
    </div>
</main>
</body>
</html>
