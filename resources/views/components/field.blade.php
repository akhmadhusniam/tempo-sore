@props(['name', 'label', 'type' => 'text', 'value' => null, 'id' => $name])
<div>
    <label for="{{ $id }}" class="mb-1 block font-medium">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if (! in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        {{ $attributes->merge(['required' => true])->class('input') }}>
    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
