<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('users are redirected to the dashboard after login', function () {
    $user = User::factory()->create(['role' => UserRole::User]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertRedirect('/dashboard');
});

test('property owners can access backend services', function () {
    $owner = User::factory()->create(['role' => UserRole::PropertyOwner]);

    $this->actingAs($owner)
        ->get('/backend/services')
        ->assertOk();
});

test('regular users cannot access backend services', function () {
    $user = User::factory()->create(['role' => UserRole::User]);

    $this->actingAs($user)
        ->get('/backend/services')
        ->assertForbidden();
});

test('registration only accepts regular and property owner roles', function () {
    $this->post('/register', [
        'name' => 'New Owner',
        'email' => 'owner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ])->assertSessionHasErrors('role');

    $this->assertDatabaseMissing('users', ['email' => 'owner@example.com']);
});

test('property owners can be registered publicly', function () {
    $this->post('/register', [
        'name' => 'New Owner',
        'email' => 'new-owner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'property_owner',
    ])->assertRedirect('/dashboard');

    $this->assertDatabaseHas('users', [
        'email' => 'new-owner@example.com',
        'role' => 'property_owner',
    ]);
});

test('login and registration pages render without home page widgets', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('New to Hotelier?')
        ->assertDontSee('Check in')
        ->assertDontSee('Our Team');

    $this->get('/register')
        ->assertOk()
        ->assertSee('Already registered?')
        ->assertDontSee('Check in')
        ->assertDontSee('Our Team');
});
