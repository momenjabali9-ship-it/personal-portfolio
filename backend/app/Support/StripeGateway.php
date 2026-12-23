<?php

namespace App\Support;

use App\Models\Enrollment;
use Stripe\Event;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeGateway
{
    /** Both keys are needed: without the webhook secret a paid course would never open. */
    public function isEnabled(): bool
    {
        return filled(config('services.stripe.secret')) && filled(config('services.stripe.webhook_secret'));
    }

    /** @return array{id: string, url: string} */
    public function checkout(Enrollment $enrollment): array
    {
        $course = $enrollment->course;

        $session = (new StripeClient(config('services.stripe.secret')))->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $enrollment->user->email,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => ['currency' => 'usd', 'unit_amount' => $course->priceInCents(), 'product_data' => ['name' => $course->title]],
            ]],
            'metadata' => ['enrollment_id' => (string) $enrollment->id],
            'success_url' => route('courses.show', $course).'?payment=done',
            'cancel_url' => route('courses.show', $course),
        ]);

        return ['id' => $session->id, 'url' => $session->url];
    }

    public function event(string $payload, string $signature): Event
    {
        return Webhook::constructEvent($payload, $signature, config('services.stripe.webhook_secret'));
    }
}
