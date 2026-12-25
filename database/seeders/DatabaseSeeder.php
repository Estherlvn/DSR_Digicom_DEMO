<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Comptes de démonstration (mot de passe : "password") + données fictives.
     *
     * À lancer sur une base vide :  php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->copyDemoAssets();

        User::updateOrCreate(
            ['email' => 'admin@digicom.test'],
            [
                'name' => 'Admin Démo',
                'role' => 'admin',
                'password' => 'password', // haché automatiquement (cast "hashed" du modèle User)
            ]
        );

        // Compte client de démo (entreprise fictive "Banque Pennarvor")
        User::updateOrCreate(
            ['email' => 'client@digicom.test'],
            [
                'name' => 'Banque Pennarvor',
                'role' => 'client',
                'password' => 'password',
                'contactName' => 'Camille M.',
                'contactEmail' => 'camille.m@banque-pennarvor.test',
                'banner' => 'banners/pennarvor.png',
            ]
        );

        $this->call(DemoSeeder::class);
    }

    /**
     * Copie les images de démo (versionnées dans database/seeders/assets)
     * vers storage/app/public, servi via le lien public/storage :
     * - banners/ : bannières des clients (dont default.png, pour un client sans bannière)
     * - reclames/ : visuels des réclames
     */
    private function copyDemoAssets(): void
    {
        foreach (['banners', 'reclames'] as $folder) {
            foreach (File::files(database_path("seeders/assets/{$folder}")) as $file) {
                Storage::disk('public')->put("{$folder}/" . $file->getFilename(), $file->getContents());
            }
        }
    }
}
