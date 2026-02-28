@extends('layouts.app')
@section('title', isset($booking) ? 'Edit Booking' : 'New Booking')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-calendar-check me-2 text-muted"></i>
        {{ isset($booking) ? 'Edit Booking #'.$booking->id : 'New Booking' }}
    </h1>
    <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width:750px">
    <div class="card-body p-4">
        <form action="{{ isset($booking) ? route('bookings.update', $booking) : route('bookings.store') }}" method="POST">
            @csrf
            @if(isset($booking)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Guest *</label>
                    <select name="guest_id" class="form-select @error('guest_id') is-invalid @enderror" required>
                        <option value="">Select Guest</option>
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id ?? '') == $guest->id ? 'selected' : '' }}>
                                {{ $guest->full_name }} — {{ $guest->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('guest_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Room *</label>
                    <select name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                        <option value="">Select Room</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id ?? '') == $room->id ? 'selected' : '' }}>
                                Room {{ $room->room_number }} — {{ ucfirst($room->type) }} — ${{ number_format($room->price_per_night,0) }}/night
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Check-in Date *</label>
                    <input type="date" name="check_in" class="form-control @error('check_in') is-invalid @enderror"
                        value="{{ old('check_in', isset($booking) ? $booking->check_in->format('Y-m-d') : '') }}" required>
                    @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Check-out Date *</label>
                    <input type="date" name="check_out" class="form-control @error('check_out') is-invalid @enderror"
                        value="{{ old('check_out', isset($booking) ? $booking->check_out->format('Y-m-d') : '') }}" required>
                    @error('check_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Adults *</label>
                    <input type="number" name="adults" class="form-control" value="{{ old('adults', $booking->adults ?? 1) }}" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Children</label>
                    <input type="number" name="children" class="form-control" value="{{ old('children', $booking->children ?? 0) }}" min="0">
                </div>
                @if(isset($booking))
                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        @foreach(['confirmed','checked_in','checked_out','cancelled'] as $status)
                            <option value="{{ $status }}" {{ old('status', $booking->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-12">
                    <label class="form-label">Special Requests</label>
                    <textarea name="special_requests" class="form-control" rows="3"
                        placeholder="Any special requests or notes...">{{ old('special_requests', $booking->special_requests ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold px-4">
                    <i class="bi bi-check-lg me-1"></i> {{ isset($booking) ? 'Update Booking' : 'Create Booking' }}
                </button>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
