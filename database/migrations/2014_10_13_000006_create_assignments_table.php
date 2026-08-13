<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('project_id', 36);
            $table->char('branch_id', 36);
            $table->char('shopper_id', 36);
            $table->char('assigned_by', 36);
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->decimal('base_payment', 10, 2)->nullable();
            $table->decimal('travel_allowance', 10, 2)->nullable();
            $table->decimal('food_allowance', 10, 2)->nullable();
            $table->decimal('advance_paid', 10, 2)->nullable();
            $table->enum('status', ['ASSIGNED', 'IN_PROGRESS', 'SUBMITTED', 'APPROVED', 'REJECTED'])->default('ASSIGNED');
            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('projects');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('shopper_id')->references('id')->on('shoppers');
            $table->foreign('assigned_by')->references('id')->on('users');
            $table->index(['shopper_id', 'status'], 'idx_shopper_status');
            $table->index('project_id', 'idx_project_id');
            $table->index('branch_id', 'idx_branch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
