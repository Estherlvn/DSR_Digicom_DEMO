<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "adverts" devient "reclames" : les bloqueurs de publicité filtrent les
 * adresses contenant "advert", ce qui masquait les images des réclames.
 * Les chemins d'images stockés en base suivent le nouveau dossier.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('adverts', 'reclames');

        DB::table('reclames')->where('image', 'like', 'adverts/%')
            ->update(['image' => DB::raw("REPLACE(image, 'adverts/', 'reclames/')")]);
    }

    public function down(): void
    {
        DB::table('reclames')->where('image', 'like', 'reclames/%')
            ->update(['image' => DB::raw("REPLACE(image, 'reclames/', 'adverts/')")]);

        Schema::rename('reclames', 'adverts');
    }
};
