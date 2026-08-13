<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gadget_inventory', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->string('device_name', 100);
            $table->string('imei', 100)->unique();
            $table->string('status', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gadget_inventory');
    }
};
