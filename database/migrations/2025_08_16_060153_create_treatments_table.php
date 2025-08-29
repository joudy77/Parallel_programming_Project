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
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->string('description');
            $table->boolean('x_ray');
            $table->string('diagnosed_disease')->nullable();
            $table->string('recovered_disease')->nullable();
            $table->integer('bill');
            $table->decimal('clinic_share', 10, 2)->storedAs('bill * 0.3');
            $table->decimal('doctor_share', 10, 2)->storedAs('bill * 0.7');
            $table->boolean('paid')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
