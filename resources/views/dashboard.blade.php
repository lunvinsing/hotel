@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Account</h6>
            <h1 class="mb-3">{{ ucfirst(str_replace('_', ' ', auth()->user()->role->value)) }} Dashboard</h1>
        </div>

        <div class="row g-4 justify-content-center">
            @if(auth()->user()->isRole(\App\Enums\UserRole::Admin))
                <div class="col-md-4">
                    <div class="bg-dark rounded p-4 text-white h-100">
                        <h5 class="text-primary text-uppercase">Administration</h5>
                        <p>Manage hotel services and application records.</p>
                        <a href="{{ route('services.index') }}" class="btn btn-primary mb-2">Manage Services</a>
                        <a href="{{ route('room-types.index') }}" class="btn btn-primary mb-2">Manage Room Types</a>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary">Manage Rooms</a>
                    </div>
                </div>
            @elseif(auth()->user()->isRole(\App\Enums\UserRole::PropertyOwner))
                <div class="col-md-4">
                    <div class="bg-dark rounded p-4 text-white h-100">
                        <h5 class="text-primary text-uppercase">Property Management</h5>
                        <p>Manage the services for your property.</p>
                        <a href="{{ route('services.index') }}" class="btn btn-primary mb-2">Manage Services</a>
                        <a href="{{ route('room-types.index') }}" class="btn btn-primary mb-2">Manage Room Types</a>
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary">Manage Rooms</a>
                    </div>
                </div>
            @else
                <div class="col-md-4">
                    <div class="bg-dark rounded p-4 text-white h-100">
                        <h5 class="text-primary text-uppercase">Guest Account</h5>
                        <p>Browse rooms, services, and make a reservation.</p>
                        <a href="{{ route('pages.home') }}" class="btn btn-primary">Explore Hotel</a>
                    </div>
                </div>
            @endif

            <div class="col-md-4">
                <div class="border rounded p-4 h-100">
                    <h5 class="text-primary text-uppercase">Account</h5>
                    <p class="mb-1"><strong>{{ auth()->user()->name }}</strong></p>
                    <p>{{ auth()->user()->email }}</p>
                    <a href="{{ route('bookings.index') }}" class="btn btn-primary mb-2">View Bookings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
