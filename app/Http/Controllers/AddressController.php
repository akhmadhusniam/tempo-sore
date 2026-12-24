<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('addresses.index', ['addresses' => $request->user()->addresses()->orderByDesc('is_default')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('addresses.form', ['address' => new Address]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Address);

        // Kembali ke checkout jika pembeli datang dari sana.
        return redirect()->intended(route('addresses.index'))->with('status', 'Alamat disimpan.');
    }

    public function edit(Request $request, int $address): View
    {
        return view('addresses.form', ['address' => $request->user()->addresses()->findOrFail($address)]);
    }

    public function update(Request $request, int $address): RedirectResponse
    {
        $this->save($request, $request->user()->addresses()->findOrFail($address));

        return redirect()->route('addresses.index')->with('status', 'Alamat disimpan.');
    }

    public function destroy(Request $request, int $address): RedirectResponse
    {
        DB::transaction(function () use ($request, $address) {
            $address = $request->user()->addresses()->findOrFail($address);
            $address->delete();

            if ($address->is_default) {
                $request->user()->addresses()->first()?->update(['is_default' => true]);
            }
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat dihapus.');
    }

    private function save(Request $request, Address $address): void
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'street' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'digits:5'],
        ]);

        DB::transaction(function () use ($request, $address, $data) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->first();
            $data['is_default'] = $address->is_default || $request->boolean('is_default') || $user->addresses()->doesntExist();

            if ($data['is_default']) {
                $user->addresses()->whereKeyNot($address->id ?? 0)->update(['is_default' => false]);
            }

            $user->addresses()->save($address->fill($data));
        });
    }
}
