<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('vehicles')
            ->orderBy('name')
            ->paginate(15);

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        // LM can create, DC can create
        if (!auth()->user()->isLogisticManager() && !auth()->user()->isDocumentController()) {
            abort(403, 'Only Logistic Manager and Document Controller can create suppliers.');
        }

        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        // LM can create, DC can create
        if (!auth()->user()->isLogisticManager() && !auth()->user()->isDocumentController()) {
            abort(403, 'Only Logistic Manager and Document Controller can create suppliers.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:suppliers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['vehicles' => function ($query) {
            $query->withCount('timesheets');
        }]);

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        // Only LM can edit, DC cannot
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can edit suppliers.');
        }

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        // Only LM can update, DC cannot
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can update suppliers.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:suppliers,email,' . $supplier->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        // Only LM can delete, DC cannot
        if (!auth()->user()->isLogisticManager()) {
            abort(403, 'Only Logistic Manager can delete suppliers.');
        }

        // Check if supplier has vehicles
        if ($supplier->vehicles()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Cannot delete supplier with associated vehicles.');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
