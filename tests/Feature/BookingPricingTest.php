<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class BookingPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_applies_the_stay_length_discount_to_the_total(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);

        $cases = [
            1 => 0,
            2 => 200000,
            3 => 400000,
            4 => 500000,
            5 => 500000,
        ];

        foreach ($cases as $nights => $discount) {
            $checkIn = Carbon::today()->addDays($nights + 1);
            $response = $this->actingAs($user)->post(route('hotel.book'), [
                'room_id' => $room->id,
                'check_in' => $checkIn->toDateString(),
                'nights' => $nights,
                'payment_method' => 'Transfer Bank',
            ]);

            $booking = Booking::latest('id')->first();
            $response->assertRedirect(route('hotel.bookings'))
                ->assertSessionHas('success');
            $this->assertSame($discount, (int) $booking->discount_amount);
            $this->assertSame(($nights * 1000000) - $discount, (int) $booking->total_price);
            $this->assertSame($checkIn->copy()->addDays($nights)->toDateString(), $booking->check_out);
        }
    }

    public function test_booking_success_is_displayed_when_confirmation_email_fails(): void
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->with($user->email)
            ->andThrow(new TransportException('SMTP unavailable'));

        $response = $this->actingAs($user)->post(route('hotel.book'), [
            'room_id' => $room->id,
            'check_in' => Carbon::today()->addDay()->toDateString(),
            'nights' => 1,
            'payment_method' => 'Transfer Bank',
        ]);

        $response->assertRedirect(route('hotel.bookings'))
            ->assertSessionHas('success')
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'status' => 'Paid',
        ]);
    }

    public function test_past_check_in_is_rejected_with_an_indonesian_message(): void
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Deluxe',
            'description' => 'Kamar deluxe',
            'price_per_night' => 1000000,
            'image_url' => 'room.jpg',
        ]);

        $response = $this->actingAs($user)
            ->from(route('hotel.home'))
            ->post(route('hotel.book'), [
                'room_id' => $room->id,
                'check_in' => Carbon::today()->subDay()->toDateString(),
                'nights' => 1,
                'payment_method' => 'Transfer Bank',
            ]);

        $response->assertRedirect(route('hotel.home'))
            ->assertSessionHasErrors([
                'check_in' => 'Tanggal check-in harus hari ini atau setelahnya.',
            ]);

        $this->assertDatabaseCount('bookings', 0);
    }
}
