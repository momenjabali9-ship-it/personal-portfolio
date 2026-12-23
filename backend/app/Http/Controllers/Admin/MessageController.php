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
        return view('admin.messages', ['messages' => Message::latest()->paginate(20)]);
    }

    public function show(Message $message): View
    {
        $message->read_at ?? $message->forceFill(['read_at' => now()])->save();

        return view('admin.message', compact('message'));
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'حُذفت الرسالة.');
    }
}
