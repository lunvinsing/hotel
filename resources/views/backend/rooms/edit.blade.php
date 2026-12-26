@extends('layouts.app')
@section('content')
<div class="container-xxl py-5"><div class="container">
    <h1 class="mb-4">Edit Room</h1>
    <form method="POST" action="{{ route('rooms.update', $room) }}">@csrf @method('PUT')
        @include('backend.rooms.form', ['room' => $room])
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-dark">Cancel</a>
    </form>
</div></div>
@endsection
