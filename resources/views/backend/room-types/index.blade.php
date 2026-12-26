@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Room Types</h1>
            <a href="{{ route('room-types.create') }}" class="btn btn-primary">+ New Room Type</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th>Title</th><th>Price</th><th>Stars</th><th>Accessories</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($roomTypes as $roomType)
                    <tr>
                        <td>{{ $roomType->title }}</td>
                        <td>${{ number_format($roomType->price, 2) }}/Night</td>
                        <td>{{ $roomType->star }}</td>
                        <td>{{ is_array($roomType->accessories) ? implode(', ', $roomType->accessories) : '' }}</td>
                        <td>
                            <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form method="POST" action="{{ route('room-types.destroy', $roomType) }}" class="d-inline" onsubmit="return confirm('Delete this room type?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No room types yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('rooms.index') }}" class="btn btn-dark">Manage Rooms</a>
    </div>
</div>
@endsection
