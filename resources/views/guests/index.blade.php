@extends('layouts.app')
@section('title', 'Guests - LuxeStay Hotel')

@section('content')
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-people me-2 text-muted"></i>Guests</h1>
    <a href="{{ route('guests.create') }}" class="btn btn-gold">
        <i class="bi bi-person-plus me-1"></i> Add Guest
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-gold">Search</button>
                @if(request('search'))
                    <a href="{{ route('guests.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Guest</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>ID/Passport</th>
                    <th>Nationality</th>
                    <th>Bookings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;background:var(--accent-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary);font-size:.85rem;">
                                {{ strtoupper(substr($guest->first_name,0,1).substr($guest->last_name,0,1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $guest->full_name }}</div>
                                <div class="text-muted" style="font-size:.75rem">Since {{ $guest->created_at->format('M Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $guest->email }}</td>
                    <td>{{ $guest->phone ?? '-' }}</td>
                    <td><span class="text-muted small">{{ $guest->id_number ?? '-' }}</span></td>
                    <td>{{ $guest->nationality ?? '-' }}</td>
                    <td><span class="badge bg-light text-dark">{{ $guest->bookings_count ?? 0 }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('guests.show', $guest) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('guests.destroy', $guest) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete guest?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No guests found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $guests->links() }}</div>
</div>
@endsection
