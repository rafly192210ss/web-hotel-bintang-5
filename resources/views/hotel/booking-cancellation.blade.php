<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pembatalan - Grand Luxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-shell { max-width: 800px; }
        .room-thumb { width: 120px; height: 96px; object-fit: cover; }
    </style>
</head>
<body class="bg-black text-light">
<main class="container booking-shell py-4">
    @php
        $checkIn = \Carbon\Carbon::parse($booking->check_in);
        $checkOut = \Carbon\Carbon::parse($booking->check_out);
        $bookingNumber = 'GLH-' . $booking->created_at->format('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
    @endphp

    <section class="border border-secondary rounded-4 p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-3">
            <strong class="fs-5">Grand Luxury Hotel</strong>
            <span class="badge rounded-pill text-bg-warning text-dark">Menunggu pembatalan</span>
        </div>

        <div class="d-flex gap-3 align-items-center border-bottom border-secondary pb-3 mb-3">
            @if($booking->room->image_url)
                <img src="{{ $booking->room->image_url }}" class="room-thumb rounded-4" alt="{{ $booking->room->name }}">
            @endif
            <div>
                <h1 class="h6 fw-bold mb-1">{{ $booking->room->name }}</h1>
                <div class="text-info">1 kamar</div>
                <div class="text-success fw-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="border-bottom border-secondary pb-3 mb-3">
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Booking ID</span>
                <strong>{{ $bookingNumber }}</strong>
            </div>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Check-in</span>
                <strong class="text-end">{{ $checkIn->locale('id')->translatedFormat('d F Y') }} · 14.00 WIB</strong>
            </div>
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span>Check-out</span>
                <strong class="text-end">{{ $checkOut->locale('id')->translatedFormat('d F Y') }} · 12.00 WIB</strong>
            </div>
            <div class="d-flex justify-content-between gap-3">
                <span>Total</span>
                <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rounded-4 p-3 mb-3" style="background-color: #303030;">
            <h2 class="h6 text-warning">Konfirmasi Pembatalan</h2>
            <p class="mb-1">Apakah Anda yakin ingin membatalkan booking kamar ini?</p>
            <small class="text-light">Jika pembatalan dikonfirmasi, status pesanan akan berubah menjadi dibatalkan. Pengembalian dana tidak diproses otomatis.</small>
        </div>

        <div class="row g-2">
            <div class="col-md-6">
                <form action="{{ route('hotel.booking.cancel', $booking) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger fw-bold w-100 py-3">Batalkan Booking</button>
                </form>
            </div>
            <div class="col-md-6">
                <a href="{{ route('hotel.booking.show', $booking) }}" class="btn btn-outline-light fw-bold w-100 py-3">Jangan Batalkan</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
