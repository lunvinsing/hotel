<?php

use App\Enums\UserRole;
use App\Mail\BookingConfirmation;
use App\Mail\BookingOwnerNotification;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('a guest can save a booking and receive confirmation and owner email', function () {
    Mail::fake();

    $owner = User::factory()->create([
        'role' => UserRole::PropertyOwner,
        'email' => 'owner@example.com',
    ]);
    $guest = User::factory()->create(['role' => UserRole::User]);
    $roomType = RoomType::create([
        'owner_id' => $owner->id,
        'title' => 'Deluxe',
        'price' => 150,
        'star' => 4,
        'thumbnail' => 'room-types/deluxe.jpg',
        'accessories' => ['Bed', 'WiFi'],
        'description' => 'Deluxe room.',
    ]);
    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => 'Deluxe 101',
        'floor' => 'First',
    ]);

    $this->actingAs($guest)->post('/bookings', [
        'room_type_id' => $roomType->id,
        'room_id' => $room->id,
        'guest_name' => 'Guest Name',
        'guest_email' => 'guest@example.com',
        'guest_phone' => '+85512345678',
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'adults' => 2,
        'children' => 1,
    ])->assertRedirect('/bookings');

    $this->assertDatabaseHas('bookings', [
        'user_id' => $guest->id,
        'room_type_id' => $roomType->id,
        'room_id' => $room->id,
        'guest_email' => 'guest@example.com',
        'status' => 'confirmed',
    ]);
    Mail::assertSent(BookingConfirmation::class, function (BookingConfirmation $mail): bool {
        return $mail->hasTo('guest@example.com')
            && $mail->booking->status === 'confirmed'
            && str_contains($mail->render(), 'Booking Confirmed');
    });
    Mail::assertSent(BookingOwnerNotification::class, function (BookingOwnerNotification $mail): bool {
        return $mail->hasTo('owner@example.com')
            && str_contains($mail->render(), 'new confirmed booking');
    });
});

test('a guest is returned to the booking form after logging in', function () {
    $guest = User::factory()->create([
        'role' => UserRole::User,
        'password' => 'password',
    ]);
    $roomType = RoomType::create([
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => [],
        'description' => 'Standard room.',
    ]);

    $this->get(route('bookings.create', $roomType))
        ->assertRedirect('/login');

    $this->post('/login', [
        'email' => $guest->email,
        'password' => 'password',
    ])->assertRedirect(route('bookings.create', $roomType));
});

test('a new guest is returned to the booking form after registering', function () {
    $roomType = RoomType::create([
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => [],
        'description' => 'Standard room.',
    ]);

    $this->get(route('bookings.create', $roomType))
        ->assertRedirect('/login');

    $this->post('/register', [
        'name' => 'New Guest',
        'email' => 'new-guest@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'user',
    ])->assertRedirect(route('bookings.create', $roomType));
});

test('booking page displays the reservation form without homepage search widgets', function () {
    $guest = User::factory()->create(['role' => UserRole::User]);
    $roomType = RoomType::create([
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => [],
        'description' => 'Standard room.',
    ]);

    $this->actingAs($guest)
        ->get(route('bookings.create', $roomType))
        ->assertOk()
        ->assertSee('Check-in')
        ->assertSee('Book and Confirm')
        ->assertDontSee('Check in');
});

test('booking automatically assigns an available room', function () {
    Mail::fake();

    $guest = User::factory()->create(['role' => UserRole::User]);
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $roomType = RoomType::create([
        'owner_id' => $owner->id,
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => [],
        'description' => 'Standard room.',
    ]);
    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => '101',
        'floor' => 'First',
    ]);

    $this->actingAs($guest)->post('/bookings', [
        'room_type_id' => $roomType->id,
        'guest_name' => 'Guest Name',
        'guest_email' => 'guest@example.com',
        'guest_phone' => '+85512345678',
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(2)->toDateString(),
        'adults' => 1,
        'children' => 0,
    ])->assertRedirect('/bookings');

    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'status' => 'confirmed',
    ]);
});

test('booking rejects overlapping reservations for the same room', function () {
    Mail::fake();

    $guest = User::factory()->create(['role' => UserRole::User]);
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $roomType = RoomType::create([
        'owner_id' => $owner->id,
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => [],
        'description' => 'Standard room.',
    ]);
    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => '101',
        'floor' => 'First',
    ]);

    Booking::create([
        'user_id' => $guest->id,
        'room_type_id' => $roomType->id,
        'room_id' => $room->id,
        'guest_name' => 'Existing Guest',
        'guest_email' => 'existing@example.com',
        'guest_phone' => '+85511111111',
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(4)->toDateString(),
        'adults' => 1,
        'children' => 0,
        'status' => 'pending',
    ]);

    $this->actingAs($guest)->post('/bookings', [
        'room_type_id' => $roomType->id,
        'room_id' => $room->id,
        'guest_name' => 'Guest Name',
        'guest_email' => 'guest@example.com',
        'guest_phone' => '+85512345678',
        'check_in' => now()->addDays(2)->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'adults' => 1,
        'children' => 0,
    ])->assertSessionHasErrors('room_id');

    $this->assertDatabaseCount('bookings', 1);
    Mail::assertNothingSent();
});
