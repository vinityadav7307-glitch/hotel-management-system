@extends('layouts.app')
@section('title', isset($room) ? 'Edit Room' : 'Add Room')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-door-open me-2 text-muted"></i>
        {{ isset($room) ? 'Edit Room #'.$room->room_number : 'Add New Room' }}
    </h1>
    <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        <form action="{{ isset($room) ? route('rooms.update', $room) : route('rooms.store') }}" method="POST">
            @csrf
            @if(isset($room)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Room Number *</label>
                    <input type="text" name="room_number" class="form-control @error('room_number') is-invalid @enderror"
                        value="{{ old('room_number', $room->room_number ?? '') }}" placeholder="e.g. 101" required>
                    @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Floor *</label>
                    <input type="number" name="floor" class="form-control @error('floor') is-invalid @enderror"
                        value="{{ old('floor', $room->floor ?? '') }}" min="1" max="50" required>
                    @error('floor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Room Type *</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        @foreach(['standard','deluxe','suite','penthouse'] as $type)
                            <option value="{{ $type }}" {{ old('type', $room->type ?? '') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Capacity *</label>
                    <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror"
                        value="{{ old('capacity', $room->capacity ?? '') }}" min="1" max="10" required>
                    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price Per Night ($) *</label>
                    <input type="number" name="price_per_night" step="0.01" class="form-control @error('price_per_night') is-invalid @enderror"
                        value="{{ old('price_per_night', $room->price_per_night ?? '') }}" min="0" required>
                    @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(['available','occupied','maintenance'] as $status)
                            <option value="{{ $status }}" {{ old('status', $room->status ?? 'available') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Amenities</label>
                    <input type="text" name="amenities" class="form-control"
                        value="{{ old('amenities', $room->amenities ?? '') }}" placeholder="e.g. WiFi, AC, TV, Mini Bar">
                    <div class="form-text">Comma-separated list of amenities</div>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Room description...">{{ old('description', $room->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold px-4">
                    <i class="bi bi-check-lg me-1"></i> {{ isset($room) ? 'Update Room' : 'Add Room' }}
                </button>
                <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
