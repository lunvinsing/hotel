@extends('layouts.app')
@section('content')
<div class="container-xxl py-5"><div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Rooms</h1>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ New Room</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Room</th><th>Room Type</th><th>Floor</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($rooms as $room)
                <tr><td>{{ $room->title }}</td><td>{{ $room->roomType?->title }}</td><td>{{ $room->floor }}</td><td>
                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline" onsubmit="return confirm('Delete this room?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                </td></tr>
            @empty
                <tr><td colspan="4" class="text-center">No rooms yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ route('room-types.index') }}" class="btn btn-dark">Manage Room Types</a>
</div></div>
@endsection
