@php($row = 'flex min-h-10 w-full items-center rounded-lg px-3 text-left transition-colors hover:bg-mist')
@can('admin')
    <a href="{{ route('admin.dashboard') }}" class="{{ $row }}">Admin</a>
@endcan
<a href="{{ route('orders.index') }}" class="{{ $row }}">Pesanan</a>
<a href="{{ route('addresses.index') }}" class="{{ $row }}">Alamat</a>
<a href="{{ route('account') }}" class="{{ $row }}">Akun</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="{{ $row }}">Keluar</button>
</form>
