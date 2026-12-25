<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $message = Message::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'order_number' => ['nullable', 'string', 'max:30'],
            'body' => ['required', 'string', 'max:3000'],
        ]));
        User::notifyAdmins(new MessageReceived($message));

        return back()->with('status', 'Pesan terkirim. Kami membalas lewat email.');
    }
}
