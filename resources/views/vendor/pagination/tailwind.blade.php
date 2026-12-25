{{--
    Pagination personnalisée (remplace la vue par défaut de Laravel).
    Placée dans resources/views pour que Tailwind compile bien ses classes.
    Utilisée automatiquement par tous les ->links() du site.
--}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col-reverse items-center gap-3 sm:flex-row sm:justify-between">

        {{-- Résumé : "Résultats 1 à 9 sur 10" --}}
        <p class="text-sm text-gray-600">
            @if ($paginator->firstItem())
                Résultats <span class="font-semibold text-gray-800">{{ $paginator->firstItem() }}</span>
                à <span class="font-semibold text-gray-800">{{ $paginator->lastItem() }}</span>
                sur <span class="font-semibold text-gray-800">{{ $paginator->total() }}</span>
            @else
                {{ $paginator->count() }} résultat(s)
            @endif
        </p>

        {{-- Liens de pagination --}}
        <ul class="inline-flex items-center gap-1">
            {{-- Page précédente --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 bg-white text-gray-300 cursor-not-allowed" aria-disabled="true" aria-label="Page précédente">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-9 w-9 items-center justify-center rounded-md border border-slate-300 bg-white text-gray-600 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Page précédente">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif
            </li>

            {{-- Numéros de page --}}
            @foreach ($elements as $element)
                {{-- Séparateur "..." --}}
                @if (is_string($element))
                    <li><span class="flex h-9 w-9 items-center justify-center text-sm text-gray-400">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-3 text-sm font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="flex h-9 min-w-9 items-center justify-center rounded-md border border-slate-300 bg-white px-3 text-sm text-gray-700 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Aller à la page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Page suivante --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-9 w-9 items-center justify-center rounded-md border border-slate-300 bg-white text-gray-600 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Page suivante">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 bg-white text-gray-300 cursor-not-allowed" aria-disabled="true" aria-label="Page suivante">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
