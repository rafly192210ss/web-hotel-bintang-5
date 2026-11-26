<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - Grand Luxury Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-shell { max-width: 800px; }
        .room-thumb { width: 120px; height: 96px; object-fit: cover; }
    </style>
</head>
<body class="bg-black text-light">
<nav class="navbar navbar-dark bg-black border-bottom border-secondary px-4">
    <a href="{{ route('hotel.home') }}" class="navbar-brand mb-0 h1 text-warning text-decoration-none">Grand Luxury Hotel ★★★★★</a>
    <div class="d-flex align-items-center text-white">
        <span class="me-3">Halo, {{ Auth::user()->email }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<main class="container booking-shell py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Pesanan Saya</h1>
        <a href="{{ route('hotel.home') }}" class="btn btn-outline-light">Kembali ke Hotel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @forelse($bookings as $booking)
        @php
            $checkIn = \Carbon\Carbon::parse($booking->check_in);
            $checkOut = \Carbon\Carbon::parse($booking->check_out);
            $nights = max(1, (int) $checkIn->diffInDays($checkOut));
            $subtotal = (float) $booking->total_price + (float) $booking->discount_amount;
            $pricePerNight = $subtotal / $nights;
            $isCancelled = $booking->status === 'Cancelled';
            $canCancel = !$isCancelled && today()->lt($checkIn->copy()->startOfDay());
            $bookingNumber = 'GLH-' . $booking->created_at->format('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
            $cancelPanelId = 'cancel-confirmation-' . $booking->id;
        @endphp

        <article class="border border-secondary rounded-4 p-3 p-md-4 mb-4">
            <div class="rounded-4 p-3 text-center mb-3 {{ $isCancelled ? 'bg-danger' : 'bg-success' }}">
                <div class="fs-3" aria-hidden="true">{{ $isCancelled ? '×' : '✓' }}</div>
                <h2 class="h5 fw-bold">{{ $isCancelled ? 'Booking Dibatalkan' : 'Booking Berhasil!' }}</h2>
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
                    <h3 class="h6 fw-bold mb-1">{{ $booking->room->name }}</h3>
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

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('hotel.booking.show', $booking) }}" class="btn btn-outline-light btn-sm">Lihat Bukti Booking</a>
                @if($canCancel)
                    <button type="button" class="btn btn-outline-danger btn-sm" data-cancel-open="{{ $cancelPanelId }}">Batalkan Booking</button>
                @endif
            </div>

            @if($canCancel)
                <div id="{{ $cancelPanelId }}" class="rounded-4 p-3 mt-3" style="background-color: #303030;" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h6 text-warning mb-0">Konfirmasi Pembatalan</h3>
                        <span class="badge rounded-pill text-bg-warning text-dark">Menunggu pembatalan</span>
                    </div>
                    <p class="mb-1">Apakah Anda yakin ingin membatalkan booking kamar ini?</p>
                    <small class="d-block mb-3">Jika pembatalan dikonfirmasi, status pesanan akan berubah menjadi dibatalkan. Pengembalian dana tidak diproses otomatis.</small>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <form action="{{ route('hotel.booking.cancel', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger fw-bold w-100">Batalkan Booking</button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-light fw-bold w-100" data-cancel-close="{{ $cancelPanelId }}">Jangan Batalkan</button>
                        </div>
                    </div>
                </div>
            @endif
        </article>
    @empty
        <div class="border border-secondary rounded-4 text-center py-5 px-3">
            <h2 class="h5">Belum ada transaksi booking yang tersimpan</h2>
            <p class="text-secondary">Buat booking baru untuk melihat bukti transaksi di halaman ini.</p>
            <a href="{{ route('hotel.home') }}" class="btn btn-success">Pesan Kamar</a>
        </div>
    @endforelse
</main>

<script>
    document.querySelectorAll('[data-cancel-open]').forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById(button.dataset.cancelOpen).hidden = false;
            button.hidden = true;
        });
    });

    document.querySelectorAll('[data-cancel-close]').forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById(button.dataset.cancelClose).hidden = true;
            document.querySelector(`[data-cancel-open="${button.dataset.cancelClose}"]`).hidden = false;
        });
    });
</script>
</body>
</html>
