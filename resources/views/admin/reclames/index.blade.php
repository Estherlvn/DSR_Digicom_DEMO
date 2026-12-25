@extends('admin.admin')

@section('title', 'Liste des réclames')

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
                <a href="{{ route('admin.reclames.create') }}"
                   class="inline-block px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow">
                   Ajouter une réclame
                </a>
            </div>

            @if($reclames->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($reclames as $reclame)
                        <a href="{{ route('admin.reclames.show', $reclame) }}"
                           class="bg-white border border-slate-300 rounded shadow-sm p-4 flex flex-col justify-between hover:shadow-md hover:scale-[1.02] transition transform duration-200 cursor-pointer">

                            {{-- Image --}}
                            @if ($reclame->image)
                                <img src="{{ asset('storage/' . $reclame->image) }}"
                                     alt="Image d'illustration de la réclame"
                                     class="w-full h-32 object-cover rounded mb-3">
                            @endif

                            {{-- Tag --}}
                            <div class="space-y-1">
                                @if($reclame->tag)
                                    <div class="inline-block bg-orange-500 text-white text-xs px-2 py-1 rounded font-semibold">
                                        {{ $reclame->tag }}
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $reclames->links() }}
                </div>
            @else
                <p class="text-gray-600">Aucune réclame enregistrée pour le moment.</p>
            @endif

        </div>
    </div>
</x-app-layout>
