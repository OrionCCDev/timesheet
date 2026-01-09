@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck"></i> Vehicles</h2>
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Vehicle
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('vehicles.index') }}" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by vehicle number or license plate" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="is_available" class="form-select">
                    <option value="">All</option>
                    <option value="1" {{ request('is_available') === '1' ? 'selected' : '' }}>Available</option>
                    <option value="0" {{ request('is_available') === '0' ? 'selected' : '' }}>Assigned</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Vehicle Number</th>
                        <th>Type</th>
                        <th>Make/Model</th>
                        <th>License Plate</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->vehicle_number }}</td>
                        <td>{{ ucfirst($vehicle->vehicle_type) }}</td>
                        <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                        <td>{{ $vehicle->license_plate }}</td>
                        <td>{{ $vehicle->supplier->name }}</td>
                        <td>
                            <span class="badge bg-{{ $vehicle->is_available ? 'success' : 'warning' }}">
                                {{ $vehicle->is_available ? 'Available' : 'Assigned' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No vehicles found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $vehicles->links() }}
        </div>
    </div>
</div>
@endsection
