{{--
    Liste des réclames (voir App\View\Components\Reclames).
    En mode démo, les cartes restent animées au survol mais ne mènent nulle part.
--}}
@if ($reclames->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'space-y-6']) }}>
        @foreach ($reclames as $reclame)
            @php($cardClass = 'group block cursor-pointer overflow-hidden rounded-sm border border-orange-300 bg-white shadow-md transition hover:shadow-lg')

            @if (config('demo.enabled'))
                <div class="{{ $cardClass }}" title="Lien désactivé en mode démo">
            @else
                <a href="{{ $reclame->url }}" target="_blank" rel="noopener" class="{{ $cardClass }}">
            @endif

                @if ($reclame->image)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $reclame->image) }}"
                             alt="Réclame Digicom{{ $reclame->tag ? ' : ' . $reclame->tag : '' }}"
                             width="370" height="160" loading="lazy"
                             class="h-40 w-full object-cover">

                        <div class="absolute bottom-0 right-0 w-1/2 rounded-tl-md bg-orange-500 py-1 text-center text-sm font-semibold text-white">
                            {{ $reclame->tag }}
                        </div>
                    </div>
                @endif

            @if (config('demo.enabled'))
                </div>
            @else
                </a>
            @endif
        @endforeach
    </div>
@endif
