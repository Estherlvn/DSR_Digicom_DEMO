@props(['proposal'])

<form method="POST" action="{{ route('client.feedbacks.store', $proposal) }}" class="space-y-4">
    @csrf

    {{-- Date du feedback (préremplie) --}}
    <div>
        <h1 class="text-2xl font-semibold text-gray-800 mb-4">Feedback</h1>
        <p class="mb-12">Merci de bien vouloir nous préciser la raison de votre refus</p>
    </div>

    {{-- Raison du refus --}}
    <div>
        <label for="feedbackChoice" class="block text-sm font-medium text-gray-700">Raison du refus</label>
        <select name="feedbackChoice" id="feedbackChoice"
            class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled selected>-- Sélectionner une raison --</option>
            @foreach (\App\Models\Feedback::CHOICES as $value => $label)
                <option value="{{ $value }}" @selected(old('feedbackChoice') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        @error('feedbackChoice')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Commentaire --}}
    <div>
        <label for="comment" class="block text-sm font-medium text-gray-700">Commentaire</label>
        <textarea name="comment" id="comment" rows="4"
            @if (config('demo.enabled')) disabled placeholder="Commentaire désactivé en mode démo" @endif
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm disabled:bg-gray-100 disabled:text-gray-400"></textarea>
    </div>

    {{-- Bouton Envoi --}}
    <div class="flex justify-end">
        <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md">
            Envoyer
        </button>
    </div>
</form>
