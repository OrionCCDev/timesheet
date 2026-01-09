<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_name',
        'project_code',
        'location',
        'start_date',
        'expected_end_date',
        'actual_end_date',
        'status',
        'project_manager',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_end_date' => 'date',
        'actual_end_date' => 'date',
    ];

    public function projectVehicles()
    {
        return $this->hasMany(ProjectVehicle::class);
    }

    public function vehicles()
    {
        return $this->belongsToMany(Vehicle::class, 'project_vehicles')
            ->withPivot('assigned_date', 'release_date', 'is_active', 'notes')
            ->withTimestamps();
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class);
    }

    public function activeVehicles()
    {
        return $this->hasMany(ProjectVehicle::class)->where('is_active', true);
    }
}

