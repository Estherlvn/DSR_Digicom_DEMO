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
    Schema::create('candidates', function (Blueprint $table) {
        $table->id();
        $table->string('profileName', 50);
        $table->string('profileLocation', 50);
        $table->string('expertise', 50);
        $table->string('skill', 50);
        $table->date('availability')->nullable();      // Date de dispo (optionnelle)
        $table->boolean('is_available')->default(false); // Case à cocher : disponible immédiatement
        $table->string('resume')->nullable();           // CV (chemin vers le PDF)
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
