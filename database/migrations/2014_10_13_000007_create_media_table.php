<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('assignment_id', 36);
            $table->enum('type', ['VIDEO', 'IMAGE', 'AUDIO']);
            $table->text('file_url');
            $table->string('device_id', 100)->nullable();
            $table->string('camera_type', 50)->nullable();
            $table->string('resolution', 50)->nullable();
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->boolean('watermark_verified')->default(false);
            $table->boolean('timestamp_verified')->default(false);
            $table->decimal('ai_score', 5, 2)->nullable();
            $table->string('ai_status', 50)->nullable();
            $table->timestamps();

            $table->foreign('assignment_id')->references('id')->on('assignments');
            $table->index('assignment_id', 'idx_assignment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
