@extends('admin.admin')

@section('title', $proposal->exists ? 'Modifier une proposition' : 'Ajouter une proposition')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">@yield('title')</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="mt-4 mb-6 flex flex-wrap gap-3">
                {{-- Retour vers le projet --}}
                @if ($project)
                    <a href="{{ route('admin.projects.show', $project->id) }}"
                    class="px-4 py-2 sm:rounded-lg text-sm bg-blue-100 text-blue-800 border border-blue-300 hover:bg-blue-200 transition shadow-sm">
                        Retour au projet
                    </a>
                @endif
            </div>


            <div class="bg-white shadow rounded p-6 border border-slate-400">
                <x-demo-readonly-notice />
                <form method="POST"
                action="{{ $proposal->exists ? route('admin.proposals.update', $proposal) : route('admin.proposals.store') }}"
                class="space-y-6">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="min-w-0 space-y-6">

                @csrf
                @if($proposal->exists)
                    @method('PUT')
                @endif


                @if (isset($project))
                {{-- Si un projet est sélectionné : affichage en lecture seule de clientName + projectName--}}
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                    <p class="text-gray-800 font-semibold">{{ $project->client->name ?? 'Client inconnu' }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Projet</label>
                    <p class="text-gray-800 font-semibold">{{ $project->projectName }}</p>
                </div>
            @else
            {{-- Sinon sélectionner un client + projet un préexistant --}}
            <div x-data="{
                selectedClient: '',
                projects: [],
                async fetchProjects() {
                    if (!this.selectedClient) return;
                    const response = await fetch('{{ route('admin.clients.projects', '__ID__') }}'.replace('__ID__', this.selectedClient));
                    this.projects = await response.json();
            }
            }">
                    {{-- Sélection du client --}}
                    <div class="mb-4">
                        <label for="clientSelect" class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                        <select id="clientSelect" name="client_id" x-model="selectedClient" @change="fetchProjects"
                                class="w-full border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Sélectionner un client --</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sélection du projet (lié au client) --}}
                    <div class="mb-4">
                        <label for="project_id" class="block text-sm font-medium text-gray-700 mb-1">Projet</label>
                        <select name="project_id" id="project_id"
                                class="w-full border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <template x-for="project in projects" :key="project.id">
                                <option :value="project.id" x-text="project.projectName"></option>
                            </template>
                        </select>
                    </div>
                </div>
            @endif

            
                {{-- Date de la proposition --}}
                @include('shared.input', [
                    'label' => 'Date de la proposition',
                    'name' => 'proposalDate',
                    'value' => old('proposalDate', $proposal->proposalDate ?? now()->format('Y-m-d')),
                    'type' => 'date'
                ])

               {{-- Besoin --}}
                @include('shared.input', [
                    'label' => 'Besoin',
                    'name' => 'need',
                    'value' => old('need', $proposal->need ?? ''),
                ])

                {{-- Sélection du candidat proposé --}}
                @include('shared.select', [
                    'label' => 'Candidat proposé',
                    'name' => 'candidate_id',
                    'value' => old('candidate_id', $proposal->candidate_id ?? null),
                    'options' => $candidates,
                    'optionValueField' => 'id',
                    'optionLabelField' => 'profileName'
                ])

                {{-- Champs cachés ajoutés automatiquement dans le controller --}}
                {{-- submitted_by, reviewed_by, proposalStatus --}}

                <div class="flex justify-end">
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                        {{ $proposal->exists ? 'Mettre à jour' : 'Créer la proposition' }}
                    </button>
                </div>

            </fieldset>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
