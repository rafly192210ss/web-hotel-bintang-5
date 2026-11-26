<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_history_displays_only_the_authenticated_users_bookings(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);

        $ownBooking = $this->createBooking($user, $room);
        $otherBooking = $this->createBooking($otherUser, $room);
        $ownBookingNumber = 'GLH-' . $ownBooking->created_at->format('Y') . '-' . str_pad($ownBooking->id, 5, '0', STR_PAD_LEFT);
        $otherBookingNumber = 'GLH-' . $otherBooking->created_at->format('Y') . '-' . str_pad($otherBooking->id, 5, '0', STR_PAD_LEFT);

        $response = $this->actingAs($user)->get(route('hotel.bookings'));

        $response->assertOk()
            ->assertSee($ownBookingNumber)
            ->assertSee('Rp 1.000.000')
            ->assertSee('Booking Berhasil!')
            ->assertSee('Konfirmasi Pembatalan')
            ->assertSee('Menunggu pembatalan')
            ->assertDontSee($otherBookingNumber);
    }

    public function test_booking_receipt_is_visible_only_to_its_owner(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);
        $booking = $this->createBooking($user, $room);

        $this->actingAs($user)
            ->get(route('hotel.booking.show', $booking))
            ->assertOk()
            ->assertSee('Booking Berhasil')
            ->assertSee('Deluxe')
            ->assertSee('Rp 1.000.000');

        $this->actingAs($otherUser)
            ->get(route('hotel.booking.show', $booking))
            ->assertNotFound();
    }

    private function createBooking(User $user, Room $room): Booking
    {
        $checkIn = Carbon::today()->addDays(6);

        return Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkIn->copy()->addDay()->toDateString(),
            'discount_amount' => 0,
            'total_price' => 1000000,
            'payment_method' => 'Transfer Bank',
            'status' => 'Paid',
        ]);
    }
}
