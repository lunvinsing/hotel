<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::with('roomType');

        if (! $request->user()->isRole(UserRole::Admin)) {
            $rooms->whereHas('roomType', fn ($query) => $query->where('owner_id', $request->user()->id));
        }

        return view('backend.rooms.index', [
            'rooms' => $rooms->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $roomTypes = RoomType::query();
        if (! $request->user()->isRole(UserRole::Admin)) {
            $roomTypes->where('owner_id', $request->user()->id);
        }

        return view('backend.rooms.create', [
            'roomTypes' => $roomTypes->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'title' => ['required', 'string', 'max:100'],
            'floor' => ['required', 'string', 'max:100'],
        ]);

        $this->authorizeRoomType($request, RoomType::findOrFail($validated['room_type_id']));
        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room created.');
    }

    public function edit(Request $request, Room $room): View
    {
        $this->authorizeRoom($request, $room);

        return view('backend.rooms.edit', [
            'room' => $room,
            'roomTypes' => $this->roomTypesFor($request->user()),
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeRoom($request, $room);
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'title' => ['required', 'string', 'max:100'],
            'floor' => ['required', 'string', 'max:100'],
        ]);

        $this->authorizeRoomType($request, RoomType::findOrFail($validated['room_type_id']));
        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room updated.');
    }

    public function destroy(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeRoom($room, $request);
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted.');
    }

    private function authorizeRoom(Request $request, Room $room): void
    {
        $roomType = $room->roomType;
        abort_if(! $roomType, 404);

        $this->authorizeRoomType($request, $roomType);
    }

    private function authorizeRoomType(Request $request, RoomType $roomType): void
    {
        abort_unless(
            $request->user()->isRole(UserRole::Admin) || $roomType->owner_id === $request->user()->id,
            404,
        );
    }

    /**
     * @return Collection<int, RoomType>
     */
    private function roomTypesFor(User $user): Collection
    {
        $roomTypes = RoomType::query();
        if (! $user->isRole(UserRole::Admin)) {
            $roomTypes->where('owner_id', $user->id);
        }

        return $roomTypes->orderBy('title')->get();
    }
}
