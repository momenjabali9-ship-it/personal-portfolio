<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Support\StripeGateway;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeGateway $stripe): Response
    {
        abort_unless($stripe->isEnabled(), 404);

        try {
            $event = $stripe->event($request->getContent(), (string) $request->header('Stripe-Signature'));
        } catch (\UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid signature.', 400);
        }

        $paid = in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)
            && $event->data->object->payment_status === 'paid';

        if ($paid) {
            // The id was set by us when the session was created, so an older session still opens the right course.
            Enrollment::find($event->data->object->metadata->enrollment_id ?? null)
                ?->activate($event->data->object->amount_total / 100);
        }

        return response('OK');
    }
}
