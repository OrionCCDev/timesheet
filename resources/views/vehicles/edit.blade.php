@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-pencil"></i> Edit Vehicle</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                <option value="">Select Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ (old('supplier_id', $vehicle->supplier_id) == $supplier->id) ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="vehicle_number" class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_number" id="vehicle_number" 
                                   class="form-control @error('vehicle_number') is-invalid @enderror" 
                                   value="{{ old('vehicle_number', $vehicle->vehicle_number) }}" required>
                            @error('vehicle_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="vehicle_type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                            <select name="vehicle_type" id="vehicle_type" class="form-select @error('vehicle_type') is-invalid @enderror" required>
                                <option value="truck" {{ old('vehicle_type', $vehicle->vehicle_type) == 'truck' ? 'selected' : '' }}>Truck</option>
                                <option value="car" {{ old('vehicle_type', $vehicle->vehicle_type) == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="excavator" {{ old('vehicle_type', $vehicle->vehicle_type) == 'excavator' ? 'selected' : '' }}>Excavator</option>
                                <option value="crane" {{ old('vehicle_type', $vehicle->vehicle_type) == 'crane' ? 'selected' : '' }}>Crane</option>
                                <option value="loader" {{ old('vehicle_type', $vehicle->vehicle_type) == 'loader' ? 'selected' : '' }}>Loader</option>
                                <option value="other" {{ old('vehicle_type', $vehicle->vehicle_type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('vehicle_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="make" class="form-label">Make</label>
                            <input type="text" name="make" id="make" class="form-control" value="{{ old('make', $vehicle->make) }}">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="model" class="form-label">Model</label>
                            <input type="text" name="model" id="model" class="form-control" value="{{ old('model', $vehicle->model) }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" name="year" id="year" class="form-control" 
                                   value="{{ old('year', $vehicle->year) }}" min="1900" max="{{ date('Y') + 1 }}">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="license_plate" class="form-label">License Plate <span class="text-danger">*</span></label>
                            <input type="text" name="license_plate" id="license_plate" 
                                   class="form-control @error('license_plate') is-invalid @enderror" 
                                   value="{{ old('license_plate', $vehicle->license_plate) }}" required>
                            @error('license_plate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="capacity" class="form-label">Capacity</label>
                            <input type="number" name="capacity" id="capacity" class="form-control" 
                                   value="{{ old('capacity', $vehicle->capacity) }}" step="0.01" min="0">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="last_maintenance_date" class="form-label">Last Maintenance Date</label>
                            <input type="date" name="last_maintenance_date" id="last_maintenance_date" 
                                   class="form-control" 
                                   value="{{ old('last_maintenance_date', $vehicle->last_maintenance_date?->format('Y-m-d')) }}">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="next_maintenance_date" class="form-label">Next Maintenance Date</label>
                            <input type="date" name="next_maintenance_date" id="next_maintenance_date" 
                                   class="form-control" 
                                   value="{{ old('next_maintenance_date', $vehicle->next_maintenance_date?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_available" id="is_available" 
                                   class="form-check-input" value="1" 
                                   {{ old('is_available', $vehicle->is_available) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">Available</label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
