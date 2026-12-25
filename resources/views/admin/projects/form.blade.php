@extends('admin.admin')

@section('title', $project->exists ? 'Éditer un projet' : 'Créer un projet')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mt-3 mb-6">
                <a href="{{ route('admin.projects.index') }}"
                   class="text-sm text-blue-600 hover:underline">
                    Retour à la liste des projets
                </a>
            </div>

            <div class="bg-white shadow rounded p-6 max-w-3xl">
                <x-demo-readonly-notice />
                <form class="space-y-6"
                    action="{{ route($project->exists ? 'admin.projects.update' : 'admin.projects.store', $project) }}"
                    method="POST">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="min-w-0 space-y-6">
                    
                @csrf
                @method($project->exists ? 'PUT' : 'POST')

                {{-- Nom + Client --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nom du projet --}}
                    @include('shared.input', [
                        'label' => 'Nom du projet',
                        'name' => 'projectName',
                        'value' => old('projectName', $project->projectName)
                    ])

                    {{-- Sélection du client --}}
                    @include('shared.select', [
                        'label' => 'Client',
                        'name' => 'assigned_to',
                        'value' => old('assigned_to', $assignedClientId ?? $project->assigned_to),
                        'options' => $clients,
                        'optionValueField' => 'id',
                        'optionLabelField' => 'name'
                    ])
                </div>

                {{-- Description --}}
                @include('shared.input', [
                    'label' => 'Description',
                    'name' => 'projectDescription',
                    'value' => old('projectDescription', $project->projectDescription),
                    'type' => 'textarea'
                ])

                {{-- Date + Statut --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                    {{-- Date du projet --}}
                    @include('shared.input', [
                        'label' => 'Date du projet',
                        'name' => 'projectDate',
                        'value' => old('projectDate', $project->projectDate?->format('Y-m-d') ?? now()->format('Y-m-d')),
                        'type' => 'date'
                    ])

                    {{-- Statut actif/inactif --}}
                    <div>
                        <label for="projectStatus" class="block text-sm font-medium text-gray-700 mb-1">
                            Statut du projet
                        </label>

                        <div class="flex items-center gap-2">
                            <input type="hidden" name="projectStatus" value="0">
                            <input type="checkbox"
                                id="projectStatus"
                                name="projectStatus"
                                value="1"
                                class="h-5 w-5 text-blue-600 border-slate-300 rounded"
                                {{ old('projectStatus', $project->projectStatus ?? true) ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">Projet actif</span>
                        </div>

                        @error('projectStatus')
                            <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Bouton de soumission --}}
                <div>
                    <button type="submit"
                            class="inline-block px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                        {{ $project->exists ? 'Modifier' : 'Créer' }}
                    </button>
                </div>

        </fieldset>
                </form>
        </div>
    </div>

</x-app-layout>

