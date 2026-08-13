<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('assignment_id', 36);
            $table->char('given_by', 36);
            $table->enum('role', ['ADMIN', 'SHOPPER']);
            $table->text('text')->nullable();
            $table->timestamps();

            $table->foreign('assignment_id')->references('id')->on('assignments');
            $table->foreign('given_by')->references('id')->on('users');
            $table->index('assignment_id', 'idx_assignment_id');
            $table->index('given_by', 'idx_given_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
