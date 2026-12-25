{{-- Alerte dismissible --}}
<div x-data="{ show: true }" x-show="show" x-transition
     class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 px-4 py-3 text-sm relative">
    
    <div>
        ⚠️ Vous consultez cette proposition sans être connecté.
        <br class="sm:hidden">
        <a href="{{ route('login') }}" class="underline font-semibold hover:text-yellow-900">
            Connectez-vous
        </a>
        pour accéder à l'historique de vos propositions.
    </div>

    <button @click="show = false" class="absolute top-2 right-3 text-yellow-600 hover:text-yellow-900">
        &times;
    </button>
</div> 