<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Mode démo : profil consultable mais non modifiable --}}
            @if (config('demo.enabled'))
                <div class="rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    🔒 En mode démo, le profil est consultable mais ne peut pas être modifié.
                </div>
            @endif

            {{-- En démo, <fieldset disabled> désactive tous les champs et boutons des formulaires --}}
            <fieldset @disabled(config('demo.enabled'))
                class="space-y-6 [&:disabled_input]:bg-gray-100 [&:disabled_input]:text-gray-500 [&:disabled_button]:cursor-not-allowed [&:disabled_button]:opacity-50">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </fieldset>
            
            {{-- Supprimer le compte --}}
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>
