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
        Schema::create('secretaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->string('name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('image')->default('/images/secretaries/default.jpg-1756383870.jpg');
            $table->enum('shift', ['morning', 'evening']);
            $table->integer('salary');
            $table->integer('vaccation_number')->default(20);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secretaries');
    }
};
