@extends('layouts.app')

@section('title', 'Logistic Manager Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-check-circle"></i> Available Vehicles</h5>
                <h2 class="mb-0">{{ $stats['available_vehicles'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-truck"></i> Assigned Vehicles</h5>
                <h2 class="mb-0">{{ $stats['assigned_vehicles'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-folder"></i> Active Projects</h5>
                <h2 class="mb-0">{{ $stats['active_projects'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-diagram-3"></i> Project-Vehicle Allocations</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Vehicle</th>
                                <th>Assigned Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projectVehicles as $pv)
                            <tr>
                                <td>{{ $pv->project_name }}</td>
                                <td>{{ $pv->vehicle_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($pv->assigned_date)->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart"></i> Vehicle Availability</h5>
            </div>
            <div class="card-body">
                @foreach($vehicleAvailability as $va)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>{{ $va->is_available ? 'Available' : 'Assigned' }}</span>
                            <strong>{{ $va->count }}</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-{{ $va->is_available ? 'success' : 'warning' }}" 
                                 style="width: {{ ($va->count / $vehicleAvailability->sum('count')) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
