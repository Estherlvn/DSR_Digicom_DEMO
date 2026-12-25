@props(['proposal'])

<div
    x-data
    @click="window.location = $el.dataset.url"
    data-url="{{ route('admin.proposals.show', $proposal) }}"
    class="cursor-pointer overflow-hidden bg-white border border-slate-300 rounded-lg
 shadow-sm hover:shadow-md hover:-translate-y-1 transition transform duration-200">

    {{-- Bannière du client --}}
    <x-client-banner :client="$proposal->reviewedBy" class="h-14" />

    <div class="p-6 space-y-4">

    {{-- Ligne client + statut --}}
    <div class="flex justify-between items-start">
        <p class="font-semibold text-blue-900 text-[18px]">
            <span class="font-bold">{{ $proposal->reviewedBy->name ?? 'Non assigné' }}</span>
        </p>

        <span class="text-xs font-semibold px-2 py-1 rounded-full
            {{ $proposal->proposalStatus === 'en attente' ? 'bg-yellow-100 border border-yellow-300 text-yellow-800' :
               ($proposal->proposalStatus === 'refusé' ? 'bg-red-100 border border-red-300 text-red-700' :
               'bg-green-100 border border-green-300 text-green-700') }}">
            {{ ucfirst($proposal->proposalStatus) }}
        </span>
    </div>

    {{-- Projet associé --}}
    <p class="text-sm text-gray-700">
        <span class="font-medium">{{ $proposal->project->projectName ?? 'Non défini' }}</span>
    </p>

    <hr class="border-t border-slate-300">

    {{-- Besoin --}}
    <p class="text-sm text-gray-700 pt-3">
        <span class="inline-block border border-indigo-300 bg-white text-indigo-700 px-3 py-1 text-sm rounded-md shadow-sm">
            {{ $proposal->need}}
        </span>
    </p>

    {{-- Candidat --}}
    <p class="text-sm text-gray-700">
        Candidat : <span class="font-medium">{{ $proposal->candidate->profileName ?? 'Non renseigné' }}</span>
    </p>

    {{-- TJM --}}
    <p class="text-sm text-gray-700">
        TJM : <span class="font-medium">{{ $proposal->candidate->TJM ?? 'Non renseigné' }}</span>
    </p>

    {{-- CV --}}
    @if($proposal->candidate?->resume)
        <p class="text-sm text-gray-700 pb-3">
            📄
            <a href="{{ asset('storage/' . $proposal->candidate->resume) }}"
               target="_blank"
               @click.stop
               class="text-blue-900 underline">
               Voir le CV
            </a>
        </p>
    @else
        <p class="text-sm text-gray-500">CV non disponible.</p>
    @endif

    {{-- Date --}}
    <p class="text-sm text-gray-600 border-t border-slate-300 pt-3">
        📆 Proposition du {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }}
    </p>
</div>
</div>
