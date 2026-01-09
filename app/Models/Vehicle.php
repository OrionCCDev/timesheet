<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'vehicle_number',
        'vehicle_type',
        'make',
        'model',
        'year',
        'license_plate',
        'capacity',
        'is_available',
        'last_maintenance_date',
        'next_maintenance_date',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'capacity' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function projectVehicles()
    {
        return $this->hasMany(ProjectVehicle::class);
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class);
    }

    public function activeProjects()
    {
        return $this->hasMany(ProjectVehicle::class)->where('is_active', true);
    }
}

