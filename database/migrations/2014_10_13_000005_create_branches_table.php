<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('project_id', 36);
            $table->string('name', 150);
            $table->string('address', 255)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->string('qr_code', 100)->nullable();
            $table->string('task_code', 100)->nullable();

            $table->timestamps();

            $table->foreign('project_id')->references('id')->on('projects');
            $table->index('project_id', 'idx_project_id');
            $table->index('region', 'idx_region');
            $table->index('city', 'idx_city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
