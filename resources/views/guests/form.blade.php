@extends('layouts.app')
@section('title', isset($guest) ? 'Edit Guest' : 'Add Guest')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-person me-2 text-muted"></i>
        {{ isset($guest) ? 'Edit Guest' : 'Add New Guest' }}
    </h1>
    <a href="{{ route('guests.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        <form action="{{ isset($guest) ? route('guests.update', $guest) : route('guests.store') }}" method="POST">
            @csrf
            @if(isset($guest)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name', $guest->first_name ?? '') }}" required>
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name', $guest->last_name ?? '') }}" required>
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $guest->email ?? '') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $guest->phone ?? '') }}" placeholder="+1-555-0000">
                </div>
                <div class="col-md-6">
                    <label class="form-label">ID / Passport Number</label>
                    <input type="text" name="id_number" class="form-control"
                        value="{{ old('id_number', $guest->id_number ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" class="form-control"
                        value="{{ old('nationality', $guest->nationality ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control"
                        value="{{ old('date_of_birth', isset($guest) && $guest->date_of_birth ? $guest->date_of_birth->format('Y-m-d') : '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"
                        placeholder="Full address...">{{ old('address', $guest->address ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold px-4">
                    <i class="bi bi-check-lg me-1"></i> {{ isset($guest) ? 'Update Guest' : 'Add Guest' }}
                </button>
                <a href="{{ route('guests.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
