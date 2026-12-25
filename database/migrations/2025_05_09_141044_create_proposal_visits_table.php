<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposal_visits', function (Blueprint $table) {
            $table->id('id_proposalVisit');
            $table->foreignId('proposal_id')->constrained()->onDelete('cascade'); // clé étrangère vers proposals
            $table->string('visitEmail');
            $table->timestamp('visitDate')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposal_visits');
    }
};
