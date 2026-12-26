<?php

use App\Enums\UserRole;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('property owner can create a room type', function () {
    Storage::fake('public');
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);

    $this->actingAs($owner)->post('/backend/room-types', [
        'title' => 'Deluxe Suite',
        'price' => 125,
        'star' => 5,
        'thumbnail' => UploadedFile::fake()->create('suite.jpg', 100, 'image/jpeg'),
        'accessories' => 'King Bed, WiFi, Bath',
        'description' => 'A spacious suite.',
    ])->assertRedirect('/backend/room-types');

    $this->assertDatabaseHas('room_types', [
        'title' => 'Deluxe Suite',
        'price' => 125,
    ]);
});

test('property owner can create a room', function () {
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $roomType = RoomType::create([
        'owner_id' => $owner->id,
        'title' => 'Standard',
        'price' => 80,
        'star' => 3,
        'thumbnail' => 'room-types/standard.jpg',
        'accessories' => ['Bed', 'WiFi'],
        'description' => 'Standard room.',
    ]);

    $this->actingAs($owner)->post('/backend/rooms', [
        'room_type_id' => $roomType->id,
        'title' => 'Room 101',
        'floor' => 'First',
    ])->assertRedirect('/backend/rooms');

    $this->assertDatabaseHas('rooms', [
        'room_type_id' => $roomType->id,
        'title' => 'Room 101',
        'floor' => 'First',
    ]);
});

test('regular users cannot manage rooms', function () {
    $user = User::factory()->create(['role' => UserRole::User]);

    $this->actingAs($user)
        ->get('/backend/rooms')
        ->assertForbidden();
});

test('property owners cannot edit another owners room or room type', function () {
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $otherOwner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $roomType = RoomType::create([
        'owner_id' => $otherOwner->id,
        'title' => 'Other Owner Suite',
        'price' => 100,
        'star' => 4,
        'thumbnail' => 'room-types/other.jpg',
        'accessories' => [],
        'description' => 'Other property.',
    ]);
    $room = Room::create([
        'room_type_id' => $roomType->id,
        'title' => 'Room 201',
        'floor' => 'Second',
    ]);

    $this->actingAs($owner)
        ->get(route('room-types.edit', $roomType))
        ->assertNotFound();

    $this->actingAs($owner)
        ->put(route('rooms.update', $room), [
            'room_type_id' => $roomType->id,
            'title' => 'Changed Room',
            'floor' => 'Third',
        ])
        ->assertNotFound();
});

test('admin can assign a room type to a property owner', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);

    $this->actingAs($admin)->post('/backend/room-types', [
        'owner_id' => $owner->id,
        'title' => 'Assigned Suite',
        'price' => 120,
        'star' => 4,
        'thumbnail' => UploadedFile::fake()->create('suite.jpg', 100, 'image/jpeg'),
        'accessories' => 'WiFi, Bath',
        'description' => 'Assigned to a property.',
    ])->assertRedirect('/backend/room-types');

    $this->assertDatabaseHas('room_types', [
        'owner_id' => $owner->id,
        'title' => 'Assigned Suite',
    ]);
});
