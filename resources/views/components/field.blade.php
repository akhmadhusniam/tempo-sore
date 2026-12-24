@props(['name', 'label', 'type' => 'text', 'value' => null, 'id' => $name, 'hint' => null])
<div>
    <label for="{{ $id }}" class="mb-1.5 block font-medium">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if (! in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endif
        @if ($errors->has($name) || $hint) aria-describedby="{{ $id }}-info" @endif
        @error($name) aria-invalid="true" @enderror
        {{ $attributes->merge(['required' => true])->class(['input', 'border-bad' => $errors->has($name)]) }}>
    @if ($errors->has($name))
        <p id="{{ $id }}-info" class="mt-1.5 text-sm text-bad">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p id="{{ $id }}-info" class="mt-1.5 text-sm text-muted">{{ $hint }}</p>
    @endif
</div>
