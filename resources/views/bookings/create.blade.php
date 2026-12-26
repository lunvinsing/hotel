@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Reservation</h6>
            <h1 class="mb-0">Book {{ $roomType->title }}</h1>
        </div>
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('bookings.store') }}" class="bg-light rounded p-4 p-md-5">
            @csrf
            <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="guest_name">Guest Name</label>
                    <input id="guest_name" name="guest_name" type="text" class="form-control" value="{{ old('guest_name', auth()->user()->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="guest_email">Email</label>
                    <input id="guest_email" name="guest_email" type="email" class="form-control" value="{{ old('guest_email', auth()->user()->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="guest_phone">Phone</label>
                    <input id="guest_phone" name="guest_phone" type="tel" class="form-control" value="{{ old('guest_phone') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="room_id">Room</label>
                    <select id="room_id" name="room_id" class="form-select">
                        <option value="">Automatically assign an available room</option>
                        @foreach($roomType->rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) old('room_id') === $room->id)>
                                {{ $room->title }} - Floor {{ $room->floor }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="check_in">Check-in</label>
                    <input id="check_in" name="check_in" type="date" min="{{ now()->toDateString() }}" class="form-control" value="{{ old('check_in') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="check_out">Check-out</label>
                    <input id="check_out" name="check_out" type="date" class="form-control" value="{{ old('check_out') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="adults">Adults</label>
                    <input id="adults" name="adults" type="number" min="1" max="20" class="form-control" value="{{ old('adults', 1) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="children">Children</label>
                    <input id="children" name="children" type="number" min="0" max="20" class="form-control" value="{{ old('children', 0) }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="notes">Notes</label>
                    <textarea id="notes" name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary py-3 px-5">Book and Confirm</button>
                    <a href="{{ route('pages.home') }}#rooms" class="btn btn-outline-dark py-3 px-5">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
