@extends('admin.admin')

@section('title', $reclame->exists ? 'Modifier la réclame' : 'Créer une réclame')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $reclame->exists ? 'Réclame : ' . $reclame->tag : 'Nouvelle réclame' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Bouton retour --}}
            <div class="mb-6">
                <a href="{{ route('admin.reclames.index') }}"
                   class="px-4 py-2 rounded text-sm bg-white border border-slate-500 text-gray-700 hover:bg-gray-100 transition shadow-sm">
                    Retour aux réclames
                </a>
            </div>

            {{-- Formulaire --}}
            <div class="bg-white shadow rounded p-8 border border-slate-400 space-y-6 text-[15px] text-gray-800">

                <x-demo-readonly-notice />
                <form method="POST"
                      action="{{ $reclame->exists ? route('admin.reclames.update', $reclame) : route('admin.reclames.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="min-w-0 space-y-6">

                    @csrf
                    @method($reclame->exists ? 'PUT' : 'POST')

                    {{-- URL --}}
                    <div>
                        <label for="url" class="block text-sm font-medium text-gray-700">Lien externe</label>
                        <input type="url" name="url" id="url"
                               value="{{ old('url', $reclame->url) }}"
                               class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                        @error('url') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Tag --}}
                    <div>
                        <label for="tag" class="block text-sm font-medium text-gray-700">Bandeau</label>
                        <input type="text" name="tag" id="tag"
                               value="{{ old('tag', $reclame->tag) }}"
                               class="mt-1 block w-full rounded-md border-slate-300 shadow-sm">
                        @error('tag') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Image --}}
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700">Image</label>

                        @if ($reclame->exists && $reclame->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $reclame->image) }}" alt="Image illustration du client"
                                     class="h-32 object-cover rounded shadow">
                            </div>
                        @endif

                        <input type="file" name="image" id="image"
                               class="mt-1 block w-full text-sm text-gray-700 file:bg-blue-50 file:border file:border-slate-300 file:rounded file:px-4 file:py-1 file:mr-3 file:text-blue-700 hover:file:bg-blue-100">
                        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Boutons --}}
                    <div class="pt-6 flex justify-end gap-2 border-t border-slate-200 mt-6">
                        <a href="{{ route('admin.reclames.index') }}"
                           class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                            Annuler
                        </a>
                        <button type="submit"
                                class="rounded-md border border-blue-600 bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 transition">
                            {{ $reclame->exists ? 'Mettre à jour' : 'Créer' }}
                        </button>
                    </div>
                </fieldset>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
