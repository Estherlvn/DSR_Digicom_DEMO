<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Réclame : encart promotionnel affiché sur la page publique d'une proposition.
 * (Anciennement "Advert" : renommé car les bloqueurs de publicité filtrent
 * les adresses contenant "advert" / "ads", ce qui masquait les images.)
 */
class Reclame extends Model
{
    // Colonnes modifiables par formulaire
    protected $fillable = [
        'url',
        'tag',
        'image',
    ];
}
