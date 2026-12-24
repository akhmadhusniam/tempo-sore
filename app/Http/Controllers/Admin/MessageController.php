<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        return view('admin.messages.index', ['messages' => Message::orderByRaw('handled_at is not null')->latest('id')->paginate(20)]);
    }

    public function update(Message $message): RedirectResponse
    {
        $message->update(['handled_at' => $message->handled_at ? null : now()]);

        return back()->with('status', $message->handled_at ? 'Pesan ditandai selesai.' : 'Pesan dibuka lagi.');
    }
}
