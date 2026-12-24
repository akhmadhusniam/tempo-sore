@if ($errors->any())
    <div role="alert" class="mb-6 border-l-4 border-red-700 bg-red-50 px-4 py-3 text-red-900">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
