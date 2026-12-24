@props(['title'])
<details class="group">
    <summary class="flex min-h-12 list-none items-center justify-between font-medium">{{ $title }} <x-icon name="chevron" class="transition-transform group-open:rotate-180" /></summary>
    <div class="pb-5">{{ $slot }}</div>
</details>
