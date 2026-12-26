@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label" for="title">Title</label>
        <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $roomType->title ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="price">Price per Night</label>
        <input id="price" name="price" type="number" min="0" step="0.01" class="form-control" value="{{ old('price', $roomType->price ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="star">Stars</label>
        <select id="star" name="star" class="form-select" required>
            @for($star = 1; $star <= 5; $star++)
                <option value="{{ $star }}" @selected((int) old('star', $roomType->star ?? 4) === $star)>{{ $star }}</option>
            @endfor
        </select>
    </div>
    @if(auth()->user()->isRole(\App\Enums\UserRole::Admin))
        <div class="col-md-6">
            <label class="form-label" for="owner_id">Property Owner</label>
            <select id="owner_id" name="owner_id" class="form-select" required>
                <option value="">Select property owner</option>
                @foreach($owners as $owner)
                    <option value="{{ $owner->id }}" @selected((int) old('owner_id', $roomType->owner_id ?? 0) === $owner->id)>{{ $owner->name }} ({{ $owner->email }})</option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="col-md-6">
        <label class="form-label" for="thumbnail">Thumbnail</label>
        <input id="thumbnail" name="thumbnail" type="file" class="form-control" accept="image/jpeg,image/png,image/webp" @unless(isset($roomType)) required @endunless>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="accessories">Accessories (comma separated)</label>
        <input id="accessories" name="accessories" type="text" class="form-control" value="{{ old('accessories', isset($roomType) ? implode(', ', $roomType->accessories ?? []) : '') }}" placeholder="King Bed, Bathroom, WiFi">
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" class="form-control" rows="5">{{ old('description', $roomType->description ?? '') }}</textarea>
    </div>
</div>
