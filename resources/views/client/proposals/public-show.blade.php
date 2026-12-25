@extends('client.client')

@section('title', 'Détail de la proposition')

<div class="min-h-screen flex flex-col">
    {{-- NAVBAR --}}
    <nav class="fixed top-0 z-50 bg-white/60 backdrop-blur-sm w-full">
        <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-3">
            <span class="text-lg font-medium text-black-900 hover:text-slate-600 transition">
                {{ $client->name }}
            </span>
            <a href="{{ route('login') }}"
               class="px-2 text-sm font-medium text-slate-800 bg-white border border-slate-800 hover:text-slate-600 transition">
                Se connecter
            </a>
        </div>
    </nav>

    <div class="flex flex-1">
        {{-- Bloc gauche --}}
        <div class="flex-1 bg-gradient-custom">
            {{-- Bannière client--}}
            <div class="w-full h-[192px] sm:h-[220px] lg:h-[240px]">
                <img
                    src="{{ $client->banner_url }}"
                    alt="Bannière du client"
                    width="1466"
                    height="192"
                    {{-- loading="eager" --}}
                    class="w-full h-full object-cover">
            </div>
            

            {{-- Contenu principal --}}
            <div class="max-w-3xl mx-auto mt-8">
                <x-proposals.public-proposal :proposal="$proposal" :token="$proposalToken" />

                <div class="mt-8 flex">
                    <x-public.contact-card />
                </div>
            </div>
        </div>

        {{-- Bloc droit --}}
        <aside class="w-96 p-8 bg-white border-l border-slate-300 shadow-sm">
            <x-reclames class="mt-24 space-y-8" />
        </aside>
    </div>
</div>

<x-demo-banner />
