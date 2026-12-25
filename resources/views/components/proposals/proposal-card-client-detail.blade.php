@props(['proposal'])

{{-- Bannière du client --}}
<x-client-banner :client="$proposal->reviewedBy" class="mb-4 h-28 rounded-lg shadow-sm" />

<div class="bg-white border border-gray-200 shadow rounded p-6 space-y-4">

    {{-- En-tête : Candidat / Projet / Besoin + Statut --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
        <div class="space-y-1">
            {{-- <p class="text-base font-semibold text-gray-800">
                👤 {{ $proposal->candidate->profileName ?? 'Candidat inconnu' }}
            </p> --}}
            <p class="text-sm text-gray-600">
                <span class="font-medium text-gray-700">Projet :</span> {{ $proposal->project->projectName ?? 'Projet inconnu' }}
            </p>
            <p class="text-sm text-gray-600">
                <span class="font-medium text-gray-700">Besoin :</span> {{ $proposal->need ?? 'Besoin inconnu' }}
            </p>
        </div>

        <span class="text-xs font-semibold px-3 py-1 rounded-full h-fit
            {{ $proposal->proposalStatus === 'accepté' ? 'bg-green-100 text-green-800' :
               ($proposal->proposalStatus === 'refusé' ? 'bg-red-100 text-red-700' :
               'bg-yellow-100 text-yellow-800') }}">
            {{ ucfirst($proposal->proposalStatus) }}
        </span>
    </div>

    {{-- CV et Actions --}}
    <div x-data="{ open: false }" class="space-y-3">

        <div class="flex items-center gap-4 flex-wrap">
            {{-- Bouton Voir le CV --}}
            <button @if (config('demo.enabled')) type="button" title="Non disponible en mode démo" @else @click="open = true" @endif
                class="inline-flex items-center gap-2 text-sm text-white bg-indigo-500 hover:bg-indigo-900 px-4 py-2 rounded-md transition shadow">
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

    {{-- Infos supplémentaires --}}
    @if ($proposal->candidate && $proposal->candidate->TJM)
        <p class="text-sm text-gray-700">
            💶 <strong>TJM :</strong> {{ number_format($proposal->candidate->TJM, 2, ',', ' ') }} €
        </p>
    @endif

    <p class="text-xs text-gray-500">
        📅 Proposé le {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }}
    </p>



    {{-- Boutons Accepter / Refuser : visibles uniquement si la proposition est en attente --}}
    
    @if ($proposal->proposalStatus === 'en attente')
    {{-- bloc x-data pour gérer l'affichage des 2 modales (composants blade) --}}
    <div x-data="{ showFeedbackModal: false, showAppointmentModal: false }">
        <div class="flex justify-center gap-4 mt-4">
            {{-- Bouton Refuser (ouvre la modale Feedback) --}}
            <button type="button"
                @click="showFeedbackModal = true"
                class="min-w-[120px] px-5 py-2 bg-red-100 text-red-700 text-sm font-medium rounded-md hover:bg-red-200 transition">
                Décliner
            </button>
        
            {{-- Bouton Accepter (ouvre la modale Rendez-vous) --}}
            <button type="button"
                @click="showAppointmentModal = true"
                class="min-w-[120px] px-5 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-md hover:bg-green-200 transition">
                Poursuivre
            </button>
        </div>

        {{-- Ouverture d'une Modale pour feedback si refus --}}
        <div x-show="showFeedbackModal" x-transition
            class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4"
            @click.self="showFeedbackModal = false">
            <div class="bg-white rounded-lg p-6 shadow-lg w-full max-w-xl">
                <button @click="showFeedbackModal = false"
                    class="absolute top-2 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">&times;</button>
                
                {{-- COMPOSANT Feedback --}}
                <x-proposals.feedback-modal :proposal="$proposal" />
            </div>
        </div>

        {{-- Modale Rendez-vous --}}
        <div x-show="showAppointmentModal" x-transition
        class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4"
        @click.self="showAppointmentModal = false">
            <div class="bg-white rounded-lg p-6 shadow-lg w-full max-w-xl relative">
                <button @click="showAppointmentModal = false"
                    class="absolute top-2 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">&times;</button>

                {{-- COMPOSANT Appointment --}}
                <x-proposals.appointment-modal :proposal="$proposal" />
            </div>
        </div>


    </div>
    @else
    <p class="text-center mt-6 text-sm text-gray-500 italic">
        Vous avez déjà {{ $proposal->proposalStatus === 'accepté' ? 'accepté' : 'refusé' }} cette proposition.
    </p>

    {{-- Affichage du feedback si la proposition a été refusée --}}
    @if ($proposal->proposalStatus === 'refusé' && $proposal->feedback)
        <div class="mt-4 border border-red-200 bg-red-50 rounded-lg p-4">
            <p class="text-sm text-red-700">
                <span class="font-semibold">Raison du refus :</span>
                {{ $proposal->feedback->readableChoice }}
            </p>
            @if ($proposal->feedback->comment)
                <p class="text-sm text-red-700 mt-1">
                    <span class="font-semibold">Commentaire :</span>
                    {{ $proposal->feedback->comment }}
                </p>
            @endif
        </div>
    @endif
    @endif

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