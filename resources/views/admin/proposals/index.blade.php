@extends('admin.admin')

@section('title', 'Liste des propositions')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
  
            <div class="flex justify-end items-center mb-3">
                <a href="{{ route('admin.proposals.create') }}"
                   class="inline-block px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded shadow">
                   Créer une proposition
                </a>
            </div>

           {{-- Filtrer les propositions par statut --}}
            <div class="mb-3">
                <form method="GET" action="{{ route('admin.proposals.index') }}" class="inline-flex items-center gap-3">
                    <label for="status" class="text-sm font-medium text-gray-700">
                        Filtrer par statut :
                    </label>

                    <select name="status" id="status"
                        onchange="this.form.submit()"
                        class="px-3 py-1 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out bg-white">
                        <option value=""> Tous </option>
                        <option value="en attente" {{ request('status') === 'en attente' ? 'selected' : '' }}>En attente</option>
                        <option value="accepté" {{ request('status') === 'accepté' ? 'selected' : '' }}>Accepté</option>
                        <option value="refusé" {{ request('status') === 'refusé' ? 'selected' : '' }}>Refusé</option>
                    </select>
                </form>
            </div>

        
            {{-- Afficher les propositions de la plateforme + composant blade --}}
            <div class="max-w-7xl mx-auto py-8">
                @if($proposals->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($proposals as $proposal)
                                <x-proposals.proposal-card-detailed :proposal="$proposal" />
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600">Aucune proposition pour le moment.</p>
                    @endif
                </div>

            {{-- Pour paginer --}}
            <div class="mt-6">
                {{ $proposals->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
