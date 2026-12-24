@props(['search', 'placeholder', 'keep' => []])
<form method="GET" role="search" class="mb-5 flex max-w-md gap-2">
    @foreach (array_filter($keep) as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    <input name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="{{ $placeholder }}" aria-label="Cari: {{ $placeholder }}" class="input">
    <button class="btn btn-line" aria-label="Cari"><x-icon name="search" /></button>
</form>
