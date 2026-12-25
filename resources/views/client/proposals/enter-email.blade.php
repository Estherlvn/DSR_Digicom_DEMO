@extends('client.client')

@section('title', 'Accès à la proposition')

<div class="min-h-screen flex flex-col">
    {{-- NAVBAR --}}
    <nav class="fixed top-0 z-50 bg-white/60 backdrop-blur-sm w-full">
        <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-6">
        </div>
    </nav>
    
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="mt-8 bg-white shadow rounded p-6 border border-slate-400">
                <p class="text-md text-gray-600 py-4">
                    Pour accéder à la proposition, veuillez saisir votre adresse e-mail.
                </p>

                <form method="POST" action="{{ route('client.proposals.validate-email', $proposalToken) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="visit_email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
                        <input type="email" name="visit_email" id="visit_email" required
                               @if (config('demo.enabled')) value="visiteur@demo.test" readonly @endif
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 read-only:bg-gray-100 read-only:text-gray-500">
                        @if (config('demo.enabled'))
                            <p class="mt-1 text-xs text-gray-500">En mode démo, une adresse fictive est utilisée et rien n'est enregistré.</p>
                        @endif
                        @error('visit_email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded hover:bg-indigo-700 transition">
                            Accéder à la proposition
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<x-demo-banner />
