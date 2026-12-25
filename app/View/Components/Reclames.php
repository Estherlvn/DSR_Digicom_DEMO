<?php

namespace App\View\Components;

use App\Models\Reclame;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Colonne des réclames (les 3 plus récentes).
 * Utilisée sur la page publique d'une proposition et dans l'espace client.
 */
class Reclames extends Component
{
    public Collection $reclames;

    public function __construct(public int $limit = 3)
    {
        $this->reclames = Reclame::orderBy('updated_at', 'desc')->take($limit)->get();
    }

    public function render(): View
    {
        return view('components.reclames');
    }
}
