@php
    // Valeurs par défaut si les variables ne sont pas passées à l'include
    $label ??= null;
    $type ??= 'text';
    $class ??= '';
    $name ??= '';
    $value ??= '';
    $help ??= null;
@endphp

<div class="flex flex-col space-y-1 {{ $class }}">
    @if ($label)
        <label for="{{ $name }}" class="text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            rows="4"
            class="rounded-md border border-slate-400 shadow-sm focus:border-black focus:ring-1 focus:ring-black
                   @error($name) border-red-500 @enderror"
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            class="rounded-md border border-slate-400 shadow-sm focus:border-black focus:ring-1 focus:ring-black
                   @error($name) border-red-500 @enderror"
        >
    @endif

    @if (!empty($help))
        <p class="text-sm text-gray-500">{{ $help }}</p>
    @endif

    {{-- Message d’erreur --}}
    @error($name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>
