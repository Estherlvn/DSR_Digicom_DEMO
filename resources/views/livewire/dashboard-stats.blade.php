<div class="space-y-8">

    {{-- Section Statistiques générales --}}
    <div class="bg-white border border-indigo-200 shadow-sm rounded p-6">
        <div class="flex items-center gap-2 mb-4">
            <x-simpleline-graph class="w-5 h-5 text-indigo-600" />
            <h3 class="text-lg font-semibold text-gray-800">Statistiques générales</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-sm text-gray-500">Projets</div>
                <div class="text-3xl font-bold text-gray-800">{{ $projectCount }}</div>
            </div>
            <div class="text-center">
                <div class="text-sm text-gray-500">Clients</div>
                <div class="text-3xl font-bold text-gray-800">{{ $clientCount }}</div>
            </div>
            <div class="text-center">
                <div class="text-sm text-gray-500">Candidats</div>
                <div class="text-3xl font-bold text-gray-800">{{ $candidateCount }}</div>
            </div>
        </div>
    </div>

    {{-- Section Propositions --}}
    <div class="bg-white border border-indigo-200 shadow-sm rounded p-6">
        <div class="flex items-center gap-2 mb-4">
            <x-simpleline-docs class="w-5 h-5 text-indigo-600" />
            <h3 class="text-lg font-semibold text-gray-800">Propositions</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-sm text-gray-500">En attente</div>
                <div class="text-3xl font-bold text-yellow-600">{{ $pendingProposals }}</div>
            </div>
            <div class="text-center">
                <div class="text-sm text-gray-500">Acceptées</div>
                <div class="text-3xl font-bold text-green-600">{{ $acceptedProposals }}</div>
            </div>
            <div class="text-center">
                <div class="text-sm text-gray-500">Refusées</div>
                <div class="text-3xl font-bold text-red-600">{{ $refusedProposals }}</div>
            </div>
            <div class="text-center">
                <div class="text-sm text-gray-500">Total</div>
                <div class="text-3xl font-bold text-gray-800">{{ $totalProposals }}</div>
            </div>
        </div>
    </div>

</div>
