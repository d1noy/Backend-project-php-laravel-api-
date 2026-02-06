@php
$lesson = $lesson ?? null;
@endphp

<div class="mb-5">
    <label for="name" class="form-label fs-2">Name</label>
    <input type="text" class="form-control fs-2 @error('name') is-invalid @enderror" value="{{ old('name', $lesson?->name) }}" id="name" name="name"
        placeholder="Enter category name">
    @error('name')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>
<div class="mb-5">
    <label for="description" class="form-label fs-2">Description</label>
    <textarea class="form-control fs-2 @error('description') is-invalid @enderror" value="{{ old('description', $lesson?->description) }}" id="description" name="description"
        placeholder="Enter description"></textarea>
    @error('description')
        <div class="invalid-feedback fs-3">{{ $message }}
    @enderror
    </div>
</div>
<div class="mb-5">
    <label for="video" class="form-label fs-2">Video</label>
    <input class="form-control fs-2 @error('video') is-invalid @enderror" value="{{ old('video', $lesson?->video) }}" id="video" name="video"
        placeholder="Enter description">
    @error('video')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>
<div class="mb-5">
    <label for="hours" class="form-label fs-2">Hours</label>
    <input class="form-control fs-2 @error('hours') is-invalid @enderror" value="{{ old('hours', $lesson?->hours) }}" id="hours" name="hours"
        placeholder="Enter description">
    @error('hours')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>