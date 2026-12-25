@extends('admin.admin')

@section('title', 'Liste des candidats')

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">@yield('title')</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">


            <div class="flex justify-end items-center mb-6">
                <a href="{{ route('admin.candidates.create') }}"
                   class="inline-block px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded shadow">
                   Ajouter un candidat
                </a>
            </div>

            @if($candidates->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($candidates as $candidate)
                    <a href="{{ route('admin.candidates.show', $candidate) }}"
                       class="bg-white border border-slate-500 rounded shadow-sm p-5 flex flex-col justify-between hover:shadow-md hover:scale-[1.02] transition transform duration-200 cursor-pointer">
        
                        {{-- Header --}}
                        <div class="mb-3 space-y-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $candidate->profileName }}</h3>
                            <p class="text-sm text-gray-500">{{ $candidate->profileLocation }}</p>
                        </div>
        
                        {{-- Contenu --}}
                        <div class="text-gray-700 space-y-1 flex-1">
                            <p><span class="font-medium text-l text-indigo-800">{{ $candidate->expertise }}</span></p>
                            <p>{{ $candidate->skill }}</p>
                            <p>TJM: {{ $candidate->TJM }}</p>
                            
                        </div>
        
                        {{-- Footer --}}
                        <p class="mt-5">
                            📆  
                            @if ($candidate->is_available)
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-semibold">
                                    Disponible
                                </span>
                            @elseif($candidate->availability)
                                <span class="text-gray-600 text-sm">Dispo le {{ \Carbon\Carbon::parse($candidate->availability)->format('d/m/Y') }}</span>
                            @else
                                <span class="text-gray-400 italic">Non renseigné</span>
                            @endif
                        </p>
        
                    </a>
                @endforeach
            </div>
        
            <div class="mt-8">
                {{ $candidates->links() }}
            </div>
        @else
            <p class="text-gray-600">Aucun candidat enregistré pour le moment.</p>
        @endif
        
        
                
            </div>
        </div>
    </div>

</x-app-layout>
