<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_vehicles', function (Blueprint $table) {
            $table->id();
            // Explicit FK names to avoid duplicate-name errors in MySQL
            $table->foreignId('project_id')
                ->constrained(table: 'projects', indexName: 'pv_project_id_foreign')
                ->cascadeOnDelete();
            $table->foreignId('vehicle_id')
                ->constrained(table: 'vehicles', indexName: 'pv_vehicle_id_foreign')
                ->cascadeOnDelete();
            $table->date('assigned_date');
            $table->date('release_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'vehicle_id', 'assigned_date'], 'project_vehicle_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_vehicles');
    }
};

