{{--
    Bannière d'un client, pour l'identifier d'un coup d'œil.
    Utilisation : <x-client-banner :client="$client" class="h-16" />
--}}
@props(['client' => null])

@if ($client)
    <img src="{{ $client->banner_url }}" alt="Bannière {{ $client->name }}" loading="lazy"
         {{ $attributes->merge(['class' => 'block w-full object-cover']) }}>
@endif
