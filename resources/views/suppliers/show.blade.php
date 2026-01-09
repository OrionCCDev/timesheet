@extends('layouts.app')

@section('title', 'Supplier Details')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-building"></i> Supplier Details</h4>
                <div>
                    @if(auth()->user()->isLogisticManager())
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    @endif
                    <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Name:</strong>
                        <p>{{ $supplier->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <p>
                            <span class="badge bg-{{ $supplier->is_active ? 'success' : 'danger' }}">
                                {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Contact Person:</strong>
                        <p>{{ $supplier->contact_person ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Phone:</strong>
                        <p>{{ $supplier->phone ?? '-' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <strong>Email:</strong>
                        <p>{{ $supplier->email ?? '-' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <strong>Address:</strong>
                        <p>{{ $supplier->address ?? '-' }}</p>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Vehicles</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Vehicle Number</th>
                                <th>Type</th>
                                <th>License Plate</th>
                                <th>Status</th>
                                <th>Timesheets</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->vehicles as $vehicle)
                            <tr>
                                <td>
                                    <a href="{{ route('vehicles.show', $vehicle) }}">
                                        {{ $vehicle->vehicle_number }}
                                    </a>
                                </td>
                                <td>{{ ucfirst($vehicle->vehicle_type) }}</td>
                                <td>{{ $vehicle->license_plate }}</td>
                                <td>
                                    <span class="badge bg-{{ $vehicle->is_available ? 'success' : 'warning' }}">
                                        {{ $vehicle->is_available ? 'Available' : 'Assigned' }}
                                    </span>
                                </td>
                                <td>{{ $vehicle->timesheets_count }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No vehicles found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
