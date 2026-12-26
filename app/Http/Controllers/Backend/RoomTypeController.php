<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index(Request $request): View
    {
        $roomTypes = RoomType::query();

        if (! $request->user()->isRole(UserRole::Admin)) {
            $roomTypes->where('owner_id', $request->user()->id);
        }

        return view('backend.room-types.index', [
            'roomTypes' => $roomTypes->latest()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('backend.room-types.create', [
            'owners' => $request->user()->isRole(UserRole::Admin)
                ? User::where('role', UserRole::PropertyOwner->value)->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'star' => ['required', 'integer', 'between:1,5'],
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'accessories' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'owner_id' => [
                Rule::requiredIf($request->user()->isRole(UserRole::Admin)),
                'nullable',
                Rule::exists('users', 'id')->where('role', UserRole::PropertyOwner->value),
            ],
        ]);

        $validated['thumbnail'] = $request->file('thumbnail')->store('room-types', 'public');
        $validated['accessories'] = $this->parseAccessories($validated['accessories'] ?? null);
        $validated['owner_id'] = $request->user()->isRole(UserRole::Admin)
            ? $validated['owner_id']
            : $request->user()->id;

        RoomType::create($validated);

        return redirect()->route('room-types.index')->with('success', 'Room type created.');
    }

    public function edit(Request $request, RoomType $roomType): View
    {
        $this->authorizeRoomType($request, $roomType);

        return view('backend.room-types.edit', [
            'roomType' => $roomType,
            'owners' => $request->user()->isRole(UserRole::Admin)
                ? User::where('role', UserRole::PropertyOwner->value)->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'star' => ['required', 'integer', 'between:1,5'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'accessories' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'owner_id' => [
                Rule::requiredIf($request->user()->isRole(UserRole::Admin)),
                'nullable',
                Rule::exists('users', 'id')->where('role', UserRole::PropertyOwner->value),
            ],
        ]);

        $this->authorizeRoomType($request, $roomType);

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($roomType->thumbnail);
            $validated['thumbnail'] = $request->file('thumbnail')->store('room-types', 'public');
        }

        $validated['accessories'] = $this->parseAccessories($validated['accessories'] ?? null);
        if (! $request->user()->isRole(UserRole::Admin)) {
            unset($validated['owner_id']);
        }
        $roomType->update($validated);

        return redirect()->route('room-types.index')->with('success', 'Room type updated.');
    }

    public function destroy(Request $request, RoomType $roomType): RedirectResponse
    {
        $this->authorizeRoomType($request, $roomType);
        Storage::disk('public')->delete($roomType->thumbnail);
        $roomType->delete();

        return redirect()->route('room-types.index')->with('success', 'Room type deleted.');
    }

    private function parseAccessories(?string $accessories): array
    {
        if (! $accessories) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (string $item): string => trim($item),
            explode(',', $accessories),
        )));
    }

    private function authorizeRoomType(Request $request, RoomType $roomType): void
    {
        abort_unless(
            $request->user()->isRole(UserRole::Admin) || $roomType->owner_id === $request->user()->id,
            404,
        );
    }
}
