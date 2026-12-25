<x-guest-layout>
    <div class="min-h-screen bg-cover bg-center flex items-center justify-center" style="background-image: url('/images/Digicom-Corporation.png')">
        <div class="bg-white bg-opacity-90 backdrop-blur-sm p-8 rounded-lg shadow-lg w-full max-w-md">

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
        @if ($errors->has('access'))
        <div class="mb-4 text-sm text-red-600 bg-red-100 border border-red-200 rounded p-3">
            {{ $errors->first('access') }}
        </div>
        @endif

        {{-- Accueil de la démo : connexion en un clic --}}
        @if (config('demo.enabled'))
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    Démo en accès libre
                </span>

                <h1 class="mt-4 text-2xl font-bold text-gray-900">Bienvenue chez Digicom</h1>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Notre Digital Sales Room permet de proposer des profils de consultants à nos clients.
                    Glissez-vous dans la peau de notre commercial ou dans celle d'un client de notre ESN.
                </p>

                <div class="mt-6 space-y-3">
                    {{-- Côté agence (admin) --}}
                    <form method="POST" action="{{ route('demo.login.admin') }}">
                        @csrf
                        <button type="submit" class="group flex w-full items-center gap-4 rounded-xl border border-orange-200 bg-white p-4 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-orange-400 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600 transition group-hover:bg-orange-600 group-hover:text-white">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-gray-900">Je suis commercial</span>
                                <span class="mt-0.5 block text-sm text-gray-600">Gérez vos clients et candidats, envoyez des propositions.</span>
                            </span>
                        </button>
                    </form>

                    {{-- Côté client --}}
                    <a href="{{ route('demo.clients') }}" class="group flex w-full items-center gap-4 rounded-xl border border-orange-200 bg-white p-4 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-orange-400 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600 transition group-hover:bg-orange-600 group-hover:text-white">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-gray-900">Je suis client</span>
                                <span class="mt-0.5 block text-sm text-gray-600">Découvrez les profils reçus et fixez un rendez-vous avec notre commercial.</span>
                            </span>
                        </a>
                </div>

                <p class="mt-5 text-center text-xs text-gray-500">Aucun compte nécessaire · un clic suffit</p>
            </div>
        @endif

        {{-- Formulaire classique : masqué en mode démo (connexion par les boutons ci-dessus) --}}
        @unless (config('demo.enabled'))
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mt-4 mb-8 font-medium text-lg text-gray-700">
                <h1>Connexion au compte</h1>
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            {{-- <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div> --}}

            {{-- Lien "Mot de passe oublié" --}}
            {{-- <div class="mt-4">
                @if (Route::has('password.request'))
                    <div class="mb-4">
                        <a class="underline text-sm text-gray-600 hover:text-gray-900"
                        href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    </div>
                @endif --}}

            {{-- Bouton de connexion --}}
            <div class="flex justify-center mt-12">
                <x-primary-button>
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
        @endunless
{{-- 
    <p class="mt-8 mb-5 text-sm text-center text-gray-600">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
            Créer un compte
        </a>
    </p> --}}
    
    </div>
</div>
</x-guest-layout>
