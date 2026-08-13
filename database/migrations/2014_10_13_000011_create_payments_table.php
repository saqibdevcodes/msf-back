<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('shopper_id', 36);
            $table->char('project_id', 36);
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('approved_expenses', 10, 2)->nullable();
            $table->decimal('advance', 10, 2)->nullable();
            $table->decimal('final_amount', 10, 2)->nullable();
            $table->enum('status', ['PENDING', 'APPROVED', 'PAID'])->default('PENDING');
            $table->string('payment_method', 50)->nullable();
            $table->string('transaction_ref', 100)->nullable();
            $table->timestamps();

            $table->foreign('shopper_id')->references('id')->on('shoppers');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->index('shopper_id', 'idx_shopper_id');
            $table->index('project_id', 'idx_project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
