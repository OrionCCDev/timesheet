@extends('layouts.app')

@section('title', 'Project Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-folder"></i> Project Details</h4>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Project Code:</strong> {{ $project->project_code }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $project->status === 'active' ? 'success' : ($project->status === 'completed' ? 'primary' : ($project->status === 'on_hold' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Project Name:</strong> {{ $project->project_name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Location:</strong> {{ $project->location ?: 'N/A' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Start Date:</strong> {{ $project->start_date->format('Y-m-d') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Expected End Date:</strong> {{ $project->expected_end_date->format('Y-m-d') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Actual End Date:</strong> {{ $project->actual_end_date?->format('Y-m-d') ?: 'N/A' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Project Manager:</strong> {{ $project->project_manager ?: 'N/A' }}
                    </div>
                </div>
                
                @if($project->description)
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mt-2">{{ $project->description }}</p>
                </div>
                @endif
                
                <hr>
                
                <h5>Assigned Vehicles</h5>
                @if($project->projectVehicles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Vehicle Number</th>
                                    <th>Type</th>
                                    <th>Supplier</th>
                                    <th>Assigned Date</th>
                                    <th>Release Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->projectVehicles as $pv)
                                <tr>
                                    <td>{{ $pv->vehicle->vehicle_number }}</td>
                                    <td>{{ ucfirst($pv->vehicle->vehicle_type) }}</td>
                                    <td>{{ $pv->vehicle->supplier->name }}</td>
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
                    <p class="text-muted">No vehicles assigned</p>
                @endif
                
                <hr>
                
                <h5>Timesheets</h5>
                @if($project->timesheets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Hours</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->timesheets->take(10) as $timesheet)
                                <tr>
                                    <td>{{ $timesheet->timesheet_date->format('Y-m-d') }}</td>
                                    <td>{{ $timesheet->vehicle->vehicle_number }}</td>
                                    <td>{{ $timesheet->total_hours }}</td>
                                    <td>
                                        <span class="badge bg-{{ $timesheet->approval_status === 'approved' ? 'success' : ($timesheet->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($timesheet->approval_status) }}
                                        </span>
                                    </td>
                                    <td>{{ $timesheet->creator->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('timesheets.index', ['project_id' => $project->id]) }}" class="btn btn-sm btn-outline-primary">View All Timesheets</a>
                    </div>
                @else
                    <p class="text-muted">No timesheets yet</p>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
