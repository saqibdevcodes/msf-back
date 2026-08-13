<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('assignment_id', 36);
            $table->string('type', 50)->nullable();
            $table->decimal('amount', 10, 2);
            $table->text('receipt_url')->nullable();
            $table->decimal('ocr_amount', 10, 2)->nullable();
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->timestamps();

            $table->foreign('assignment_id')->references('id')->on('assignments');
            $table->index('assignment_id', 'idx_assignment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
