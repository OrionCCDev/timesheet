<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function index()
    {
        return view('reports.index');
    }

    public function vehicleUtilization(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'vehicle_id']);
        $data = $this->reportService->getVehicleUtilizationReport($filters);
        
        if ($request->has('export')) {
            return $this->exportPdf('vehicle-utilization', $request);
        }
        
        return view('reports.vehicle-utilization', compact('data', 'filters'));
    }

    public function projectSummary(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'project_id']);
        $data = $this->reportService->getProjectSummaryReport($filters);
        
        if ($request->has('export')) {
            return $this->exportPdf('project-summary', $request);
        }
        
        return view('reports.project-summary', compact('data', 'filters'));
    }

    public function exportPdf(string $type, Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'vehicle_id', 'project_id']);
        
        switch ($type) {
            case 'vehicle-utilization':
                $data = $this->reportService->getVehicleUtilizationReport($filters);
                $view = 'reports.pdf.vehicle-utilization';
                $filename = 'vehicle-utilization-' . date('Y-m-d') . '.pdf';
                break;
            case 'project-summary':
                $data = $this->reportService->getProjectSummaryReport($filters);
                $view = 'reports.pdf.project-summary';
                $filename = 'project-summary-' . date('Y-m-d') . '.pdf';
                break;
            default:
                abort(404);
        }
        
        $pdf = DomPDF::loadView($view, compact('data', 'filters'));
        return $pdf->download($filename);
    }

    public function exportExcel(string $type, Request $request)
    {
        // Will implement with Laravel Excel package
        return redirect()->back()->with('info', 'Excel export coming soon');
    }

    public function dcReports(Request $request)
    {
        // Document Controller can only view their own timesheet reports
        if (!auth()->user()->isDocumentController()) {
            abort(403, 'Only Document Controllers can access this report.');
        }

        $filters = $request->only(['date_from', 'date_to', 'project_id', 'vehicle_id', 'status']);

        $query = \App\Models\Timesheet::with(['project', 'vehicle', 'approver'])
            ->where('created_by', auth()->id());

        // Apply filters
        if ($request->filled('date_from')) {
            $query->where('timesheet_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('timesheet_date', '<=', $request->date_to);
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        $timesheets = $query->orderBy('timesheet_date', 'desc')->paginate(20);

        // Calculate statistics
        $stats = [
            'total_hours' => \App\Models\Timesheet::where('created_by', auth()->id())
                ->sum('total_hours'),
            'pending_count' => \App\Models\Timesheet::where('created_by', auth()->id())
                ->where('approval_status', 'pending')
                ->count(),
            'approved_count' => \App\Models\Timesheet::where('created_by', auth()->id())
                ->where('approval_status', 'approved')
                ->count(),
            'rejected_count' => \App\Models\Timesheet::where('created_by', auth()->id())
                ->where('approval_status', 'rejected')
                ->count(),
        ];

        // Get projects and vehicles for filter dropdowns
        $projects = \App\Models\Project::where('status', 'active')->get();
        $vehicles = \App\Models\Vehicle::with('supplier')->get();

        return view('reports.dc-reports', compact('timesheets', 'stats', 'filters', 'projects', 'vehicles'));
    }
}

