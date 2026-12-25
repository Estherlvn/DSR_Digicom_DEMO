@extends('admin.admin')

@section('title', $candidate->exists ? 'Modifier un candidat' : 'Ajouter un candidat')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">@yield('title')</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('admin.candidates.index') }}" class="text-sm text-blue-600 hover:underline mb-4 block">
                ← Liste des candidats
            </a>

            <div class="bg-white shadow rounded p-6 border border-slate-200">
                <x-demo-readonly-notice />
                <form method="POST" enctype="multipart/form-data"
                      action="{{ $candidate->exists ? route('admin.candidates.update', $candidate) : route('admin.candidates.store') }}"
                      class="space-y-6">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="min-w-0 space-y-6">

                    @csrf
                    @if($candidate->exists)
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @include('shared.input', ['label' => 'Nom', 'name' => 'profileName', 'value' => old('profileName', $candidate->profileName)])
                        @include('shared.input', ['label' => 'Localisation', 'name' => 'profileLocation', 'value' => old('profileLocation', $candidate->profileLocation)])
                        @include('shared.input', ['label' => 'Expertise', 'name' => 'expertise', 'value' => old('expertise', $candidate->expertise)])
                        @include('shared.input', ['label' => 'Compétences', 'name' => 'skill', 'value' => old('skill', $candidate->skill)])
                        @include('shared.input', ['label' => '  TJM', 'name' => 'TJM', 'value' => old('TJM', $candidate->TJM)])
                    </div>

                    {{-- Disponibilité --}}
                    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_available" value="1"
                                   {{ old('is_available', $candidate->is_available) ? 'checked' : '' }}
                                   class="rounded border-slate-300">
                            <span class="ml-2 text-sm text-gray-700">Disponible immédiatement</span>
                        </label>

                        <div>
                            <label for="availability" class="block text-sm text-gray-700">ou disponible à partir du :</label>
                            <input type="date" name="availability" id="availability"
                                   value="{{ old('availability', optional($candidate->availability)->format('Y-m-d')) }}"
                                   class="rounded-md border-slate-300 mt-1">
                        </div>
                    </div>

                    {{-- CV --}}
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">CV (PDF uniquement)</label>
                        <input type="file" name="resume" accept="application/pdf">
                        @if ($candidate->resume)
                            <p class="text-sm mt-2">
                                CV actuel : 
                                <a href="{{ asset('storage/' . $candidate->resume) }}" target="_blank" class="text-blue-900 underline">
                                    Voir le CV
                                </a>
                            </p>
                        @endif
                    </div>

                    {{-- Bouton --}}
                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                            {{ $candidate->exists ? 'Mettre à jour' : 'Créer le candidat' }}
                        </button>
                    </div>

                </fieldset>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
