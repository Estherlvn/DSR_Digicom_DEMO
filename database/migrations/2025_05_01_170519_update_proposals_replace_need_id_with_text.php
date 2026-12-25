<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign(['need_id']); // supprime la contrainte
            $table->dropColumn('need_id');    // supprime la colonne

            $table->string('need', 50)->after('candidate_id'); // nouveau champ texte
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->unsignedBigInteger('need_id')->nullable();
            $table->foreign('need_id')->references('id')->on('needs')->onDelete('set null');

            $table->dropColumn('need');
        });
    }
};
