@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2><i class="bi bi-graph-up"></i> Reports</h2>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-truck"></i> Vehicle Utilization Report</h5>
                        <p class="card-text">View detailed vehicle usage statistics, total hours, and utilization metrics.</p>
                        <a href="{{ route('reports.vehicle-utilization') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-folder"></i> Project Summary Report</h5>
                        <p class="card-text">View project summaries with total hours, vehicle usage, and timesheet statistics.</p>
                        <a href="{{ route('reports.project-summary') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
