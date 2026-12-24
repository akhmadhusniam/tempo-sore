<x-admin title="Pesan">
    @if ($messages->isEmpty())
        <p class="panel text-soft">Belum ada pesan dari halaman kontak.</p>
    @else
        <ul class="divide-y divide-line rounded-xl bg-white ring-1 ring-line">
            @foreach ($messages as $message)
                <li @class(['grid gap-x-8 gap-y-4 p-5 lg:grid-cols-[16rem_1fr_auto]', 'text-muted' => $message->handled_at])>
                    <div>
                        <p class="font-medium">{{ $message->name }}</p>
                        <p class="text-sm break-all">{{ $message->email }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $message->created_at->translatedFormat('j M Y, H.i') }}</p>
                    </div>
                    <div>
                        @if ($message->order_number)
                            <p class="mb-1"><a href="{{ route('admin.orders.index', ['q' => $message->order_number]) }}" class="link">Pesanan {{ $message->order_number }}</a></p>
                        @endif
                        <p class="max-w-prose whitespace-pre-line break-words">{{ $message->body }}</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Balasan dari '.config('app.name').($message->order_number ? " ($message->order_number)" : '')) }}" class="btn btn-line btn-small">Balas</a>
                        <form method="POST" action="{{ route('admin.messages.update', $message) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-line btn-small">{{ $message->handled_at ? 'Buka lagi' : 'Tandai selesai' }}</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
        <x-pages :items="$messages" />
    @endif
</x-admin>
