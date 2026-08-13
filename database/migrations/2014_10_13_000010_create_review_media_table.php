<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_media', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('review_id', 36);
            $table->enum('type', ['IMAGE', 'VOICE'])->nullable();
            $table->text('file_url');

            $table->timestamps();

            $table->foreign('review_id')->references('id')->on('reviews');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_media');
    }
};
