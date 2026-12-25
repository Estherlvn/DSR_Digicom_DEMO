@extends('admin.admin')

@section('title', 'Tous les projets')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-end items-center mb-6">
                <a href="{{ route('admin.projects.create') }}"
                   class="inline-block px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded shadow">
                    Ajouter un projet
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($projects as $project)
                    <div class="block overflow-hidden bg-white border border-slate-300 rounded-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition transform duration-200">
                        <a href="{{ route('admin.projects.show', $project) }}" class="block h-full">
                            {{-- Bannière du client du projet --}}
                            <x-client-banner :client="$project->client" class="h-16" />

                            <div class="p-6">
                                <h2 class="text-xl font-bold mb-2">{{ $project->projectName }}</h2>

                                <p class="text-sm text-gray-600 mb-1">
                                    <span class="font-medium">Client :</span> {{ $project->client?->name ?? 'Non assigné' }}
                                </p>

                                <p class="text-sm text-gray-600 mb-1">
                                    <span class="font-medium">Date :</span> {{ $project->projectDate->format('d/m/Y') }}
                                </p>

                                <span class="inline-block px-3 py-1 text-xs rounded-full mt-2
                                    {{ $project->projectStatus ? 'bg-green-100 border border-green-600 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $project->projectStatus ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                        </a>

                    </div>
                @empty
                    <p>Aucun projet trouvé.</p>
                @endforelse
            </div>

            <div class="m-10 flex justify-end">
                {{ $projects->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
