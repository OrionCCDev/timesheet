@extends('layouts.app')

@section('title', 'Vehicle Utilization Report')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-truck"></i> Vehicle Utilization Report</h4>
                <div>
                    <a href="{{ route('reports.export.pdf', 'vehicle-utilization') }}?{{ http_build_query($filters) }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.vehicle-utilization') }}" class="row g-3 mb-4">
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
                                <th>Vehicle Number</th>
                                <th>Type</th>
                                <th>Supplier</th>
                                <th>Total Entries</th>
                                <th>Total Hours</th>
                                <th>First Usage</th>
                                <th>Last Usage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $item['vehicle']->vehicle_number }}</td>
                                <td>{{ ucfirst($item['vehicle']->vehicle_type) }}</td>
                                <td>{{ $item['vehicle']->supplier->name }}</td>
                                <td>{{ $item['total_entries'] }}</td>
                                <td>{{ number_format($item['total_hours'], 2) }}</td>
                                <td>{{ $item['first_usage'] ? \Carbon\Carbon::parse($item['first_usage'])->format('Y-m-d') : 'N/A' }}</td>
                                <td>{{ $item['last_usage'] ? \Carbon\Carbon::parse($item['last_usage'])->format('Y-m-d') : 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No data found</td>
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
