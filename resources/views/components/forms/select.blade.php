@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => 'Selecione uma opção',
    'selected' => null, // Vai vim do banco de dados caso for um form de update
    'required' => false,
    'optionValue' => 'id',
    'optionLabel' => 'name',
])

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-medium text-zinc-700">
        {{ $label }}
        @if ($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <select 
        id="{{ $name }}" 
        name="{{ $name }}" 
        {{ $attributes->class([
            'w-full rounded-lg border bg-white px-4 py-2.5 focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name),
            'border-zinc-300 focus:border-indigo-500 focus:ring-indigo-500/30' => ! $errors->has($name),
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $option)
            <option 
                value="{{ data_get($option, $optionValue) }}" 
                @selected(old($name, $selected) == data_get($option, $optionValue))
            >
                {{ data_get($option, $optionLabel) }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- O 'data_get' serve para buscar dados em uma coleção, passando a coleção e o nome do atributo/chave
ex: {{ data_get($usuarios, 'nome') }} --}}