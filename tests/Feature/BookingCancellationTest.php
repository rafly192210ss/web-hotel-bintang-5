<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_cancel_a_booking_before_check_in(): void
    {
        $user = User::factory()->create();
        $booking = $this->createBooking($user, Carbon::today()->addDays(2));

        $this->actingAs($user)
            ->post(route('hotel.booking.cancel', $booking))
            ->assertRedirect(route('hotel.booking.show', $booking))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Cancelled',
        ]);
    }

    public function test_booking_cannot_be_cancelled_on_or_after_check_in(): void
    {
        $user = User::factory()->create();
        $booking = $this->createBooking($user, Carbon::today());

        $this->actingAs($user)
            ->post(route('hotel.booking.cancel', $booking))
            ->assertRedirect(route('hotel.booking.show', $booking))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Paid',
        ]);
    }

    public function test_owner_can_open_the_cancellation_confirmation_page(): void
    {
        $user = User::factory()->create();
        $booking = $this->createBooking($user, Carbon::today()->addDays(2));

        $this->actingAs($user)
            ->get(route('hotel.booking.cancel.confirm', $booking))
            ->assertOk()
            ->assertSee('Menunggu pembatalan')
            ->assertSee('Konfirmasi Pembatalan')
            ->assertSee('Jangan Batalkan');
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $booking = $this->createBooking($owner, Carbon::today()->addDays(2));

        $this->actingAs($otherUser)
            ->post(route('hotel.booking.cancel', $booking))
            ->assertNotFound();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Paid',
        ]);
    }

    private function createBooking(User $user, Carbon $checkIn): Booking
    {
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);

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
