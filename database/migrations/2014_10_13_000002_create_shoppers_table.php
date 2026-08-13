<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shoppers', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('user_id', 36)->unique();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('gender', 20)->nullable();
            $table->integer('age')->nullable();
            $table->boolean('has_vehicle')->default(false);
            $table->char('gadget_id', 36)->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('gadget_id')->references('id')->on('gadget_inventory');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shoppers');
    }
};
