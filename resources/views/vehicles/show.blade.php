@extends('layouts.app')

@section('title', 'Vehicle Details')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-truck"></i> Vehicle Details</h4>
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Vehicle Number:</strong> {{ $vehicle->vehicle_number }}
                    </div>
                    <div class="col-md-6">
                        <strong>Type:</strong> {{ ucfirst($vehicle->vehicle_type) }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Make/Model:</strong> {{ $vehicle->make }} {{ $vehicle->model }}
                    </div>
                    <div class="col-md-6">
                        <strong>Year:</strong> {{ $vehicle->year ?: 'N/A' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>License Plate:</strong> {{ $vehicle->license_plate }}
                    </div>
                    <div class="col-md-6">
                        <strong>Capacity:</strong> {{ $vehicle->capacity ?: 'N/A' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Supplier:</strong> {{ $vehicle->supplier->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $vehicle->is_available ? 'success' : 'warning' }}">
                            {{ $vehicle->is_available ? 'Available' : 'Assigned' }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Last Maintenance:</strong> {{ $vehicle->last_maintenance_date?->format('Y-m-d') ?: 'N/A' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Next Maintenance:</strong> {{ $vehicle->next_maintenance_date?->format('Y-m-d') ?: 'N/A' }}
                    </div>
                </div>
                
                <hr>
                
                <h5>Assigned Projects</h5>
                @if($vehicle->projectVehicles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    <th>Assigned Date</th>
                                    <th>Release Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicle->projectVehicles as $pv)
                                <tr>
                                    <td>{{ $pv->project->project_name }}</td>
                                    <td>{{ $pv->assigned_date->format('Y-m-d') }}</td>
                                    <td>{{ $pv->release_date?->format('Y-m-d') ?: 'Active' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $pv->is_active ? 'success' : 'secondary' }}">
                                            {{ $pv->is_active ? 'Active' : 'Released' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No project assignments</p>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
