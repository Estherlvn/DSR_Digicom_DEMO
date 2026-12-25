{{-- Contact commercial (fictif, voir config/digicom.php) --}}
@php($contact = config('digicom.contact'))

<div class="text-gray-800">
    <h2 class="font-semibold text-lg mb-3">Une question ?</h2>


    <div class="bg-white border border-slate-300 shadow-sm rounded px-8 py-4">
            <!-- Ligne 1 : nom -->
            <div class="col-span-2">
                <p class="text font-semibold">{{ $contact['name'] }}</p>
            </div>

    <div class="px-8 py-2 grid grid-cols-2 gap-y-1">

        <!-- Ligne 2 : poste + mail -->
        <div>
            <p class="text-sm">{{ $contact['role'] }}</p>
        </div>
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <a href="mailto:{{ $contact['email'] }}" class="text-sm text-gray-700">{{ $contact['email'] }}</a>
        </div>

        <!-- Ligne 3 : entreprise + téléphone -->
        <div>
            <p class="text-sm">{{ $contact['company'] }}</p>
        </div>
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3l2 5-2 1a16 16 0 006 6l1-2 5 2v3a2 2 0 01-2 2h-1c-8.284 0-15-6.716-15-15V5z" />
            </svg>
            <p class="text-sm text-gray-700">{{ $contact['phones'] }}</p>
        </div>
    </div>
</div>
</div>