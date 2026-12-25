@extends('client.client')

@section('title', 'Mes propositions')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    @php
        // Compteurs par statut pour le résumé en haut de page
        $counts = $proposals->countBy('proposalStatus');
        $summary = [
            ['label' => 'En attente', 'count' => $counts['en attente'] ?? 0, 'dot' => 'bg-amber-500'],
            ['label' => 'Acceptées', 'count' => $counts['accepté'] ?? 0, 'dot' => 'bg-emerald-500'],
            ['label' => 'Refusées', 'count' => $counts['refusé'] ?? 0, 'dot' => 'bg-rose-500'],
        ];
        // Ordre d'affichage : d'abord ce qui attend une réponse
        $statusOrder = ['en attente' => 0, 'accepté' => 1, 'refusé' => 2];
    @endphp

    <div class="py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:flex-row lg:px-8">
        <div class="min-w-0 flex-1 space-y-6">

            {{-- Bannière du client connecté --}}
            <x-client-banner :client="auth()->user()" class="h-32 rounded-2xl shadow-sm" />

            {{-- Résumé --}}
            @if ($proposals->isNotEmpty())
                <div class="flex flex-wrap gap-3">
                    @foreach ($summary as $item)
                        <div class="flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm shadow-sm ring-1 ring-slate-200">
                            <span class="h-2 w-2 rounded-full {{ $item['dot'] }}"></span>
                            <span class="font-semibold text-gray-900">{{ $item['count'] }}</span>
                            <span class="text-gray-600">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @forelse ($proposalsGroupedByProject as $projectId => $groupedProposals)
                @php
                    $project = $groupedProposals->first()->project;
                    $pending = $groupedProposals->where('proposalStatus', 'en attente')->count();
                    // Regroupement par besoin (le besoin est un simple texte)
                    $proposalsByNeed = $groupedProposals->groupBy('need');
                @endphp

                {{-- Projet (le premier est ouvert par défaut) --}}
                <section x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }"
                         class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

                    {{-- En-tête du projet --}}
                    <button type="button" @click="open = !open" :aria-expanded="open"
                            class="flex w-full items-center gap-4 p-5 text-left transition hover:bg-slate-50">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"/></svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-lg font-semibold text-gray-900">{{ $project->projectName ?? 'Projet inconnu' }}</span>
                            <span class="mt-0.5 block text-sm text-gray-500">
                                {{ $groupedProposals->count() }} {{ Str::plural('proposition', $groupedProposals->count()) }}
                                @if ($pending)
                                    · <span class="font-medium text-amber-700">{{ $pending }} en attente</span>
                                @endif
                            </span>
                        </span>

                        <svg class="h-5 w-5 shrink-0 text-gray-400 transition-transform duration-200" :class="open && 'rotate-180'"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </button>

                    {{-- Besoins et propositions --}}
                    <div x-show="open" x-transition.opacity class="space-y-6 border-t border-slate-100 p-5">
                        @foreach ($proposalsByNeed as $need => $proposals)
                            <div>
                                <h3 class="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    {{ $need ?: 'Besoin non précisé' }}
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-gray-600">{{ $proposals->count() }}</span>
                                </h3>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($proposals->sortBy(fn ($p) => [$statusOrder[$p->proposalStatus] ?? 9, -strtotime($p->proposalDate)]) as $proposal)
                                        <x-proposals.proposal-card-client :proposal="$proposal" />
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

            @empty
                <div class="rounded-2xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
                    <p class="text-gray-500">Aucune proposition pour le moment.</p>
                </div>
            @endforelse

        </div>

        {{-- Colonne des réclames --}}
        <aside class="lg:w-80 lg:shrink-0">
            <x-reclames />
        </aside>
        </div>
    </div>
</x-app-layout>
