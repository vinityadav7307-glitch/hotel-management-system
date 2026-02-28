@extends('layouts.app')
@section('title', 'Rooms - LuxeStay Hotel')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-door-open me-2 text-muted"></i>Rooms</h1>
    <a href="{{ route('rooms.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg me-1"></i> Add Room
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status')=='available'?'selected':'' }}>Available</option>
                    <option value="occupied"  {{ request('status')=='occupied'?'selected':'' }}>Occupied</option>
                    <option value="maintenance" {{ request('status')=='maintenance'?'selected':'' }}>Maintenance</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="standard" {{ request('type')=='standard'?'selected':'' }}>Standard</option>
                    <option value="deluxe"   {{ request('type')=='deluxe'?'selected':'' }}>Deluxe</option>
                    <option value="suite"    {{ request('type')=='suite'?'selected':'' }}>Suite</option>
                    <option value="penthouse" {{ request('type')=='penthouse'?'selected':'' }}>Penthouse</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Rooms Grid -->
<div class="row g-3">
    @forelse($rooms as $room)
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="card room-card position-relative">
            <div class="room-type-badge">{{ ucfirst($room->type) }}</div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="room-number me-2">Room {{ $room->room_number }}</div>
                </div>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-people text-muted"></i>
                    <span class="text-muted small">Capacity: {{ $room->capacity }}</span>
                    <i class="bi bi-building text-muted ms-2"></i>
                    <span class="text-muted small">Floor {{ $room->floor }}</span>
                </div>
                <div class="room-price mb-2">${{ number_format($room->price_per_night, 0) }}<span class="text-muted fw-normal" style="font-size:.8rem">/night</span></div>
                <span class="badge-status badge-{{ $room->status }}">{{ ucfirst($room->status) }}</span>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-secondary flex-fill">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="flex-fill">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this room?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-door-closed display-4 d-block mb-3"></i>
        No rooms found. <a href="{{ route('rooms.create') }}">Add your first room</a>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $rooms->links() }}</div>
@endsection
