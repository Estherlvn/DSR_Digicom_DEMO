@props(['proposal'])

<form method="POST" action="{{ route('client.proposals.appointment', $proposal) }}" class="space-y-4">
    @csrf

    {{-- Titre --}}
    <div>
        <h1 class="text-2xl font-semibold text-gray-800 mb-4">Rendez-vous avec notre commercial</h1>
        <p class="mb-12">Choisissez une date et une heure pour échanger avec notre commercial au sujet de ce profil.</p>
    </div>

    {{-- Champ Date/Heure --}}
    <div>
        <label for="appointment" class="block text-sm font-medium text-gray-700">Date et heure du rendez-vous</label>
        <input type="datetime-local" name="appointment" id="appointment"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            required>
        @error('appointment')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bouton Envoi --}}
    <div class="flex justify-end">
        <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md">
            Valider
        </button>
    </div>
</form>
