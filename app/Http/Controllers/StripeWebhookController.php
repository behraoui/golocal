<?php

namespace App\Http\Controllers;

use App\Models\TourBooking;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook;
use UnexpectedValueException;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    /**
     * Handle incoming Stripe webhooks.
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->server('HTTP_STRIPE_SIGNATURE');
        $event = null;

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, config('services.stripe.webhook_secret')
            );
        } catch (UnexpectedValueException $e) {
            // Invalid payload
            Log::error('Stripe Webhook Error: Invalid payload.', ['exception' => $e]);
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (SignatureVerificationException $e) {
            // Invalid signature
            Log::error('Stripe Webhook Error: Invalid signature.', ['exception' => $e]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        if ($event->type == 'checkout.session.completed') {
            $this->handleCheckoutSessionCompleted($event->data->object);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Handle the checkout.session.completed event.
     *
     * @param \Stripe\Checkout\Session $session
     */
    protected function handleCheckoutSessionCompleted($session)
    {
        $bookingId = $session->metadata->booking_id ?? null;

        if ($bookingId) {
            $booking = TourBooking::where('id', $bookingId)
                                  ->where('status', 'pending')
                                  ->first();

            if ($booking) {
                $booking->status = 'confirmed';
                $booking->stripe_payment_id = $session->payment_intent;
                $booking->save();

                // TODO: Send a confirmation notification to the user
                // Notification::send($booking->user, new BookingConfirmedNotification($booking));

                Log::info('Booking confirmed via Stripe webhook.', ['booking_id' => $bookingId]);
            } else {
                Log::warning('Booking not found or already processed for webhook.', ['booking_id' => $bookingId]);
            }
        } else {
            Log::error('Stripe Webhook: booking_id not found in metadata.', ['session_id' => $session->id]);
        }
    }
}
