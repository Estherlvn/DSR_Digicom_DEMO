@extends('admin.admin')

@section('title', 'Fiche réclame')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Réclame{{ $reclame->tag ? ' : ' . $reclame->tag : '' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Bouton retour --}}
            <div class="mb-6">
                <a href="{{ route('admin.reclames.index') }}"
                   class="px-4 py-2 rounded-md text-sm bg-white border border-slate-300 text-gray-700 hover:bg-gray-100 transition shadow-sm">
                    Retour à la liste des réclames
                </a>
            </div>

            {{-- Fiche réclame --}}
            <div class="bg-white shadow rounded p-8 border border-slate-200 space-y-6 text-[15px] text-gray-800">

                <h2 class="text-xl font-semibold text-indigo-800 border-b border-slate-200 pb-2">Détails de la réclame</h2>
                
                  
                    <p>
                        <span class="font-medium text-gray-600">Bandeau :</span>
                        {{ $reclame->tag ?? '—' }}
                    </p>
           

                @if ($reclame->image)
                    <div>
                        <span class="font-medium text-gray-600">Image :</span>
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $reclame->image) }}"
                                 alt="Image de la réclame"
                                 class="w-full max-w-md rounded shadow border border-slate-300">
                        </div>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="pt-6 flex justify-end gap-2 border-t border-slate-200 mt-6">
                    <a href="{{ route('admin.reclames.edit', $reclame) }}"
                       class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                        Modifier
                    </a>

                    <form action="{{ route('admin.reclames.destroy', $reclame) }}" method="POST"
                          onsubmit="return confirm('Supprimer cette publicité ?')">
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
