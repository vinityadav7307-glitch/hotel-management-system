@extends('layouts.app')
@section('title', 'Bookings - LuxeStay Hotel')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-calendar-check me-2 text-muted"></i>Bookings</h1>
    <a href="{{ route('bookings.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg me-1"></i> New Booking
    </a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Bookings</span>
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Status</option>
                @foreach(['confirmed','checked_in','checked_out','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td><span class="text-muted small">{{ $booking->id }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $booking->guest->full_name ?? 'N/A' }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $booking->guest->phone ?? '' }}</div>
                    </td>
                    <td><span class="badge bg-light text-dark fw-semibold">{{ $booking->room->room_number ?? 'N/A' }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                    <td class="fw-semibold">${{ number_format($booking->total_amount, 2) }}</td>
                    <td><span class="badge-status badge-{{ str_replace('_','',$booking->status) }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete booking?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No bookings found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $bookings->links() }}</div>
</div>
@endsection
