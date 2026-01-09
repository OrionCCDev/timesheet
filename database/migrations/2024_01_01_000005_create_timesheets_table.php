<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();
            // Explicit FK names to avoid duplicate-name errors in MySQL
            $table->foreignId('project_id')
                ->constrained(table: 'projects', indexName: 'ts_project_id_foreign')
                ->restrictOnDelete();
            $table->foreignId('vehicle_id')
                ->constrained(table: 'vehicles', indexName: 'ts_vehicle_id_foreign')
                ->restrictOnDelete();
            $table->date('timesheet_date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('total_hours', 5, 2);
            $table->text('work_description')->nullable();
            $table->foreignId('created_by')
                ->constrained(table: 'users', indexName: 'ts_created_by_foreign')
                ->restrictOnDelete();
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained(table: 'users', indexName: 'ts_approved_by_foreign')
                ->nullOnDelete();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approval_date')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['project_id', 'vehicle_id', 'timesheet_date'], 'timesheet_composite_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheets');
    }
};

