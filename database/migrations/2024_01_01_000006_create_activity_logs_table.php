<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Explicit FK name to avoid duplicate-name errors in MySQL
            $table->foreignId('user_id')
                ->nullable()
                ->constrained(table: 'users', indexName: 'activity_logs_user_id_foreign')
                ->nullOnDelete();
            $table->string('model_type')->index();
            $table->unsignedBigInteger('model_id')->index();
            $table->string('action'); // created, updated, deleted, approved, rejected
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

