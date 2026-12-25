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
    Schema::create('proposals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained()->onDelete('cascade'); // Le projet associé
        $table->foreignId('submitted_by')->constrained('users')->onDelete('cascade'); // L'admin qui propose
        $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null'); // Le client qui examine (nullable)
        $table->date('proposalDate');
        $table->string('proposalStatus', 50)->default('en attente');
        $table->timestamps();
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
