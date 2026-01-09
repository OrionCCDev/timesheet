<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\ProjectVehicle;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VehicleService
{
    public function assignToProject(int $vehicleId, int $projectId, array $data): ProjectVehicle
    {
        return DB::transaction(function () use ($vehicleId, $projectId, $data) {
            // Release vehicle from other active projects if needed
            ProjectVehicle::where('vehicle_id', $vehicleId)
                ->where('is_active', true)
                ->update(['is_active' => false, 'release_date' => now()]);
            
            $projectVehicle = ProjectVehicle::create([
                'project_id' => $projectId,
                'vehicle_id' => $vehicleId,
                'assigned_date' => $data['assigned_date'] ?? now(),
                'is_active' => true,
                'notes' => $data['notes'] ?? null,
            ]);
            
            // Update vehicle availability
            Vehicle::where('id', $vehicleId)->update(['is_available' => false]);
            
            Cache::forget('vehicles_available');
            Cache::forget('project_vehicles_' . $projectId);
            
            return $projectVehicle->load(['project', 'vehicle']);
        });
    }

    public function releaseFromProject(int $projectVehicleId): void
    {
        DB::transaction(function () use ($projectVehicleId) {
            $projectVehicle = ProjectVehicle::findOrFail($projectVehicleId);
            $projectVehicle->update([
                'is_active' => false,
                'release_date' => now(),
            ]);
            
            // Check if vehicle is still assigned to other active projects
            $activeAssignments = ProjectVehicle::where('vehicle_id', $projectVehicle->vehicle_id)
                ->where('is_active', true)
                ->count();
            
            if ($activeAssignments === 0) {
                Vehicle::where('id', $projectVehicle->vehicle_id)
                    ->update(['is_available' => true]);
            }
            
            Cache::forget('vehicles_available');
            Cache::forget('project_vehicles_' . $projectVehicle->project_id);
        });
    }

    public function getAvailableVehicles()
    {
        return Cache::remember('vehicles_available', 300, function () {
            return Vehicle::with('supplier')
                ->where('is_available', true)
                ->where('is_active', true)
                ->get();
        });
    }
}

