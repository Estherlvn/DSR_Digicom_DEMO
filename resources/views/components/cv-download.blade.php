{{--
    Bouton "Télécharger le CV" (même forme que "Voir le CV", couleur ardoise).
    Inactif en mode démo ou si le candidat n'a pas de CV : visible, mais le clic ne fait rien.
    Utilisation : <x-cv-download :resume="$proposal->candidate->resume" />
--}}
@props(['resume' => null])

@php
    $inactive = config('demo.enabled') || ! $resume;
    $classes = 'inline-flex items-center gap-2 rounded-md bg-slate-700 px-4 py-2 text-sm text-white shadow transition';
@endphp

@if ($inactive)
    <button type="button" title="{{ config('demo.enabled') ? 'Non disponible en mode démo' : 'Aucun CV disponible' }}"
        {{ $attributes->merge(['class' => $classes . ' cursor-default']) }}>
@else
    <a href="{{ asset('storage/' . $resume) }}" download
        {{ $attributes->merge(['class' => $classes . ' hover:bg-slate-800']) }}>
@endif
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
        </svg>
        Télécharger
@if ($inactive)
    </button>
@else
    </a>
@endif
