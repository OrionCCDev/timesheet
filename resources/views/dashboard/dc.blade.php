@extends('layouts.app')

@section('title', 'Document Controller Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-day"></i> Today</h5>
                <h2 class="mb-0">{{ $stats['today_timesheets'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-week"></i> This Week</h5>
                <h2 class="mb-0">{{ $stats['week_timesheets'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar-month"></i> This Month</h5>
                <h2 class="mb-0">{{ $stats['month_timesheets'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-hourglass-split"></i> Pending</h5>
                <h2 class="mb-0">{{ $stats['pending_submissions'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="bi bi-clock-history"></i> My Recent Timesheets</h5>
                <a href="{{ route('timesheets.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> New Timesheet
                </a>
            </div>
            <div class="card-body">
                @if($myTimesheets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Project</th>
                                    <th>Vehicle</th>
                                    <th>Hours</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myTimesheets as $timesheet)
                                <tr>
                                    <td>{{ $timesheet->timesheet_date->format('Y-m-d') }}</td>
                                    <td>{{ $timesheet->project->project_name }}</td>
                                    <td>{{ $timesheet->vehicle->vehicle_number }}</td>
                                    <td>{{ $timesheet->total_hours }}</td>
                                    <td>
                                        <span class="badge bg-{{ $timesheet->approval_status === 'approved' ? 'success' : ($timesheet->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($timesheet->approval_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('timesheets.show', $timesheet) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($timesheet->approval_status === 'pending')
                                        <a href="{{ route('timesheets.edit', $timesheet) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('timesheets.index') }}" class="btn btn-outline-primary">View All Timesheets</a>
                    </div>
                @else
                    <p class="text-muted">No timesheets yet. <a href="{{ route('timesheets.create') }}">Create your first timesheet</a></p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('timesheets.create') }}" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-plus-circle"></i> Create Timesheet
                </a>
                <a href="{{ route('timesheets.index', ['status' => 'pending']) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-hourglass-split"></i> Pending Submissions
                </a>
                <a href="{{ route('timesheets.index', ['status' => 'approved']) }}" class="btn btn-success w-100">
                    <i class="bi bi-check-circle"></i> Approved Timesheets
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
