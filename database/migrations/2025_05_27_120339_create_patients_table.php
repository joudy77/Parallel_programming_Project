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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('wallet_balance', 12, 2)->default(500000);
            $table->timestamps();
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->string('location');
            $table->string('gender');
            $table->boolean('Eyestrain');
            $table->boolean('Astigmatism');
            $table->boolean('pressure');
            $table->boolean('diabtes')->default(false);
            $table->boolean('Color_blindness');
            $table->boolean('Strabismus');
            $table->boolean('allergy');
            $table->boolean('Dry_eye');
            $table->boolean('Retinal_detachment');
            $table->boolean('Keratoconus');
            $table->boolean('Conjunctivitis');
            $table->boolean('Cataract');
            $table->boolean('Glaucoma');
            $table->date('birth_date');
            $table->string('phone');



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
