<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::query();
        
        if ($request->filled('search')) {
            $query->where('project_name', 'like', '%' . $request->search . '%')
                ->orWhere('project_code', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $projects = $query->orderBy('start_date', 'desc')->paginate(20);
        
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        // Only Logistic Manager can create projects
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can create projects.');
        }

        return view('projects.create');
    }

    public function store(Request $request)
    {
        // Only Logistic Manager can store projects
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can create projects.');
        }

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'project_code' => 'required|string|unique:projects,project_code|max:50',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date',
            'status' => 'required|in:planning,active,on_hold,completed',
            'project_manager' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        Project::create($validated);
        Cache::forget('projects_active');
        
        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['projectVehicles.vehicle.supplier', 'timesheets.vehicle', 'timesheets.creator']);
        
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        // Only Logistic Manager can edit projects
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can edit projects.');
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        // Only Logistic Manager can update projects
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can update projects.');
        }

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'project_code' => 'required|string|unique:projects,project_code,' . $project->id . '|max:50',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date',
            'actual_end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:planning,active,on_hold,completed',
            'project_manager' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        $project->update($validated);
        Cache::forget('projects_active');
        
        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        // Only Logistic Manager can delete projects
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can delete projects.');
        }

        $project->delete();
        Cache::forget('projects_active');
        
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}

