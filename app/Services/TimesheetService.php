<?php

namespace App\Services;

use App\Models\Timesheet;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TimesheetService
{
    public function create(array $data): Timesheet
    {
        return DB::transaction(function () use ($data) {
            $timesheet = Timesheet::create($data);
            
            // Clear cache
            Cache::forget('timesheets_pending_count');
            Cache::forget('timesheets_user_' . $data['created_by']);
            
            return $timesheet->load(['project', 'vehicle', 'creator']);
        });
    }

    public function update(Timesheet $timesheet, array $data): Timesheet
    {
        return DB::transaction(function () use ($timesheet, $data) {
            $timesheet->update($data);
            
            // Clear cache
            Cache::forget('timesheets_pending_count');
            Cache::forget('timesheets_user_' . $timesheet->created_by);
            
            return $timesheet->load(['project', 'vehicle', 'creator']);
        });
    }

    public function approve(Timesheet $timesheet, int $approverId, ?string $reason = null): Timesheet
    {
        return DB::transaction(function () use ($timesheet, $approverId, $reason) {
            $timesheet->update([
                'approval_status' => 'approved',
                'approved_by' => $approverId,
                'approval_date' => now(),
                'rejection_reason' => null,
            ]);
            
            Cache::forget('timesheets_pending_count');
            
            return $timesheet->load(['project', 'vehicle', 'creator', 'approver']);
        });
    }

    public function reject(Timesheet $timesheet, int $approverId, string $reason): Timesheet
    {
        return DB::transaction(function () use ($timesheet, $approverId, $reason) {
            $timesheet->update([
                'approval_status' => 'rejected',
                'approved_by' => $approverId,
                'approval_date' => now(),
                'rejection_reason' => $reason,
            ]);
            
            Cache::forget('timesheets_pending_count');
            
            return $timesheet->load(['project', 'vehicle', 'creator', 'approver']);
        });
    }

    public function getPendingCount(): int
    {
        return Cache::remember('timesheets_pending_count', 300, function () {
            return Timesheet::where('approval_status', 'pending')->count();
        });
    }

    public function getUserTimesheets(int $userId, array $filters = [])
    {
        $cacheKey = 'timesheets_user_' . $userId . '_' . md5(serialize($filters));
        
        return Cache::remember($cacheKey, 60, function () use ($userId, $filters) {
            $query = Timesheet::with(['project', 'vehicle', 'creator', 'approver'])
                ->where('created_by', $userId);
            
            if (isset($filters['date_from'])) {
                $query->where('timesheet_date', '>=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $query->where('timesheet_date', '<=', $filters['date_to']);
            }
            
            if (isset($filters['project_id'])) {
                $query->where('project_id', $filters['project_id']);
            }
            
            if (isset($filters['status'])) {
                $query->where('approval_status', $filters['status']);
            }
            
            return $query->orderBy('timesheet_date', 'desc')->get();
        });
    }
}

