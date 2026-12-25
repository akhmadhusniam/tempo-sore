<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SizeGuide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SizeGuideController extends Controller
{
    public function __invoke(Request $request, string $guide): RedirectResponse
    {
        abort_unless($config = config("shop.size_guides.$guide"), 404);

        // Hanya sel yang ada di tabel yang diambil; masukan lain diabaikan.
        $rows = [];
        foreach ($config['rows'] as $size => $values) {
            foreach (array_keys($values) as $column) {
                $value = $request->input("rows.$size.$column");

                if (! is_string($value) || ! preg_match('/^\d{1,3}([.,]\d)?(-\d{1,3}([.,]\d)?)?$/D', $value)) {
                    return back()->withInput()->withErrors("{$config['label']}, ukuran $size: isi {$config['columns'][$column]} dengan angka cm, misalnya 52, 52,5, atau 68-76.");
                }

                $rows[$size][] = $value;
            }
        }

        SizeGuide::updateOrCreate(['key' => $guide], ['measurements' => $rows]);

        return back()->with('status', "Panduan ukuran {$config['label']} disimpan.");
    }
}
