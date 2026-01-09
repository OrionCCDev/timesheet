@extends('layouts.app')

@section('title', 'Manager Checker Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-folder"></i> Active Projects</h5>
                <h2 class="mb-0">{{ $stats['total_projects'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-truck"></i> Active Vehicles</h5>
                <h2 class="mb-0">{{ $stats['active_vehicles'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clock-history"></i> Pending Approvals</h5>
                <h2 class="mb-0">{{ $stats['pending_approvals'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-list-check"></i> Total Timesheets</h5>
                <h2 class="mb-0">{{ $stats['total_timesheets'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-hourglass-split"></i> Pending Timesheet Approvals</h5>
            </div>
            <div class="card-body">
                @if($pendingTimesheets->count() > 0)
                    <form action="{{ route('timesheets.bulk-approve') }}" method="POST" id="bulkApproveForm">
                        @csrf
                        <div class="mb-3">
                            <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('approve')">
                                <i class="bi bi-check-circle"></i> Approve Selected
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('reject')">
                                <i class="bi bi-x-circle"></i> Reject Selected
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="selectAll"></th>
                                        <th>Date</th>
                                        <th>Project</th>
                                        <th>Vehicle</th>
                                        <th>Hours</th>
                                        <th>Created By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingTimesheets as $timesheet)
                                    <tr>
                                        <td><input type="checkbox" name="timesheet_ids[]" value="{{ $timesheet->id }}"></td>
                                        <td>{{ $timesheet->timesheet_date->format('Y-m-d') }}</td>
                                        <td>{{ $timesheet->project->project_name }}</td>
                                        <td>{{ $timesheet->vehicle->vehicle_number }}</td>
                                        <td>{{ $timesheet->total_hours }}</td>
                                        <td>{{ $timesheet->creator->name }}</td>
                                        <td>
                                            <a href="{{ route('timesheets.show', $timesheet) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <input type="hidden" name="action" id="bulkAction">
                        <div id="rejectReasonDiv" style="display:none;" class="mt-3">
                            <label>Rejection Reason:</label>
                            <textarea name="rejection_reason" class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                @else
                    <p class="text-muted">No pending approvals</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-check-circle"></i> Recent Approvals</h5>
            </div>
            <div class="card-body">
                @if($recentApprovals->count() > 0)
                    <div class="list-group">
                        @foreach($recentApprovals->take(10) as $timesheet)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $timesheet->project->project_name }}</strong><br>
                                    <small>{{ $timesheet->vehicle->vehicle_number }}</small>
                                </div>
                                <span class="badge bg-{{ $timesheet->approval_status === 'approved' ? 'success' : 'danger' }}">
                                    {{ ucfirst($timesheet->approval_status) }}
                                </span>
                            </div>
                            <small class="text-muted">{{ $timesheet->approval_date->diffForHumans() }}</small>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No recent approvals</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('input[name="timesheet_ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    function bulkAction(action) {
        const checked = document.querySelectorAll('input[name="timesheet_ids[]"]:checked');
        if (checked.length === 0) {
            alert('Please select at least one timesheet');
            return;
        }
        
        document.getElementById('bulkAction').value = action;
        
        if (action === 'reject') {
            document.getElementById('rejectReasonDiv').style.display = 'block';
            const reason = prompt('Enter rejection reason:');
            if (!reason) return;
            document.querySelector('textarea[name="rejection_reason"]').value = reason;
        } else {
            document.getElementById('rejectReasonDiv').style.display = 'none';
        }
        
        document.getElementById('bulkApproveForm').submit();
    }
</script>
@endpush
@endsection
