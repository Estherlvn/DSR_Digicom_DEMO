@php
    $label ??= null;
    $name ??= '';
    $value ??= '';
    $options ??= collect(); // collection ou tableau associatif
    $optionValueField ??= 'id';
    $optionLabelField ??= 'name';
    $class ??= '';
@endphp

<div class="flex flex-col space-y-1 {{ $class }}">
    @if ($label)
        <label for="{{ $name }}" class="text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <select 
        name="{{ $name }}" 
        id="{{ $name }}" 
        class="rounded-md border border-slate-400 shadow-sm focus:border-black focus:ring-1 focus:ring-black
               @error($name) border-red-500 @enderror"
    >
        <option value="">-- Sélectionner --</option>

        @foreach ($options as $key => $option)
            @php
                // Si $option est un objet ou tableau, on utilise les champs personnalisés
                $optionValue = is_object($option) || is_array($option)
                    ? $option[$optionValueField] ?? ''
                    : $key;

                $optionLabel = is_object($option) || is_array($option)
                    ? $option[$optionLabelField] ?? ''
                    : $option;
            @endphp

            <option value="{{ $optionValue }}"
                {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>
