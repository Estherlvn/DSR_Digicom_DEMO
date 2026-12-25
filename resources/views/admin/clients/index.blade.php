@extends('admin.admin')

@section('title', 'Liste des clients')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>


    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-end items-center mb-6">
            <a href="{{ route('admin.clients.create') }}"
               class="inline-block px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded shadow">
                Ajouter un client
            </a>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($clients as $client)
                <a href="{{ route('admin.clients.show', $client) }}"
                   class="block overflow-hidden bg-white border border-slate-200 rounded-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition transform duration-200">

                    {{-- Bannière du client --}}
                    <x-client-banner :client="$client" class="h-20" />

                    {{-- Coordonnées du client --}}
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">{{ $client->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $client->email }}</p>
                    </div>

                    {{-- Coordonnées du contact --}}
                    {{-- <div class="border-t border-gray-100 pt-4 space-y-1 text-[15px] text-gray-700">
                        <p><span class="font-medium text-gray-600">Contact :</span> {{ $client->contactName }}</p>
                        <p><span class="font-medium text-gray-600">Email contact :</span> {{ $client->contactEmail }}</p>
                    </div> --}}
                </a>
            @empty
                <p class="text-gray-500 italic">Aucun client trouvé.</p>
            @endforelse
        </div>
        
        


</div>
</div>
</x-app-layout>