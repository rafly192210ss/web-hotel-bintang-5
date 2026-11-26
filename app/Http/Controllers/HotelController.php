<?php
namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Mail\BookingPaidMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class HotelController extends Controller
{
    // Halaman Awal: Form Login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('hotel.home');
        }
        return view('auth.login');
    }

    // Proses Login (Otomatis mendaftarkan akun jika belum ada untuk kemudahan testing)
    public function processLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => explode('@', $request->email)[0],
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('hotel.home');
        }

        return back()->withErrors(['email' => 'Password salah untuk email ini.']);
    }

    // Halaman Utama Hotel & Fasilitas (Wajib Login)
    public function index()
    {
        $rooms = Room::all();
        return view('hotel.index', compact('rooms'));
    }

    public function facilities()
    {
        return view('hotel.facilities');
    }

    public function reservation()
    {
        $rooms = Room::all();
        return view('hotel.reservation', compact('rooms'));
    }

    public function bookingHistory()
    {
        $bookings = Booking::with(['room', 'user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('hotel.bookings', compact('bookings'));
    }

    public function showBooking(Booking $booking)
    {
        abort_unless((int) $booking->user_id === (int) Auth::id(), 404);

        $booking->load(['room', 'user']);

        return view('hotel.booking', compact('booking'));
    }

    public function showCancellationConfirmation(Booking $booking)
    {
        abort_unless((int) $booking->user_id === (int) Auth::id(), 404);

        if (strtolower($booking->status) === 'cancelled') {
            return redirect()->route('hotel.booking.show', $booking)
                ->with('error', 'Booking ini sudah dibatalkan.');
        }

        if (!Carbon::today()->lt(Carbon::parse($booking->check_in)->startOfDay())) {
            return redirect()->route('hotel.booking.show', $booking)
                ->with('error', 'Booking hanya dapat dibatalkan sebelum tanggal check-in.');
        }

        $booking->load('room');

        return view('hotel.booking-cancellation', compact('booking'));
    }

    public function cancelBooking(Booking $booking)
    {
        abort_unless((int) $booking->user_id === (int) Auth::id(), 404);

        if (strtolower($booking->status) === 'cancelled') {
            return redirect()->route('hotel.booking.show', $booking)
                ->with('error', 'Booking ini sudah dibatalkan.');
        }

        if (!Carbon::today()->lt(Carbon::parse($booking->check_in)->startOfDay())) {
            return redirect()->route('hotel.booking.show', $booking)
                ->with('error', 'Booking hanya dapat dibatalkan sebelum tanggal check-in.');
        }

        $booking->update(['status' => 'Cancelled']);

        return redirect()->route('hotel.booking.show', $booking)
            ->with('success', 'Booking berhasil dibatalkan. Pengembalian dana tidak diproses otomatis.');
    }

    // Proses Booking & Pembayaran + Kirim Notifikasi Gmail
    public function bookRoom(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'nights' => 'required|integer|min:1',
            'payment_method' => 'required|string'
        ], [
            'check_in.required' => 'Tanggal check-in wajib dipilih.',
            'check_in.date' => 'Tanggal check-in tidak valid.',
            'check_in.after_or_equal' => 'Tanggal check-in harus hari ini atau setelahnya.',
        ]);

        $room = Room::findOrFail($request->room_id);
        $nights = (int) $request->nights;
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = $checkIn->copy()->addDays($nights);
        $subtotal = $nights * $room->price_per_night;
        $discountAmount = match (true) {
            $nights === 2 => 200000,
            $nights === 3 => 400000,
            $nights >= 4 => 500000,
            default => 0,
        };
        $discountAmount = min($discountAmount, $subtotal);
        $totalPrice = $subtotal - $discountAmount;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'status' => 'Paid'
        ]);

        $emailSent = true;

        try {
            Mail::to(Auth::user()->email)->send(new BookingPaidMail($booking));
        } catch (TransportExceptionInterface $exception) {
            $emailSent = false;
            Log::error('Booking confirmation email could not be sent.', [
                'booking_id' => $booking->id,
                'error' => $exception->getMessage(),
            ]);
        }

        $redirect = redirect()->route('hotel.bookings')
            ->with('success', 'Booking berhasil disimpan. Nomor booking: GLH-' . $booking->created_at->format('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT));

        if (!$emailSent) {
            return $redirect->with('warning', 'Email konfirmasi gagal dikirim. Bukti booking tetap dapat dilihat di halaman Pesanan Saya.');
        }

        return $redirect->with('info', 'Bukti booking juga telah dikirim ke ' . Auth::user()->email . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
