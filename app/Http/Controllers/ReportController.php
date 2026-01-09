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
}

