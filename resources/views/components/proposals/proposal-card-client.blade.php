@props(['proposal'])

@php
    // Couleurs selon le statut de la proposition
    $styles = [
        'en attente' => ['label' => 'En attente', 'bar' => 'bg-amber-400', 'pill' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500'],
        'accepté' => ['label' => 'Accepté', 'bar' => 'bg-emerald-500', 'pill' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        'refusé' => ['label' => 'Refusé', 'bar' => 'bg-rose-400', 'pill' => 'bg-rose-50 text-rose-700 ring-rose-200', 'dot' => 'bg-rose-500'],
    ];
    $style = $styles[$proposal->proposalStatus] ?? $styles['en attente'];
@endphp

<a href="{{ route('client.proposals.show', $proposal) }}"
   class="group relative block overflow-hidden rounded-xl border border-slate-200 bg-white p-4 pl-5 transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-orange-500">

    {{-- Liseré de couleur selon le statut --}}
    <span class="absolute inset-y-0 left-0 w-1 {{ $style['bar'] }}" aria-hidden="true"></span>

    {{-- Statut + date --}}
    <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $style['pill'] }}">
            <span class="h-1.5 w-1.5 rounded-full {{ $style['dot'] }}"></span>
            {{ $style['label'] }}
        </span>

        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
            Proposé le {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }}
        </span>
    </div>

    {{-- TJM --}}
    @if ($proposal->candidate && $proposal->candidate->TJM)
        <p class="mt-4 text-xs font-medium uppercase tracking-wide text-gray-500">TJM</p>
        <p class="text-2xl font-bold text-gray-900">
            {{ number_format($proposal->candidate->TJM, 0, ',', ' ') }}&nbsp;€
            <span class="text-sm font-normal text-gray-500">/ jour</span>
        </p>
    @endif

    {{-- Lien --}}
    <p class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-orange-600 group-hover:text-orange-700">
        Voir le détail
        <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
    </p>
</a>
