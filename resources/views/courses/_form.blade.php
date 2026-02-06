@php
$course = $course ?? null;
@endphp

@if ($errors->has('limit'))
<div class="class=alert alert-danger fs-3" id="errorMessage">
    {{ $errors->first('limit') }}
</div>
@endif

<div class="mb-5">
    <label for="name" class="form-label fs-2">Name</label>
    <input type="text" class="form-control fs-2 @error('name') is-invalid @enderror" value="{{ old('name', $course?->name) }}" id="name" name="name"
        placeholder="Enter category name">
    @error('name')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>
<div class="mb-5">
    <label for="description" class="form-label fs-2">Description</label>
    <textarea class="form-control fs-2 @error('description') is-invalid @enderror" value="{{ old('description', $course?->description) }}" id="description" name="description"
        placeholder="Enter description"></textarea>
    @error('description')
        <div class="invalid-feedback fs-3">{{ $message }}
    @enderror
    </div>
</div>
<div class="mb-5">
    <label for="hours" class="form-label fs-2">Hours</label>
    <input class="form-control fs-2 @error('hours') is-invalid @enderror" value="{{ old('hours', $course?->hours) }}" id="hours" name="hours"
        placeholder="Enter description">
    @error('hours')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>
<div class="mb-5">
    <label for="price" class="form-label fs-2">Price</label>
    <input class="form-control fs-2 @error('price') is-invalid @enderror" value="{{ old('price', $course?->price) }}" id="price" name="price"
        placeholder="Enter price">
    @error('price')
        <div class="invalid-feedback fs-3">{{ $message }}</div>
    @enderror
</div>
<div class="mb-5">
    <label for="start_date" class="form-label fs-2">Начало курса</label>
    <input type="date" class="form-control fs-2 @error('start_date') is-invalid @enderror" value="{{ old('start_date', $course?->start_date) }}" id="start_date" name="start_date">
    @error('date')
        <div class="invalid-feedback fs-3">{{$message}}</div>
    @enderror
        
</div>
<div class="mb-5">
    <label for="end_date" class="form-label fs-2">Конец курса</label>
    <input type="date" class="form-control fs-2 @error('date') is-invalid @enderror" value="{{ old('end_date', $course?->end_date) }}" id="end_date" name="end_date">
    @error('date')
        <div class="invalid-feedback fs-3">{{$message}}</div>

    @enderror
</div>