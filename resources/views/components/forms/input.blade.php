@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'value' => '',
])

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-medium text-zinc-700">
        {{ $label }}
        @if ($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class([
            'w-full rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name), // Retorna apenas True or False
            'border-zinc-300 focus:border-indigo-500 focus:ring-indigo-500/30' => ! $errors->has($name),
        ]) }}
    >
    
    {{-- Condicional --}}
    @error($name) 
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
