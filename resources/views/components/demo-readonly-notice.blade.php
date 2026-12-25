{{-- Mode démo : rappel au-dessus des formulaires de création / modification --}}
@if (config('demo.enabled'))
    <div class="mb-6 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        🔒 Mode démo : ce formulaire est présenté pour montrer son fonctionnement, mais il ne peut pas être rempli ni envoyé.
    </div>
@endif
