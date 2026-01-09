<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Vehicle;
use App\Models\Project;
use App\Models\ProjectVehicle;
use App\Models\Timesheet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TimesheetSeeder extends Seeder
{
    public function run(): void
    {
        // Create Users
        $dc1 = User::create([
            'name' => 'Document Controller 1',
            'email' => 'dc@example.com',
            'password' => Hash::make('password'),
            'role' => 'document_controller',
            'phone' => '1234567890',
            'is_active' => true,
        ]);

        $dc2 = User::create([
            'name' => 'Document Controller 2',
            'email' => 'dc2@example.com',
            'password' => Hash::make('password'),
            'role' => 'document_controller',
            'phone' => '1234567893',
            'is_active' => true,
        ]);

        $documentControllers = [$dc1, $dc2];

        $lm = User::create([
            'name' => 'Logistic Manager',
            'email' => 'lm@example.com',
            'password' => Hash::make('password'),
            'role' => 'logistic_manager',
            'phone' => '1234567891',
            'is_active' => true,
        ]);

        $mc = User::create([
            'name' => 'Manager Checker',
            'email' => 'mc@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager_checker',
            'phone' => '1234567892',
            'is_active' => true,
        ]);

        // Create Suppliers
        $supplier1 = Supplier::create([
            'name' => 'ABC Transport Ltd',
            'contact_person' => 'John Doe',
            'email' => 'abc@transport.com',
            'phone' => '9876543210',
            'address' => '123 Main Street, City',
            'is_active' => true,
        ]);

        $supplier2 = Supplier::create([
            'name' => 'XYZ Heavy Equipment',
            'contact_person' => 'Jane Smith',
            'email' => 'xyz@equipment.com',
            'phone' => '9876543211',
            'address' => '456 Industrial Ave, City',
            'is_active' => true,
        ]);

        // Create Vehicles
        $vehicles = [];
        for ($i = 1; $i <= 10; $i++) {
            $vehicles[] = Vehicle::create([
                'supplier_id' => $i % 2 === 0 ? $supplier1->id : $supplier2->id,
                'vehicle_number' => 'VH-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'vehicle_type' => ['truck', 'car', 'excavator', 'crane', 'loader'][$i % 5],
                'make' => 'Brand ' . $i,
                'model' => 'Model ' . $i,
                'year' => 2020 + ($i % 4),
                'license_plate' => 'LP-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'capacity' => 10.5 + ($i * 2),
                'is_available' => $i % 3 !== 0,
                'last_maintenance_date' => now()->subDays(30 + $i),
                'next_maintenance_date' => now()->addDays(60 + $i),
            ]);
        }

        // Create Projects
        $projects = [];
        for ($i = 1; $i <= 5; $i++) {
            $projects[] = Project::create([
                'project_name' => 'Project ' . $i,
                'project_code' => 'PRJ-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'location' => 'Location ' . $i,
                'start_date' => now()->subMonths($i),
                'expected_end_date' => now()->addMonths(6 - $i),
                'status' => ['planning', 'active', 'active', 'on_hold', 'completed'][$i - 1],
                'project_manager' => 'Manager ' . $i,
                'description' => 'Description for project ' . $i,
            ]);
        }

        // Assign Vehicles to Projects
        foreach ($projects as $index => $project) {
            if ($project->status === 'active') {
                $vehicleCount = rand(2, 4);
                for ($j = 0; $j < $vehicleCount; $j++) {
                    $vehicle = $vehicles[($index * 2 + $j) % count($vehicles)];
                    ProjectVehicle::create([
                        'project_id' => $project->id,
                        'vehicle_id' => $vehicle->id,
                        'assigned_date' => $project->start_date,
                        'is_active' => true,
                        'notes' => 'Assigned for project work',
                    ]);
                }
            }
        }

        // Create Timesheets
        for ($i = 1; $i <= 50; $i++) {
            $project = $projects[array_rand($projects)];
            $projectVehicles = ProjectVehicle::where('project_id', $project->id)
                ->where('is_active', true)
                ->get();
            
            if ($projectVehicles->count() > 0) {
                $projectVehicle = $projectVehicles->random();
                $startTime = now()->subDays(rand(1, 30))->setTime(8, 0);
                $endTime = (clone $startTime)->addHours(rand(4, 10));
                
                $creator = $documentControllers[array_rand($documentControllers)];

                Timesheet::create([
                    'project_id' => $project->id,
                    'vehicle_id' => $projectVehicle->vehicle_id,
                    'timesheet_date' => $startTime->toDateString(),
                    'start_time' => $startTime->toTimeString(),
                    'end_time' => $endTime->toTimeString(),
                    'total_hours' => round($endTime->diffInMinutes($startTime) / 60, 2),
                    'work_description' => 'Work description for timesheet ' . $i,
                    'created_by' => $creator->id,
                    'approved_by' => $i % 3 === 0 ? $mc->id : null,
                    'approval_status' => ['pending', 'approved', 'rejected'][$i % 3],
                    'approval_date' => $i % 3 !== 0 ? now()->subDays(rand(1, 10)) : null,
                    'rejection_reason' => $i % 3 === 2 ? 'Sample rejection reason' : null,
                ]);
            }
        }
    }
}

