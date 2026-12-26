@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">Edit Room Type</h1>
        <form method="POST" action="{{ route('room-types.update', $roomType) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('backend.room-types.form', ['roomType' => $roomType])
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('room-types.index') }}" class="btn btn-outline-dark">Cancel</a>
        </form>
    </div>
</div>
@endsection
