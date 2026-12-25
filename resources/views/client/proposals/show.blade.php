@extends('client.client')

@section('title', 'Détail de la proposition')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:flex-row lg:px-8">
            <div class="min-w-0 flex-1">
                <x-proposals.proposal-card-client-detail :proposal="$proposal" />
            </div>

            {{-- Colonne des réclames --}}
            <aside class="lg:w-80 lg:shrink-0">
                <x-reclames />
            </aside>
        </div>
    </div>
    

</x-app-layout>
