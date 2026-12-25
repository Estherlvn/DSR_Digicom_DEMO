@extends('admin.admin')

@section('title', 'Fiche candidat')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $candidate->profileName }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
    
            {{-- Bouton retour --}}
            <div class="mb-6">
                <a href="{{ route('admin.candidates.index') }}"
                   class="px-4 py-2 rounded-md text-sm bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 transition shadow-sm">
                    Retour à la liste des candidats
                </a>
            </div>
    
            {{-- Fiche candidat --}}
            <div class="bg-white shadow rounded p-8 border border-gray-200 space-y-6 text-[15px] text-gray-800">
    
                <h2 class="text-xl font-semibold text-indigo-800 border-b border-gray-200 pb-2">Informations générales</h2>
    
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <p><span class="font-medium text-gray-600">Nom :</span> {{ $candidate->profileName }}</p>
                    <p><span class="font-medium text-gray-600">Localisation :</span> {{ $candidate->profileLocation }}</p>
                    <p><span class="font-medium text-gray-600">Expertise :</span> {{ $candidate->expertise }}</p>
                    <p><span class="font-medium text-gray-600">TJM :</span> {{ $candidate->TJM }}</p>
                </div>
    
                <p><span class="font-medium text-gray-600">Compétences :</span> {{ $candidate->skill }}</p>
                
                {{-- Disponibilité --}}
                <div>
                    <span class="font-medium text-gray-600">Disponibilité :</span>
                    @if ($candidate->is_available)
                        <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full ml-1 font-semibold">
                            Disponible immédiatement
                        </span>
                    @elseif($candidate->availability)
                        <span class="text-sm text-gray-700 ml-1">
                            à partir du {{ \Carbon\Carbon::parse($candidate->availability)->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="text-sm text-gray-400 italic ml-1">Non renseignée</span>
                    @endif
                </div>
    
                {{-- CV --}}
                @if ($candidate->resume)
                    <div class="pt-1">
                        <span class="font-medium text-gray-600">CV :</span>
                        <a href="{{ asset('storage/' . $candidate->resume) }}"
                           target="_blank"
                           class="ml-2 text-blue-900 underline">
                            Voir le CV
                        </a>
                    </div>
                @endif
    
                {{-- Actions --}}
                <div class="pt-6 flex justify-end gap-2 border-t border-gray-200 mt-6">
                    <a href="{{ route('admin.candidates.edit', $candidate) }}"
                       class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                        Modifier
                    </a>
    
                    <form action="{{ route('admin.candidates.destroy', $candidate) }}" method="POST"
                          onsubmit="return confirm('Supprimer ce candidat ?')">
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
