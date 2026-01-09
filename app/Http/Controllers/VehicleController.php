<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Supplier;
use App\Services\VehicleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VehicleController extends Controller
{
    public function __construct(
        private VehicleService $vehicleService
    ) {}

    public function index(Request $request)
    {
        $query = Vehicle::with('supplier');
        
        if ($request->filled('search')) {
            $query->where('vehicle_number', 'like', '%' . $request->search . '%')
                ->orWhere('license_plate', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('is_available')) {
            $query->where('is_available', $request->is_available);
        }
        
        $vehicles = $query->orderBy('vehicle_number')->paginate(20);
        
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        // Logistic Manager and Document Controller can create vehicles
        if (!auth()->user()->isLogisticManager() && !auth()->user()->isDocumentController()) {
            abort(403, 'Only Logistic Manager and Document Controller can create vehicles.');
        }

        $suppliers = Cache::remember('suppliers_active', 300, function () {
            return Supplier::where('is_active', true)->get();
        });

        return view('vehicles.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        // Logistic Manager and Document Controller can store vehicles
        if (!auth()->user()->isLogisticManager() && !auth()->user()->isDocumentController()) {
            abort(403, 'Only Logistic Manager and Document Controller can create vehicles.');
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'vehicle_number' => 'required|string|unique:vehicles,vehicle_number|max:50',
            'vehicle_type' => 'required|in:truck,car,excavator,crane,loader,other',
            'make' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|unique:vehicles,license_plate|max:20',
            'capacity' => 'nullable|numeric|min:0',
            'last_maintenance_date' => 'nullable|date',
            'next_maintenance_date' => 'nullable|date|after:last_maintenance_date',
        ]);

        Vehicle::create($validated);
        Cache::forget('vehicles_list');
        Cache::forget('vehicles_available');

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['supplier', 'projectVehicles.project', 'timesheets.project']);
        
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        // Only Logistic Manager can edit vehicles
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can edit vehicles.');
        }

        $suppliers = Cache::remember('suppliers_active', 300, function () {
            return Supplier::where('is_active', true)->get();
        });
        
        return view('vehicles.edit', compact('vehicle', 'suppliers'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        // Only Logistic Manager can update vehicles
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can update vehicles.');
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'vehicle_number' => 'required|string|unique:vehicles,vehicle_number,' . $vehicle->id . '|max:50',
            'vehicle_type' => 'required|in:truck,car,excavator,crane,loader,other',
            'make' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|unique:vehicles,license_plate,' . $vehicle->id . '|max:20',
            'capacity' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
            'last_maintenance_date' => 'nullable|date',
            'next_maintenance_date' => 'nullable|date|after:last_maintenance_date',
        ]);
        
        $vehicle->update($validated);
        Cache::forget('vehicles_list');
        Cache::forget('vehicles_available');
        
        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        // Only Logistic Manager can delete vehicles
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can delete vehicles.');
        }

        $vehicle->delete();
        Cache::forget('vehicles_list');
        Cache::forget('vehicles_available');
        
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }
}

