<!DOCTYPE html>
<html>
<head><title>Konfirmasi Pembayaran</title></head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Terima Kasih, {{ $booking->user->name }}!</h2>
    <p>Pembayaran reservasi kamar Hotel Bintang 5 Anda telah berhasil dikonfirmasi.</p>
    <hr>
    <p><strong>Tipe Kamar:</strong> {{ $booking->room->name }}</p>
    <p><strong>Check-in:</strong> {{ $booking->check_in }}</p>
    <p><strong>Check-out:</strong> {{ $booking->check_out }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $booking->payment_method }}</p>
    <p><strong>Diskon:</strong> Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</p>
    <p><strong>Total Dibayar:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
    <hr>
    <p>Seluruh fasilitas premium (Kolam Renang, Sarapan & Makan Malam, Ruang Karaoke, Billiard, dan Tenis Meja) siap menyambut kedatangan Anda.</p>
</body>
</html>
