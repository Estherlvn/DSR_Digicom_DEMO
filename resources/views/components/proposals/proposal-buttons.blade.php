@props(['proposal', 'token'])

{{-- Boutons de propositions: accepter/refuser : prise de rdv ou envoi d'un feedback --}}
@if ($proposal->proposalStatus === 'en attente')
        {{-- bloc x-data pour gérer l'affichage des 2 modales --}}
        <div x-data="{ showFeedbackModal: false, showAppointmentModal: false }">

            <div class="flex justify-center gap-10 mt-4">
                {{-- Bouton Refuser (ouvre la modale Feedback) --}}
                <button type="button"
                    @click="showFeedbackModal = true"
                    class="min-w-[120px] px-6 py-3 bg-red-100 border border-red-400
                    text-red-700 text-sm font-medium rounded-md hover:bg-red-200 transition">
                    Décliner
                </button>

                {{-- Bouton Accepter (ouvre la modale Rendez-vous) --}}
                <button type="button"
                    @click="showAppointmentModal = true"
                    class="min-w-[120px] px-6 py-3 bg-green-100 border border-green-600
                    text-green-800 text-sm font-medium rounded-md hover:bg-green-200 transition">
                    Poursuivre
                </button>
            </div>

            {{-- Modale Feedback (Refus) --}}
            <div x-show="showFeedbackModal" x-transition
                class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4"
                @click.self="showFeedbackModal = false">
                <div class="bg-white rounded-lg p-6 shadow-lg w-full max-w-xl relative">
                    <button @click="showFeedbackModal = false"
                        class="absolute top-2 right-3 text-gray-500
                        hover:text-red-600 text-xl font-bold">&times;</button>

                    {{-- Formulaire de refus (version publique) --}}
                    <form method="POST" action="{{ route('client.proposals.refuse', $token) }}"
                        class="space-y-4">
                        @csrf

                        {{-- Date du feedback (préremplie) --}}
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800 mb-4">Feedback</h1>
                            <p class="mb-12">Merci de bien vouloir nous préciser la raison de votre refus</p>
                        </div>

                        {{-- Raison du refus --}}
                        <div>
                            <label for="feedbackChoice"
                            class="block text-sm font-medium text-gray-700">Raison du refus</label>
                            <select name="feedbackChoice" id="feedbackChoice"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                focus:ring-indigo-500 focus:border-indigo-500">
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

                        <div class="flex justify-end gap-3">
                            <button type="button" @click="showFeedbackModal = false"
                                    class="px-4 py-2 bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Confirmer le refus
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modale Rendez-vous (Acceptation) --}}
            <div x-show="showAppointmentModal" x-transition
                class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4"
                @click.self="showAppointmentModal = false">
                <div class="bg-white rounded-lg p-6 shadow-lg w-full max-w-xl relative">
                    <button @click="showAppointmentModal = false"
                            class="absolute top-2 right-3 text-gray-500 hover:text-red-600 text-xl font-bold">&times;</button>

                    {{-- Formulaire d'acceptation (version publique) --}}
                    <form method="POST" action="{{ route('client.proposals.accept', $token) }}"
                        class="space-y-4">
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
                                class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                            @error('appointment')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" @click="showAppointmentModal = false"
                                    class="px-4 py-2 bg-gray-100 text-gray-600 rounded hover:bg-gray-200">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Confirmer le rendez-vous
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    @else
        {{-- Proposition déjà traitée --}}
        <p class="text-center mt-6 text-sm text-gray-500 italic">
            Vous avez déjà {{ $proposal->proposalStatus === 'accepté' ? 'accepté' : 'refusé' }} cette proposition.
        </p>

        {{-- Feedback éventuel --}}
        @if ($proposal->proposalStatus === 'refusé' && $proposal->feedback)
            <div class="mt-4 border border-red-200 bg-red-50 rounded-lg p-4">
                <p class="text-sm text-red-700">
                    <span class="font-semibold">Raison du refus :</span>
                    {{ $proposal->feedback->readableChoice }}
                </p>
                @if ($proposal->feedback->comment)
                    <p class="text-sm text-red-700 mt-1">
                        <span class="font-semibold">Commentaire :</span>
                        {{ $proposal->feedback->comment }}
                    </p>
                @endif
            </div>
        @endif
    @endif