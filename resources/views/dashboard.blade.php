<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" alt="Logo Digicom, redirection vers le dashboard">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
            {{-- Carte principale --}}
            <div class="bg-white shadow-md rounded p-8 border border-slate-400">

                    @livewire('dashboard-stats')

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 mt-6">
                    
                    {{-- Voir les réclames --}}
                    <div class="bg-white border border-indigo-200 shadow-sm rounded p-4">
                        {{-- Titre + bouton --}}
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center gap-2">
                                <x-simpleline-info class="w-5 h-5 text-indigo-600" alt="Icône voir les réclames" />
                                <h4 class="text-lg font-semibold text-gray-800">Voir mes réclames</h4>
                            </div>
                            <a href="{{ route('admin.reclames.index') }}"
                            class="px-3 py-1 border border-indigo-600 text-sm text-indigo-600 font-medium rounded hover:bg-indigo-50 transition">
                                Consulter
                            </a>
                        </div>
                        <p class="text-sm text-gray-600">
                            Consulter, modifier ou supprimer les publicités existantes.
                        </p>
                    </div>

                    {{-- Créer une nouvelle réclame --}}
                    <div class="bg-white border border-indigo-200 shadow-sm rounded p-4">
                        {{-- Titre + bouton --}}
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center gap-2">
                                <x-simpleline-plus class="w-5 h-5 text-indigo-600" alt="Icône ajouter" />
                                <h4 class="text-lg font-semibold text-gray-800">Créer une nouvelle réclame</h4>
                            </div>
                            <a href="{{ route('admin.reclames.create') }}"
                            class="px-3 py-1 border border-indigo-600 text-sm text-indigo-600 font-medium rounded hover:bg-indigo-50 transition">
                                Ajouter
                            </a>
                        </div>
                        <p class="text-sm text-gray-600">
                            Ajouter une publicité avec image, lien et titre personnalisés.
                        </p>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
    
</x-app-layout>