@extends('admin.admin')

@section('title', 'Détail du client')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Bouton de retour --}}
            <div class="mt-3 mb-6">
                <a href="{{ route('admin.clients.index') }}"
                class="px-4 py-2 sm:rounded-lg text-sm bg-indigo-50 border border-indigo-300 text-indigo-700 hover:bg-indigo-100 hover:text-indigo-900 transition shadow-sm">
                    Retour liste clients
                </a>
            </div>


            {{-- Bloc informations du client --}}
            <div class="bg-white overflow-hidden shadow rounded p-6 border border-slate-400">

                <img src="{{ $client->banner_url }}" alt="Bannière actuelle du client" style="max-height: 150px;">

                <h1 class="text-2xl font-bold mb-4">{{ $client->name }}</h1>
            
                <div class="space-y-3 text-sm text-gray-700">
                    <p>
                        <span class="font-semibold">Adresse email :</span>
                        {{ $client->email }}
                    </p>
                    <div class="space-y-3 text-sm text-gray-700">
                    <hr class="border-t border-slate-300 my-6 w-1/3">
                    <p>
                        <span class="font-semibold">Nom du Contact:</span>
                        {{ $client->contactName }}
                    </p>
                    <p>
                        <span class="font-semibold">Email du Contact :</span>
                        {{ $client->contactEmail }}
                    </p>
                </div>            
            </div>     

                {{-- Boutons de Modification + Suppression --}}
                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('admin.clients.edit', $client) }}"
                       class="rounded border border-slate-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                        Modifier
                    </a>

                    <form action="{{ route('admin.clients.destroy', $client) }}" method="post">
                        {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                        <fieldset @disabled(config('demo.enabled')) class="contents">
                        @csrf
                        @method("delete")
                        <button
                            type="submit"
                            onclick="return confirm('Etes-vous sûr de vouloir supprimer ce client ?')"
                            class="rounded-md border border-red-500 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            Supprimer
                        </button>
                    </fieldset>
                    </form>
                </div>
            </div>

            {{-- Bloc des projets du client --}}
            <div class="mt-5 mb-4 flex justify-end">
                <a href="{{ route('admin.projects.create', ['client_id' => $client->id]) }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition">
                    + Assigner un projet à ce client
                </a>
            </div>
            
            @if($client->projectsAssigned->isNotEmpty())
            <div class="mt-8">
                <h2 class="text-xl font-semibold mb-4">Projets associés</h2>
        
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($client->projectsAssigned as $project)
                    <a href="{{ route('admin.projects.show', $project) }}"
                    class="bg-white p-5 border border-slate-400 rounded shadow hover:scale-[1.02] transition transform cursor-pointer block">
                        {{-- En-tête : nom + statut --}}
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-gray-800">{{ $project->projectName }}</h3>
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                {{ $project->projectStatus ? 'bg-green-100 border border-green-300 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $project->projectStatus ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        {{-- Date --}}
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">Date :</span> {{ $project->projectDate->format('d/m/Y') }}
                        </p>
                    </a>                 
                    @endforeach
                </div>
            </div>
        @else
            <div class="mt-8">
                <p class="text-gray-600">Pas de projets assignés pour ce client.</p>
            </div>
        @endif


        {{-- Propositions envoyées au client --}}
        <div class="mt-8">
            <h3 class="text-lg font-semibold mb-4">Toutes les propositions</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($proposals as $proposal)
                    <x-proposals.proposal-card :proposal="$proposal" />
                @empty
                    <p class="text-sm text-gray-500 italic">Aucune proposition reçue pour le moment.</p>
                @endforelse
            </div>
            
        </div>

    
        </div>
        </div>
</x-app-layout>
