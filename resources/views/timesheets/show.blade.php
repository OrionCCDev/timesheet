@extends('layouts.app')

@section('title', 'View Timesheet')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-eye"></i> Timesheet Details</h4>
                <div>
                    @if($timesheet->approval_status === 'pending' && ($timesheet->created_by === auth()->id() || auth()->user()->isManagerChecker()))
                    <a href="{{ route('timesheets.edit', $timesheet) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    @endif
                    @if(auth()->user()->isManagerChecker() && $timesheet->approval_status === 'pending')
                    <form action="{{ route('timesheets.approve', $timesheet) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this timesheet?')">
                            <i class="bi bi-check-circle"></i> Approve
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle"></i> Reject
                    </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Date:</strong> {{ $timesheet->timesheet_date->format('Y-m-d') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $timesheet->approval_status === 'approved' ? 'success' : ($timesheet->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($timesheet->approval_status) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Project:</strong> {{ $timesheet->project->project_name }} ({{ $timesheet->project->project_code }})
                    </div>
                    <div class="col-md-6">
                        <strong>Vehicle:</strong> {{ $timesheet->vehicle->vehicle_number }} ({{ $timesheet->vehicle->vehicle_type }})
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Start Time:</strong> {{ \Carbon\Carbon::parse($timesheet->start_time)->format('H:i') }}
                    </div>
                    <div class="col-md-4">
                        <strong>End Time:</strong> {{ \Carbon\Carbon::parse($timesheet->end_time)->format('H:i') }}
                    </div>
                    <div class="col-md-4">
                        <strong>Total Hours:</strong> {{ $timesheet->total_hours }}
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>Work Description:</strong>
                    <p class="mt-2">{{ $timesheet->work_description ?: 'N/A' }}</p>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Created By:</strong> {{ $timesheet->creator->name }}
                        <br><small class="text-muted">{{ $timesheet->created_at->format('Y-m-d H:i') }}</small>
                    </div>
                    @if($timesheet->approver)
                    <div class="col-md-6">
                        <strong>Approved By:</strong> {{ $timesheet->approver->name }}
                        <br><small class="text-muted">{{ $timesheet->approval_date->format('Y-m-d H:i') }}</small>
                    </div>
                    @endif
                </div>
                
                @if($timesheet->rejection_reason)
                <div class="alert alert-danger">
                    <strong>Rejection Reason:</strong> {{ $timesheet->rejection_reason }}
                </div>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('timesheets.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if(auth()->user()->isManagerChecker() && $timesheet->approval_status === 'pending')
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('timesheets.approve', $timesheet) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="reject">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Timesheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Timesheet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
