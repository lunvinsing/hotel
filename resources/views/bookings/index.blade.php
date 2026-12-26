@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">Bookings</h1>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th>Guest</th><th>Room Type</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->guest_name }}<br><small>{{ $booking->guest_email }}</small></td>
                        <td>{{ $booking->roomType->title }}</td>
                        <td>{{ $booking->room?->title ?? 'Any available room' }}</td>
                        <td>{{ $booking->check_in->format('d M Y') }}</td>
                        <td>{{ $booking->check_out->format('d M Y') }}</td>
                        <td><span class="badge bg-primary">{{ ucfirst($booking->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No bookings found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
