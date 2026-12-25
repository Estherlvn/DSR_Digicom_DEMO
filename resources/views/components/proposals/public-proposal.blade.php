@props(['proposal', 'token']) 

<div class="bg-white border border-slate-300 shadow-lg rounded p-6 space-y-4">
            
    {{-- En-tête : Projet / Besoin + Statut --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
        <div class="space-y-1">
            <p class="text-base text-gray-600">
                <span class="font-medium text-gray-700">Projet :</span> {{ $proposal->project->projectName ?? 'Projet inconnu' }}
            </p>
            <p class="text-base text-gray-600">
                <span class="font-medium text-gray-700">Besoin :</span> {{ $proposal->need ?? 'Besoin inconnu' }}
            </p>
        </div>

        <span class="text-xs font-semibold px-3 py-1 rounded-full h-fit
            {{ $proposal->proposalStatus === 'accepté' ? 'bg-green-100 border border-green-300 text-green-800' :
               ($proposal->proposalStatus === 'refusé' ? 'bg-red-100 border border-red-300 text-red-700' :
               'bg-yellow-100 border border-yellow-300 text-yellow-800') }}">
            {{ ucfirst($proposal->proposalStatus) }}
        </span>
    </div>

    {{-- Candidat + TJM + date --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
        <div class="space-y-1">
            {{-- <p class="text-base font-semibold text-gray-800">
                Candidat : {{ $proposal->candidate->profileName ?? 'Candidat inconnu' }}
            </p> --}}
            @if ($proposal->candidate && $proposal->candidate->TJM)
            <p class="text-sm text-gray-700">
                <strong>TJM :</strong> {{ number_format($proposal->candidate->TJM, 2, ',', ' ') }} €
            </p>
        @endif
        </div>
    </div>

    {{-- CV et Actions --}}
    <div x-data="{ open: false }" class="space-y-3">

        <div class="flex items-center gap-4 flex-wrap">
            {{-- Bouton Voir le CV --}}
            <button @if (config('demo.enabled')) type="button" title="Non disponible en mode démo" @else @click="open = true" @endif
                class="inline-flex items-center gap-2 text-sm text-white bg-indigo-800 hover:bg-indigo-900 px-4 py-2 rounded-md transition shadow">
                📄 Voir le CV
            </button>

            {{-- Télécharger le CV --}}
            <x-cv-download :resume="$proposal->candidate->resume" />
        </div>

        {{-- Modale CV --}}
        <div x-show="open" x-transition class="fixed inset-0 z-50 bg-black bg-opacity-60 flex items-center justify-center p-6" @click.self="open = false">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-5xl h-[90vh] relative">
                <button @click="open = false"
                    class="absolute top-3 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">
                    &times;
                </button>
                <iframe src="{{ $proposal->candidate?->resume ? asset('storage/' . $proposal->candidate->resume) : 'about:blank' }}"
                    class="w-full h-full rounded-b-lg"
                    frameborder="0"></iframe>
            </div>
        </div>
    </div>

    <p class="text-xs text-gray-500">
        Proposé le {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }}
    </p>

    {{-- Boutons Accepter / Refuser : visibles uniquement si la proposition est en attente --}}
    <x-proposals.proposal-buttons :proposal="$proposal" :token="$token" />

    {{-- Affichage des détails du rdv pris si la proposition a été acceptée --}}
    @if ($proposal->proposalStatus === 'accepté' && $proposal->appointment)
        <div class="mt-4 border border-green-200 bg-green-50 rounded-lg p-4">
            <p class="text-sm text-green-700">
                <span class="font-semibold">Rendez-vous prévu le {{ \Carbon\Carbon::parse($proposal->appointment)->format('d/m/Y à H:i') }}</span>
                {{-- {{ $proposal->appointment }} --}}
            </p>
        </div>
    @endif

</div>