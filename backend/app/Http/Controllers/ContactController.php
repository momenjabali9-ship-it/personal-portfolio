<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\Message;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(Request $request, SiteSettings $site): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:5000',
        ]);

        // People never see the "website" field; only bots fill it in.
        if (! $request->filled('website')) {
            $message = Message::create($data);

            // The message is already saved, so a mail problem must not look like a failure to the visitor.
            try {
                Mail::to($site['email'])->send(new ContactReceived($message));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $thanks = 'Thanks! Your message was sent. I will reply by email.';

        return $request->expectsJson() ? response()->json(['message' => $thanks]) : redirect(route('home').'#contact')->with('success', $thanks);
    }
}
