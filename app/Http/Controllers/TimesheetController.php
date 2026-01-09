<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimesheetRequest;
use App\Http\Requests\UpdateTimesheetRequest;
use App\Http\Requests\ApproveTimesheetRequest;
use App\Models\Timesheet;
use App\Services\TimesheetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TimesheetController extends Controller
{
    public function __construct(
        private TimesheetService $timesheetService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'project_id', 'vehicle_id', 'status']);
        
        $query = Timesheet::with(['project', 'vehicle', 'creator', 'approver']);
        
        // Role-based filtering
        if (auth()->user()->isDocumentController()) {
            $query->where('created_by', auth()->id());
        }
        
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
        
        $timesheets = $query->orderBy('timesheet_date', 'desc')
            ->paginate(20);
        
        return view('timesheets.index', compact('timesheets', 'filters'));
    }

    public function create()
    {
        // Only Document Controllers and Logistic Managers can create timesheets
        $user = auth()->user();
        if ($user->isManagerChecker()) {
            abort(403, 'Manager Checker cannot create timesheets.');
        }

        $projects = Cache::remember('projects_active', 300, function () {
            return \App\Models\Project::where('status', 'active')->get();
        });
        
        $vehicles = Cache::remember('vehicles_list', 300, function () {
            return \App\Models\Vehicle::with('supplier')->get();
        });
        
        return view('timesheets.create', compact('projects', 'vehicles'));
    }

    public function store(StoreTimesheetRequest $request)
    {
        // Only Document Controllers and Logistic Managers can create timesheets
        $user = auth()->user();
        if ($user->isManagerChecker()) {
            abort(403, 'Manager Checker cannot create timesheets.');
        }

        $timesheet = $this->timesheetService->create($request->validated());
        
        return redirect()->route('timesheets.index')
            ->with('success', 'Timesheet created successfully.');
    }

    public function show(Timesheet $timesheet)
    {
        $timesheet->load(['project', 'vehicle', 'creator', 'approver']);
        
        return view('timesheets.show', compact('timesheet'));
    }

    public function edit(Timesheet $timesheet)
    {
        $user = auth()->user();

        // Manager Checker is read-only for timesheet content (can only approve/reject)
        if ($user->isManagerChecker()) {
            abort(403, 'Manager Checker cannot edit timesheets.');
        }

        // Cannot edit approved/rejected timesheets
        if ($timesheet->approval_status !== 'pending') {
            abort(403, 'Cannot edit approved/rejected timesheet');
        }

        // Document Controller can only edit own timesheets
        if ($user->isDocumentController() && $timesheet->created_by !== $user->id) {
            abort(403, 'You can only edit your own timesheets');
        }
        // Logistic Manager can edit any pending timesheet
        
        $projects = Cache::remember('projects_active', 300, function () {
            return \App\Models\Project::where('status', 'active')->get();
        });
        
        $vehicles = Cache::remember('vehicles_list', 300, function () {
            return \App\Models\Vehicle::with('supplier')->get();
        });
        
        return view('timesheets.edit', compact('timesheet', 'projects', 'vehicles'));
    }

    public function update(UpdateTimesheetRequest $request, Timesheet $timesheet)
    {
        $user = auth()->user();

        // Manager Checker is read-only for timesheet content (can only approve/reject)
        if ($user->isManagerChecker()) {
            abort(403, 'Manager Checker cannot edit timesheets.');
        }

        // Cannot edit approved/rejected timesheets
        if ($timesheet->approval_status !== 'pending') {
            abort(403, 'Cannot edit approved/rejected timesheet');
        }

        // Document Controller can only edit own timesheets
        if ($user->isDocumentController() && $timesheet->created_by !== $user->id) {
            abort(403, 'You can only edit your own timesheets');
        }
        // Logistic Manager can edit any pending timesheet
        
        $this->timesheetService->update($timesheet, $request->validated());
        
        return redirect()->route('timesheets.index')
            ->with('success', 'Timesheet updated successfully.');
    }

    public function destroy(Timesheet $timesheet)
    {
        $user = auth()->user();

        // Manager Checker is read-only for timesheet content
        if ($user->isManagerChecker()) {
            abort(403, 'Manager Checker cannot delete timesheets.');
        }

        // Do not allow deleting approved/rejected timesheets
        if ($timesheet->approval_status !== 'pending') {
            abort(403, 'Cannot delete approved/rejected timesheet');
        }

        // Document Controller can only delete own pending timesheets
        if ($user->isDocumentController() && $timesheet->created_by !== $user->id) {
            abort(403, 'You can only delete your own timesheets');
        }
        // Logistic Manager can delete any pending timesheet

        $timesheet->delete();
        
        return redirect()->route('timesheets.index')
            ->with('success', 'Timesheet deleted successfully.');
    }

    public function approve(ApproveTimesheetRequest $request, Timesheet $timesheet)
    {
        if ($request->action === 'approve') {
            $this->timesheetService->approve($timesheet, auth()->id());
            $message = 'Timesheet approved successfully.';
        } else {
            $this->timesheetService->reject($timesheet, auth()->id(), $request->rejection_reason);
            $message = 'Timesheet rejected.';
        }
        
        return redirect()->back()->with('success', $message);
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'timesheet_ids' => 'required|array',
            'timesheet_ids.*' => 'exists:timesheets,id',
            'action' => 'required|in:approve,reject',
            'rejection_reason' => 'required_if:action,reject|string|max:500',
        ]);
        
        $timesheets = Timesheet::whereIn('id', $request->timesheet_ids)
            ->where('approval_status', 'pending')
            ->get();
        
        foreach ($timesheets as $timesheet) {
            if ($request->action === 'approve') {
                $this->timesheetService->approve($timesheet, auth()->id());
            } else {
                $this->timesheetService->reject($timesheet, auth()->id(), $request->rejection_reason);
            }
        }
        
        return redirect()->back()->with('success', count($timesheets) . ' timesheets processed.');
    }
}

