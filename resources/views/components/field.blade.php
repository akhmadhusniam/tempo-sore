@props(['name', 'label', 'type' => 'text'])
<div>
    <label for="{{ $name }}" class="mb-1 block font-medium">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
        @if ($type !== 'password') value="{{ old($name) }}" @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->class('w-full rounded border border-stone-400 bg-white px-3 py-2') }}>
    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
