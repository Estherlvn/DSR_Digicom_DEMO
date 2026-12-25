<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Remise à zéro manuelle de la démo (repartir des données d'origine)
Artisan::command('demo:reset', function () {
    // Sécurité : ne jamais vider une base qui n'est pas celle de la démo
    if (! config('demo.enabled')) {
        $this->error('Mode démo désactivé (DEMO_MODE=false) : réinitialisation refusée.');

        return 1;
    }

    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    $this->info('Démo réinitialisée.');

    return 0;
})->purpose('Remet la base de démo dans son état initial');
