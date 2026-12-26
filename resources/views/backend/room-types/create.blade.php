@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">New Room Type</h1>
        <form method="POST" action="{{ route('room-types.store') }}" enctype="multipart/form-data">
            @csrf
            @include('backend.room-types.form')
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('room-types.index') }}" class="btn btn-outline-dark">Cancel</a>
        </form>
    </div>
</div>
@endsection
