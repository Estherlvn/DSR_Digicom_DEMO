@extends('admin.admin')

@section('title', $client->exists ? 'Modifier un client' : 'Ajouter un client')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mt-3 mb-6">
                <a href="{{ route('admin.clients.index') }}"
                   class="text-sm text-blue-600 hover:underline">
                    Retour à la liste des clients
                </a>
            </div>

            <div class="bg-white shadow rounded p-6 max-w-3xl">
                <x-demo-readonly-notice />
                <form class="space-y-6"
                action="{{ route($client->exists ? 'admin.clients.update' : 'admin.clients.store', $client) }}"
                method="POST"
                enctype="multipart/form-data">
                    {{-- Mode démo : tous les champs et boutons du formulaire sont désactivés --}}
                    <fieldset @disabled(config('demo.enabled')) class="min-w-0 space-y-6">
          
                    
                    @csrf
                    @method($client->exists ? 'PUT' : 'POST')

                    {{-- Champ : Nom --}}
                    @include('shared.input', [
                        'label' => 'Nom de l\'entreprise',
                        'name' => 'name',
                        'value' => old('name', $client->name)
                    ])

                    {{-- Champ : Email --}}
                    @include('shared.input', [
                        'label' => 'Email',
                        'type' => 'email',
                        'name' => 'email',
                        'value' => old('email', $client->email)
                    ])
                
                    {{-- Champ : Nom du Contact --}}
                    @include('shared.input', [
                        'label' => 'Nom du contact',
                        'name' => 'contactName',
                        'value' => old('contactName', $client->contactName ?? '')
                    ])
                    
                    {{-- Champ : Email du Contact --}}
                    @include('shared.input', [
                        'label' => 'Email du contact',
                        'name' => 'contactEmail',
                        'value' => old('contactEmail', $client->contactEmail ?? '')
                    ])

                    {{-- Affichage de la bannière actuelle (s'il y en a une) --}}
                    @if($client->banner)
                    <div class="mb-3">
                        <p class="mb-1">Bannière actuelle :</p>
                        <img src="{{ asset('storage/' . $client->banner) }}" alt="Bannière actuelle du client" style="max-height: 150px; border-radius: 8px;">
                    </div>
                    @endif

                    {{-- Champ : Bannière --}}
                    @include('shared.input', [
                    'label' => 'Changer la bannière',
                    'type' => 'file',
                    'name' => 'banner'
                    ])

                
                    {{-- Champ : Mot de passe --}}
                    @include('shared.input', [
                        'label' => 'Mot de passe',
                        'type' => 'password',
                        'name' => 'password',
                        'value' => '',
                        'help' => $client->exists ? 'Laisser vide pour conserver le mot de passe actuel.' : null
                    ])

                    {{-- Champ : Confirmation du mot de passe --}}
                    @include('shared.input', [
                        'label' => 'Confirmation du mot de passe',
                        'type' => 'password',
                        'name' => 'password_confirmation',
                        'value' => ''
                    ])

                    {{-- Champ caché : rôle --}}
                    <input type="hidden" name="role" value="client">

                    {{-- Bouton de soumission --}}
                    <div>
                        <button type="submit"
                                class="inline-block px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                            {{ $client->exists ? 'Modifier' : 'Créer' }}
                        </button>
                    </div>

                </fieldset>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
