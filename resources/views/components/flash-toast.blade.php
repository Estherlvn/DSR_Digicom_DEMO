{{-- Message d'information temporaire (session 'info'), affiché en haut de l'écran --}}
@if (session('info'))
    <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 6000)" x-show="open" x-transition
         class="fixed inset-x-0 top-20 z-[60] mx-auto w-fit max-w-[90%] rounded-md bg-gray-900 px-4 py-2 text-center text-sm text-white shadow-lg"
         role="status">
        ℹ️ {{ session('info') }}
    </div>
@endif
