@extends('admin.admin')

@section('title', 'Détail du projet')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>


    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mt-4 mb-6 flex flex-wrap gap-3">


                {{-- Bouton vers le client du projet --}}
                @if($project->client)
                <a href="{{ route('admin.clients.show', $project->client) }}"
                class="px-4 py-2 sm:rounded-lg text-sm bg-blue-100 text-blue-800 border border-blue-300 hover:bg-blue-200 transition shadow-sm">
                Retour fiche client : {{ $project->client->name }}
                </a>
                @endif
            </div>
            


           {{-- Bloc informations du projet --}}
            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm text-[15px]">
                {{-- Bannière du client du projet --}}
                <x-client-banner :client="$project->client" class="h-28" />

                <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-2xl font-bold text-gray-800">{{ $project->projectName }}</h1>
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                        {{ $project->projectStatus ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                        {{ $project->projectStatus ? 'Actif' : 'Inactif' }}
                    </span>
                </div>

                <div class="space-y-3 text-gray-700">
                    <p>
                        <span class="font-medium text-gray-600">👤 Client :</span>
                        {{ $project->client?->name ?? 'Non assigné' }}
                    </p>

                    <p>
                        <span class="font-medium text-gray-600">📅 Date de début :</span>
                        {{ $project->projectDate->format('d/m/Y') }}
                    </p>

                    @if ($project->projectDescription)
                        <div>
                            <span class="font-medium text-gray-600 block mb-1">📝 Description :</span>
                            <p class="text-gray-600 whitespace-pre-line leading-relaxed">{{ $project->projectDescription }}</p>
                        </div>
                    @endif
                </div>

                {{-- Boutons Modification + Suppression --}}
                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('admin.projects.edit', $project) }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                        Modifier
                    </a>

                    <form action="{{ route('admin.projects.destroy', $project) }}" method="post">
                        {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                        <fieldset @disabled(config('demo.enabled')) class="contents">
                        @csrf
                        @method("delete")
                        <button
                            type="submit"
                            onclick="return confirm('Etes-vous sûr de vouloir supprimer ce projet ?')"
                            class="rounded-md border border-red-500 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            Supprimer
                        </button>
                    </fieldset>
                    </form>
                </div>
                </div>
            </div>


            <a href="{{ route('admin.projects.proposals.create', $project) }}"
            class="mt-5 inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition shadow">
            + Soumettre une proposition
            </a>


            {{-- Propositions --}}
           @if($project->proposals->count())
            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4">Propositions liées à ce projet</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($project->proposals as $proposal)
                    {{-- Composant blade: components/proposal-card.blade.php --}}
                        <x-proposals.proposal-card :proposal="$proposal" />
                    @endforeach
                </div>
            </div>
        @else
            <p class="text-sm text-gray-500 italic mt-6">Aucune proposition liée à ce projet.</p>
        @endif


        </div>
    </div>

</x-app-layout>
