<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\Project;
use App\Models\Vehicle;
use App\Services\TimesheetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        private TimesheetService $timesheetService
    ) {}

    public function index()
    {
        $user = auth()->user();
        
        if ($user->isManagerChecker()) {
            return $this->managerCheckerDashboard();
        } elseif ($user->isLogisticManager()) {
            return $this->logisticManagerDashboard();
        } else {
            return $this->documentControllerDashboard();
        }
    }

    private function managerCheckerDashboard()
    {
        $stats = Cache::remember('dashboard_mc_stats', 60, function () {
            return [
                'total_projects' => Project::where('status', 'active')->count(),
                'active_vehicles' => Vehicle::where('is_available', false)->count(),
                'pending_approvals' => Timesheet::where('approval_status', 'pending')->count(),
                'total_timesheets' => Timesheet::count(),
            ];
        });
        
        $recentApprovals = Timesheet::with(['project', 'vehicle', 'creator'])
            ->where('approval_status', '!=', 'pending')
            ->orderBy('approval_date', 'desc')
            ->limit(10)
            ->get();
        
        $pendingTimesheets = Timesheet::with(['project', 'vehicle', 'creator'])
            ->where('approval_status', 'pending')
            ->orderBy('timesheet_date', 'desc')
            ->limit(20)
            ->get();
        
        return view('dashboard.mc', compact('stats', 'recentApprovals', 'pendingTimesheets'));
    }

    private function logisticManagerDashboard()
    {
        $stats = Cache::remember('dashboard_lm_stats', 60, function () {
            return [
                'available_vehicles' => Vehicle::where('is_available', true)->count(),
                'assigned_vehicles' => Vehicle::where('is_available', false)->count(),
                'active_projects' => Project::where('status', 'active')->count(),
            ];
        });
        
        $vehicleAvailability = Vehicle::with('supplier')
            ->select('is_available', DB::raw('count(*) as count'))
            ->groupBy('is_available')
            ->get();
        
        $projectVehicles = DB::table('project_vehicles')
            ->join('projects', 'project_vehicles.project_id', '=', 'projects.id')
            ->join('vehicles', 'project_vehicles.vehicle_id', '=', 'vehicles.id')
            ->where('project_vehicles.is_active', true)
            ->select('projects.project_name', 'vehicles.vehicle_number', 'project_vehicles.assigned_date')
            ->get();
        
        return view('dashboard.lm', compact('stats', 'vehicleAvailability', 'projectVehicles'));
    }

    private function documentControllerDashboard()
    {
        $userId = auth()->id();
        
        $stats = Cache::remember('dashboard_dc_stats_' . $userId, 60, function () use ($userId) {
            return [
                'today_timesheets' => Timesheet::where('created_by', $userId)
                    ->whereDate('timesheet_date', today())
                    ->count(),
                'week_timesheets' => Timesheet::where('created_by', $userId)
                    ->whereBetween('timesheet_date', [now()->startOfWeek(), now()->endOfWeek()])
                    ->count(),
                'month_timesheets' => Timesheet::where('created_by', $userId)
                    ->whereMonth('timesheet_date', now()->month)
                    ->count(),
                'pending_submissions' => Timesheet::where('created_by', $userId)
                    ->where('approval_status', 'pending')
                    ->count(),
            ];
        });
        
        $myTimesheets = Timesheet::with(['project', 'vehicle'])
            ->where('created_by', $userId)
            ->orderBy('timesheet_date', 'desc')
            ->limit(10)
            ->get();
        
        return view('dashboard.dc', compact('stats', 'myTimesheets'));
    }
}

