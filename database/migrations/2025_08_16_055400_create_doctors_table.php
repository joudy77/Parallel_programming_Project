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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('image')->nullable();
            $table->enum('shift', ['morning', 'evening']);
            //$table->integer('salary');
            $table->integer('vaccation_number')->default(20);
            $table->string('graduation_date')->default(1990);
            $table->integer('years_of_experience')->default(35);
            $table->string('study_place')->default('Damascus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
