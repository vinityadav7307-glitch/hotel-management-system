@extends('layouts.app')
@section('title', 'Dashboard - LuxeStay Hotel')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-speedometer2 me-2 text-muted"></i>Dashboard</h1>
    <span class="text-muted small">{{ now()->format('l, F j, Y') }}</span>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card rooms">
            <div class="stat-icon"><i class="bi bi-door-open"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_rooms'] }}</div>
                <div class="stat-label">Total Rooms</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bookings">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div>
                <div class="stat-value">{{ $stats['active_bookings'] }}</div>
                <div class="stat-label">Active Bookings</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card guests">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_guests'] }}</div>
                <div class="stat-label">Total Guests</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card revenue">
            <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            <div>
                <div class="stat-value">${{ number_format($stats['monthly_revenue'], 0) }}</div>
                <div class="stat-label">This Month Revenue</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Room Availability -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-grid me-2 text-muted"></i>Room Availability</span>
            </div>
            <div class="card-body">
                @php
                    $available = $stats['available_rooms'];
                    $occupied  = $stats['occupied_rooms'];
                    $total     = $stats['total_rooms'];
                    $pct = $total > 0 ? round($occupied / $total * 100) : 0;
                @endphp
                <div class="text-center mb-3">
                    <div style="font-size:3rem;font-weight:800;color:var(--primary)">{{ $pct }}%</div>
                    <div class="text-muted small">Occupancy Rate</div>
                </div>
                <div class="progress mb-3" style="height:10px;border-radius:10px">
                    <div class="progress-bar" style="width:{{ $pct }}%;background:var(--accent)"></div>
                </div>
                <div class="d-flex justify-content-between text-center">
                    <div>
                        <div class="fw-bold text-success">{{ $available }}</div>
                        <div class="text-muted" style="font-size:.78rem">Available</div>
                    </div>
                    <div>
                        <div class="fw-bold text-danger">{{ $occupied }}</div>
                        <div class="text-muted" style="font-size:.78rem">Occupied</div>
                    </div>
                    <div>
                        <div class="fw-bold text-warning">{{ $stats['maintenance_rooms'] ?? 0 }}</div>
                        <div class="text-muted" style="font-size:.78rem">Maintenance</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar me-2 text-muted"></i>Recent Bookings</span>
                <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-gold">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $booking->guest->full_name ?? 'N/A' }}</div>
                                <div class="text-muted" style="font-size:.8rem">{{ $booking->guest->email ?? '' }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark">{{ $booking->room->room_number ?? 'N/A' }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                            <td><span class="badge-status badge-{{ strtolower(str_replace(' ','',$booking->status)) }}">{{ ucfirst($booking->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No bookings yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
