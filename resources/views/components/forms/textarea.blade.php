@props([
    'name',
    'label',
    'placeholder' => '',
    'value' => '',
])

<div class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-medium text-zinc-700">{{ $label }}</label>
    
    <textarea 
        id="{{ $name }}" 
        name="{{ $name }}" 
        rows="5" 
        placeholder="{{ $placeholder }}"
        @class([
            'w-full rounded-lg border px-4 py-2.5 focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-500/30' => $errors->has($name),
            'border-zinc-300 focus:border-indigo-500 focus:ring-indigo-500/30' => ! $errors->has($name),
        ])
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
