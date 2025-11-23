<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('project_number')->unique();
            $table->enum('type', ['pac', 'ite', 'combles']);
            $table->enum('status', ['planning', 'technical_visit', 'quote_sent', 'signed', 'in_progress', 'completed', 'cancelled'])->default('planning');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('address');
            $table->string('city');
            $table->string('postal_code', 10);
            $table->decimal('estimated_value', 10, 2)->nullable();
            $table->decimal('actual_value', 10, 2)->nullable();
            $table->json('technical_details')->nullable();
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->timestamp('installation_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'type']);
            $table->index('manager_id');
            $table->index('project_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
