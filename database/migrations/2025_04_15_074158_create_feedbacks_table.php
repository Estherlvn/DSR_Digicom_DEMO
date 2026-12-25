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
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proposal_id')
                  ->constrained()
                  ->unique()
                  ->onDelete('cascade'); // si la proposition est supprimée, le feedback aussi

            $table->date('feedbackDate')->nullable();
            $table->string('feedbackChoice');
            $table->text('comment')->nullable(); // commentaire libre du client

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
