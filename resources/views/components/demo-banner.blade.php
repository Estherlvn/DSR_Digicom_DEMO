{{-- Bandeau "Mode démo" fixé en bas de l'écran (affiché seulement si DEMO_MODE=true) --}}
@if (config('demo.enabled'))
    {{-- Espace réservé pour que le bandeau ne masque pas le bas de la page --}}
    <div class="h-16 sm:h-11" aria-hidden="true"></div>

    <div class="fixed inset-x-0 bottom-0 z-[60]">
        {{-- Message temporaire quand une action est bloquée --}}
        @if (session('demo_simulated'))
            <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 8000)" x-show="open" x-transition
                 class="mx-auto mb-2 w-fit max-w-[90%] rounded-md bg-emerald-700 px-4 py-2 text-center text-sm text-white shadow-lg"
                 role="status">
                ✅ Réponse simulée : elle n'est visible que par vous et disparaîtra à la fin de votre visite.
            </div>
        @endif

        @if (session('demo_blocked'))
            <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 5000)" x-show="open" x-transition
                 class="mx-auto mb-2 w-fit max-w-[90%] rounded-md bg-gray-900 px-4 py-2 text-center text-sm text-white shadow-lg"
                 role="status">
                🔒 Action désactivée en mode démo : les données ne peuvent pas être modifiées.
            </div>
        @endif

        <div class="bg-amber-400 px-4 py-2 text-center text-sm text-amber-950 shadow-[0_-2px_8px_rgba(0,0,0,0.15)]" role="note">
            <strong class="font-semibold">Mode démo</strong>
            · Données fictives en lecture seule : rien n'est enregistré.
            Vous pouvez tout de même répondre aux propositions, la réponse est simulée.
        </div>
    </div>
@endif
