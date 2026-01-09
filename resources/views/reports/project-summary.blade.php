@extends('layouts.app')

@section('title', 'Project Summary Report')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-folder"></i> Project Summary Report</h4>
                <div>
                    <a href="{{ route('reports.export.pdf', 'project-summary') }}?{{ http_build_query($filters) }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.project-summary') }}" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Status</th>
                                <th>Total Entries</th>
                                <th>Total Hours</th>
                                <th>Vehicles Used</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $item['project']->project_code }}</td>
                                <td>{{ $item['project']->project_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $item['project']->status === 'active' ? 'success' : ($item['project']->status === 'completed' ? 'primary' : ($item['project']->status === 'on_hold' ? 'warning' : 'secondary')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $item['project']->status)) }}
                                    </span>
                                </td>
                                <td>{{ $item['total_entries'] }}</td>
                                <td>{{ number_format($item['total_hours'], 2) }}</td>
                                <td>{{ $item['vehicles_used'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No data found</td>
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
