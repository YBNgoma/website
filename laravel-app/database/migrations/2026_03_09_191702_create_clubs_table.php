<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('badge_icon')->nullable();
            $table->text('description')->nullable();
            $table->json('gallery')->nullable();
            $table->string('teacher_in_charge')->nullable();
            $table->string('status')->default('active');
            $table->string('texture_theme')->default('circuit');
            $table->json('latest_update')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};
