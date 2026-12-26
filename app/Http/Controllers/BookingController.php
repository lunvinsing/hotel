<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Mail\BookingConfirmation;
use App\Mail\BookingOwnerNotification;
use App\Models\Booking;
use App\Models\RoomType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function create(RoomType $roomType): View
    {
        return view('bookings.create', [
            'roomType' => $roomType->load('rooms'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'room_id' => ['nullable', 'integer'],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['required', 'email', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = DB::transaction(function () use ($request, $validated): Booking {
            $roomType = RoomType::with('owner')
                ->lockForUpdate()
                ->findOrFail($validated['room_type_id']);

            if (! $roomType->owner) {
                throw ValidationException::withMessages([
                    'room_type_id' => 'This room type has no property owner assigned yet.',
                ]);
            }

            $availableRooms = $roomType->rooms()
                ->whereDoesntHave('bookings', function ($query) use ($validated): void {
                    $query->where('status', '!=', 'cancelled')
                        ->where('check_in', '<', $validated['check_out'])
                        ->where('check_out', '>', $validated['check_in']);
                });

            if (! empty($validated['room_id'])) {
                $availableRooms->whereKey($validated['room_id']);
            }

            $room = $availableRooms->lockForUpdate()->first();

            if (! $room) {
                throw ValidationException::withMessages([
                    'room_id' => 'No room of this type is available for the selected dates.',
                ]);
            }

            return Booking::create([
                ...$validated,
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'children' => $validated['children'] ?? 0,
                'status' => 'confirmed',
            ])->load(['roomType.owner', 'room']);
        });

        Mail::to($booking->guest_email)->send(new BookingConfirmation($booking));
        Mail::to($booking->roomType->owner->email)->send(new BookingOwnerNotification($booking));

        return redirect()->route('bookings.index')
            ->with('success', 'Booking saved. Confirmation emails have been sent.');
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isRole(UserRole::Admin)) {
            $bookings = Booking::with(['roomType', 'room', 'user'])->latest()->get();
        } elseif ($user->isRole(UserRole::PropertyOwner)) {
            $bookings = Booking::with(['roomType', 'room', 'user'])
                ->whereHas('roomType', fn ($query) => $query->where('owner_id', $user->id))
                ->latest()
                ->get();
        } else {
            $bookings = Booking::with(['roomType', 'room'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('bookings.index', ['bookings' => $bookings]);
    }
}
