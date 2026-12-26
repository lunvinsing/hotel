@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label" for="title">Room Name / Number</label>
        <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $room->title ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="room_type_id">Room Type</label>
        <select id="room_type_id" name="room_type_id" class="form-select" required>
            <option value="">Select room type</option>
            @foreach($roomTypes as $roomType)
                <option value="{{ $roomType->id }}" @selected((int) old('room_type_id', $room->room_type_id ?? 0) === $roomType->id)>{{ $roomType->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="floor">Floor</label>
        <input id="floor" name="floor" type="text" class="form-control" value="{{ old('floor', $room->floor ?? '') }}" required>
    </div>
</div>
