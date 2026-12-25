{{-- Mode démo : choix du client avec lequel se connecter --}}
<x-guest-layout>
    <div class="min-h-screen bg-cover bg-center px-4 py-10 sm:flex sm:items-center sm:justify-center" style="background-image: url('/images/Digicom-Corporation.png')">
        <div class="mx-auto w-full max-w-3xl rounded-lg bg-white/90 p-6 shadow-lg backdrop-blur-sm sm:p-8">

            {{-- Retour à l'accueil de la démo --}}
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 transition hover:text-gray-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                Retour
            </a>

            <h1 class="mt-4 text-2xl font-bold text-gray-900">Quel client êtes-vous&nbsp;?</h1>
            <p class="mt-2 text-sm leading-relaxed text-gray-600">
                Chaque entreprise cliente de notre ESN dispose de son propre espace pour consulter les profils proposés par notre commercial.
                Choisissez celle dont vous voulez prendre la place.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($clients as $client)
                    <form method="POST" action="{{ route('demo.login.client', $client) }}">
                        @csrf
                        <button type="submit"
                                class="group block w-full overflow-hidden rounded-xl border border-slate-200 bg-white text-left shadow-sm transition hover:-translate-y-0.5 hover:border-orange-400 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">

                            {{-- Bannière de l'entreprise --}}
                            <img src="{{ $client->banner_url }}" alt="" class="h-20 w-full object-cover">

                            <span class="block p-4">
                                <span class="block font-semibold text-gray-900">{{ $client->name }}</span>
                                @if ($client->contactName)
                                    <span class="mt-0.5 block text-sm text-gray-500">Contact : {{ $client->contactName }}</span>
                                @endif

                                <span class="mt-3 flex items-center justify-between gap-2">
                                    <span class="text-xs text-gray-600">
                                        {{ $client->proposals_reviewed_count }} {{ Str::plural('proposition', $client->proposals_reviewed_count) }}
                                        @if ($client->pending_count)
                                            · <span class="font-medium text-amber-700">{{ $client->pending_count }} en attente</span>
                                        @endif
                                    </span>
                                    <span class="text-sm font-medium text-orange-600 group-hover:text-orange-700">Entrer</span>
                                </span>
                            </span>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</x-guest-layout>
