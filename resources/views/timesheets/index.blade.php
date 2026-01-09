@extends('layouts.app')

@section('title', 'Timesheets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clock-history"></i> Timesheets</h2>
    @if(auth()->user()->isDocumentController())
    <a href="{{ route('timesheets.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Timesheet
    </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('timesheets.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <a href="{{ route('timesheets.index') }}" class="btn btn-secondary w-100">Clear</a>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Project</th>
                        <th>Vehicle</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Hours</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timesheets as $timesheet)
                    <tr>
                        <td>{{ $timesheet->timesheet_date->format('Y-m-d') }}</td>
                        <td>{{ $timesheet->project->project_name }}</td>
                        <td>{{ $timesheet->vehicle->vehicle_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($timesheet->start_time)->format('H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($timesheet->end_time)->format('H:i') }}</td>
                        <td>{{ $timesheet->total_hours }}</td>
                        <td>
                            <span class="badge bg-{{ $timesheet->approval_status === 'approved' ? 'success' : ($timesheet->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($timesheet->approval_status) }}
                            </span>
                        </td>
                        <td>{{ $timesheet->creator->name }}</td>
                        <td>
                            <a href="{{ route('timesheets.show', $timesheet) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($timesheet->approval_status === 'pending' && ($timesheet->created_by === auth()->id() || auth()->user()->isManagerChecker()))
                            <a href="{{ route('timesheets.edit', $timesheet) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif
                            @if(auth()->user()->isManagerChecker() && $timesheet->approval_status === 'pending')
                            <form action="{{ route('timesheets.approve', $timesheet) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this timesheet?')">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No timesheets found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $timesheets->links() }}
        </div>
    </div>
</div>
@endsection
