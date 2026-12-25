<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_cost' => ['required', 'integer', 'min:0', 'max:1000000'],
            'payment_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'exchange_days' => ['required', 'integer', 'min:1', 'max:90'],
        ]);

        Setting::upsert(collect($data)->map(fn ($value, $key) => compact('key', 'value'))->values()->all(), 'key', ['value']);

        return back()->with('status', 'Pengaturan disimpan.');
    }
}
