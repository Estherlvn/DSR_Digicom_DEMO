@extends('admin.admin')

@section('title', 'Détail de la proposition')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('admin.proposals.index') }}"
                   class="px-4 py-2 rounded-md text-sm bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 transition shadow-sm">
                    Retour à la liste des propositions
                </a>
            </div>

            {{-- Message de succes --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded-md mb-4">
                    {{ session('success') }}
                </div>
            @endif
            {{-- Lien d'acces vers la proposition --}}
            @if(session('access_link'))
                <div class="bg-blue-50 border border-blue-200 p-3 rounded-md mb-4">
                    🔗 <span class="font-semibold text-blue-800">Lien d’accès public :</span>
                    <a href="{{ session('access_link') }}" class="text-blue-600 underline" target="_blank">
                        Ouvrir la proposition
                    </a>
                </div>
            @endif

            {{-- Lien de la proposition : copylink --}}
            @if($accessLink)
            <div class="bg-blue-50 border border-blue-200 p-4 rounded-md mt-4">
                <p class="text-sm text-blue-800 font-semibold mb-1">
                    🔗 Lien d'accès public à transmettre au client :
                </p>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-800 break-all">{{ $accessLink }}</span>
                    <button
                        @click="
                            navigator.clipboard.writeText('{{ $accessLink }}');
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        "
                        x-data="{ copied: false }"
                        x-text="copied ? 'Copié !' : 'Copier'"
                        class="ml-3 px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Ce lien ne sera plus affiché après rechargement de la page.</p>
            </div>
        @endif

            {{-- Bannière du client --}}
            <x-client-banner :client="$proposal->reviewedBy" class="mb-4 h-28 rounded-lg shadow-sm" />

            <div class="bg-white shadow-sm rounded p-8 border border-slate-400 space-y-6 text-[15px] text-gray-800">

                <h2 class="text-xl font-semibold text-indigo-800 border-b border-gray-200 pb-3">
                    📝 Informations sur la proposition
                </h2>


                <p> <span class="block text-gray-500 font-medium">Statut</span>
                    <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold
                        {{ $proposal->proposalStatus === 'accepté' ? 'bg-green-100 border border-green-300 text-green-800' :
                           ($proposal->proposalStatus === 'refusé' ? 'bg-red-100 text-red-700' :
                           'bg-yellow-100 border border-yellow-300 text-yellow-800') }}">
                        {{ ucfirst($proposal->proposalStatus) }}
                    </span> </p>
        
                @if ($proposal->feedback)
                    <p class="text-sm text-gray-700 mt-4">
                        <span class="font-semibold">Feedback :</span> {{ $proposal->feedback->readableChoice }}
                    </p>
                    @if ($proposal->feedback->comment)
                        <p class="text-sm text-gray-700 mt-1">
                            <span class="font-semibold">Commentaire :</span> {{ $proposal->feedback->comment }}
                        </p>
                    @endif
                @endif
                @if ($proposal->appointment)
                <p class="text-sm text-indigo-700 mt-4">
                    📅 Rendez-vous prévu le <strong>{{ \Carbon\Carbon::parse($proposal->appointment)->format('d/m/Y à H:i') }}</strong>
                </p>
                @endif
            
                <p> <span class="block text-gray-500 font-medium">Date de proposition</span>
                    {{ \Carbon\Carbon::parse($proposal->proposalDate)->format('d/m/Y') }} </p>


                <hr class="border-t border-slate-200 my-6">
            
                <div class="grid sm:grid-cols-2 gap-y-4 gap-x-8 text-sm">
                    <p> <span class="block text-gray-500 font-medium">Client</span>
                        {{ $proposal->reviewedBy->name ?? 'Non assigné' }} </p>
            
                    <p> <span class="block text-gray-500 font-medium">Projet</span>
                        {{ $proposal->project->projectName ?? 'Non défini' }} </p>
            
                    <p> <span class="block text-gray-500 font-medium">Besoin</span>
                        {{ $proposal->need }} </p>
                </div>


                @if($proposal->candidate)
                <hr class="border-t border-slate-200 my-6">
            
                <div>
                    <h3 class="text-xl text-indigo-700 mb-4">
                        👤 Candidat proposé
                    </h3>
            
                    <div class="grid sm:grid-cols-2 gap-y-4 gap-x-8 text-sm text-gray-800">
                        <p> <span class="block text-gray-500 font-medium">Nom</span>
                            {{ $proposal->candidate->profileName }} </p>
            
                        <p> <span class="block text-gray-500 font-medium">Localisation</span>
                            {{ $proposal->candidate->profileLocation }} </p>
            
                        <p> <span class="block text-gray-500 font-medium">Expertise</span>
                            {{ $proposal->candidate->expertise }} </p>
            
                        <p> <span class="block text-gray-500 font-medium">Compétences</span>
                            {{ $proposal->candidate->skill }} </p>
            
                        <p> <span class="block text-gray-500 font-medium">TJM</span>
                            {{ $proposal->candidate->TJM }} € </p>
                    </div>
            
            {{-- Alpine.js wrapper --}}
            <div x-data="{ open: false }">

                {{-- Bouton : Voir le CV --}}
                <div class="mt-5 mb-5 flex flex-wrap items-center gap-4">
                <button @if (config('demo.enabled')) type="button" title="Non disponible en mode démo" @else @click="open = true" @endif
                    class="inline-flex items-center gap-2 text-sm text-white bg-indigo-500 hover:bg-indigo-900 px-3 py-2 rounded-md transition shadow">
                    📄 Voir le CV
                </button>

                {{-- Bouton : Télécharger le CV --}}
                <x-cv-download :resume="$proposal->candidate->resume" />
                </div>

                {{-- Modale --}}
                <div
                    x-show="open"
                    x-transition
                    class="fixed inset-0 z-50 bg-black bg-opacity-60 flex items-center justify-center p-6"
                    @click.self="open = false"
                >
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-5xl h-[100vh] relative">
                        {{-- Fermer --}}
                        <button @click="open = false"
                            class="absolute top-3 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">
                            &times;
                        </button>

                        {{-- Iframe PDF --}}
                        <iframe src="{{ $proposal->candidate?->resume ? asset('storage/' . $proposal->candidate->resume) : 'about:blank' }}"
                                class="w-full h-full rounded-b-lg"
                                frameborder="0">
                        </iframe>
                    </div>
                </div>
            </div>
                @endif

            <div class="pt-6 flex justify-end gap-2 border-t border-gray-200 mt-6">
                <form action="{{ route('admin.proposals.destroy', $proposal) }}" method="POST"
                        onsubmit="return confirm('Supprimer cette proposition ?')">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="contents">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-md border border-red-500 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        Supprimer
                    </button>
                </fieldset>
                </form>
            </div>

            </div>

        </div>
    </div>
</x-app-layout>
