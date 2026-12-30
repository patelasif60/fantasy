<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DivisionPaymentDetail;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;
use Stripe\Webhook;

/**
 * Stripe calls this address when a payment has gone through. It covers managers who close the page before
 * they come back to the site.
 */
class StripeWebhookController extends Controller
{
    public function handle(Request $request, StripePaymentService $service)
    {
        $secret = config('services.stripe.webhook.secret');
        abort_if(blank($secret), 404);

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                (string) $request->header('Stripe-Signature'),
                $secret,
                (int) config('services.stripe.webhook.tolerance')
            );
        } catch (SignatureVerificationException | UnexpectedValueException $e) {
            return response()->json(['message' => 'Not a message from Stripe.'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $intent = $event->data->object;
            $payment = DivisionPaymentDetail::where('token', $intent->id)->first();

            if ($payment) {
                $service->complete($payment, $intent);
            }
        }

        return response()->json(['received' => true]);
    }
}
