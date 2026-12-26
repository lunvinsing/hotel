@extends('layouts.app')
@section('content')
<div class="container-xxl py-5"><div class="container">
    <h1 class="mb-4">New Room</h1>
    <form method="POST" action="{{ route('rooms.store') }}">@csrf
        @include('backend.rooms.form')
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-dark">Cancel</a>
    </form>
</div></div>
@endsection
