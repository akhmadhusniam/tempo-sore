@if ($errors->any())
    <div role="alert" class="mb-6 rounded-lg bg-[#fdecea] px-4 py-3 text-bad">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
