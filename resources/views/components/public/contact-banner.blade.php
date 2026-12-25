{{-- Contact commercial (fictif, voir config/digicom.php) --}}
@php($contact = config('digicom.contact'))

<div class="bg-white border border-slate-300 rounded px-4 py-2 flex justify-between items-center shadow-sm text-sm text-gray-800">
    <div class="flex items-center gap-2">
        <span class="font-semibold">{{ $contact['name'] }}</span>
        <span class="text-gray-600">– {{ $contact['role'] }}</span>
    </div>
    <div class="flex items-center gap-1 text-gray-600 ml-4"> <!-- Ajout de ml-4 pour créer un espace -->
        <!-- Icône téléphone -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3l2 5-2 1a16 16 0 006 6l1-2 5 2v3a2 2 0 01-2 2h-1c-8.284 0-15-6.716-15-15V5z" />
        </svg>
        <span>{{ $contact['phones'] }}</span>
    </div>
</div>
