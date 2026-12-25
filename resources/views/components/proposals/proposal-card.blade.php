@props(['proposal'])

<div
    x-data
    @click="window.location = $el.dataset.url"
    data-url="{{ route('admin.proposals.show', $proposal) }}"
    class="cursor-pointer bg-white p-5 border border-slate-400 rounded shadow-sm hover:shadow-md hover:scale-[1.01] transition transform text-[15px]">

    {{-- Ligne candidat + statut --}}
    <div class="flex justify-between items-start mb-2">

         {{-- Besoin --}}
    <p class="text-sm text-gray-700 mb-2">
        <span class="font-semibold text-indigo-700 block mb-1"></span>
        <span class="inline-block border border-indigo-300 bg-white text-indigo-700 px-3 py-1 text-sm rounded-md shadow-sm">
            {{ $proposal->need }}
        </span>
    </p>


        {{-- Statut --}}
        <span class="text-xs font-semibold px-2 py-1 rounded-full
            {{ $proposal->proposalStatus === 'en attente' ? 'bg-yellow-100 border border-yellow-300 text-yellow-800' :
               ($proposal->proposalStatus === 'refusé' ? 'bg-red-100 text-red-700' :
               'bg-green-100 text-green-700') }}">
            {{ ucfirst($proposal->proposalStatus) }}
        </span>
    </div>

    {{-- Candidat --}}
    <p class="mt-5 font-semibold text-gray-800">
        Candidat : {{ $proposal->candidate->profileName ?? 'Non renseigné' }}
    </p>
    
            {{-- TJM --}}
            <p class="text-sm text-gray-700">
                TJM : <span class="font-medium">{{ $proposal->candidate->TJM ?? 'Non renseigné' }}</span>
            </p>
    

    {{-- CV --}}
    @if($proposal->candidate?->resume)
        <p class="text-sm text-gray-700 mb-2">
            📄 CV :
            <a href="{{ asset('storage/' . $proposal->candidate->resume) }}"
               target="_blank"
               @click.stop
               class="text-blue-600 underline">
               Voir le CV
            </a>
        </p>
    @else
        <p class="text-sm text-gray-500 mb-2">📄 CV non disponible.</p>
    @endif


    {{-- Date --}}
    <p class="mt-8 text-sm text-gray-600">
        🗓️ Proposition du {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }}
    </p>
</div>
