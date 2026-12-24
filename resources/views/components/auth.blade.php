@props(['title', 'time' => '16.15', 'note' => 'Pemanasan dulu'])
<x-layout :$title :heading="false">
    <div class="grid min-h-[calc(100vh-4rem)] lg:grid-cols-2">
        <div class="flex items-center px-4 py-14 sm:px-8 lg:justify-end lg:pr-20">
            <div class="mx-auto w-full max-w-sm lg:mr-0 xl:mr-16">
                <h1 class="mb-8 text-5xl">{{ $title }}</h1>
                {{ $slot }}
            </div>
        </div>
        <div class="relative hidden overflow-hidden bg-court-deep text-white lg:block" aria-hidden="true">
            <svg viewBox="0 0 700 800" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 size-full"><g transform="translate(120 560) rotate(-52) scale(.92)"><x-court /></g><x-ball x="430" y="330" r="24" /></svg>
            <p class="absolute bottom-10 left-10"><span class="clock block text-8xl">{{ $time }}</span><span class="text-lg">{{ $note }}</span></p>
        </div>
    </div>
</x-layout>
