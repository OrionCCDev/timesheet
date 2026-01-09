<?php

namespace App\Services;

use App\Models\Timesheet;
use App\Models\Vehicle;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getVehicleUtilizationReport(array $filters = []): array
    {
        $query = Timesheet::with(['project', 'vehicle'])
            ->select(
                'vehicle_id',
                DB::raw('COUNT(*) as total_entries'),
                DB::raw('SUM(total_hours) as total_hours'),
                DB::raw('MIN(timesheet_date) as first_usage'),
                DB::raw('MAX(timesheet_date) as last_usage')
            )
            ->groupBy('vehicle_id');
        
        if (isset($filters['date_from'])) {
            $query->where('timesheet_date', '>=', $filters['date_from']);
        }
        
        if (isset($filters['date_to'])) {
            $query->where('timesheet_date', '<=', $filters['date_to']);
        }
        
        if (isset($filters['vehicle_id'])) {
            $query->where('vehicle_id', $filters['vehicle_id']);
        }
        
        return $query->get()->map(function ($item) {
            $vehicle = Vehicle::with('supplier')->find($item->vehicle_id);
            return [
                'vehicle' => $vehicle,
                'total_entries' => $item->total_entries,
                'total_hours' => $item->total_hours,
                'first_usage' => $item->first_usage,
                'last_usage' => $item->last_usage,
            ];
        })->toArray();
    }

    public function getProjectSummaryReport(array $filters = []): array
    {
        $query = Timesheet::with(['project', 'vehicle'])
            ->select(
                'project_id',
                DB::raw('COUNT(*) as total_entries'),
                DB::raw('SUM(total_hours) as total_hours'),
                DB::raw('COUNT(DISTINCT vehicle_id) as vehicles_used')
            )
            ->groupBy('project_id');
        
        if (isset($filters['date_from'])) {
            $query->where('timesheet_date', '>=', $filters['date_from']);
        }
        
        if (isset($filters['date_to'])) {
            $query->where('timesheet_date', '<=', $filters['date_to']);
        }
        
        if (isset($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }
        
        return $query->get()->map(function ($item) {
            $project = Project::find($item->project_id);
            return [
                'project' => $project,
                'total_entries' => $item->total_entries,
                'total_hours' => $item->total_hours,
                'vehicles_used' => $item->vehicles_used,
            ];
        })->toArray();
    }
}

