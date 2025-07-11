<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class TourBookingController extends Controller
{
    public function __construct()
    {
        // Set the Stripe API key for all methods in this controller
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create(Tour $tour): View
    {
        return view('bookings.create', compact('tour'));
    }

    /**
     * Store a newly created booking and create a Stripe Checkout session.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'number_of_participants' => 'required|integer|min:1',
        ]);

        $tour = Tour::findOrFail($validated['tour_id']);

        if ($validated['number_of_participants'] > $tour->max_participants) {
            return back()->withErrors(['number_of_participants' => 'The number of participants exceeds the maximum allowed for this tour.'])->withInput();
        }

        $totalPrice = $tour->price * $validated['number_of_participants'];

        // Create the booking with a 'pending' status first
        $booking = TourBooking::create([
            'user_id' => Auth::id(),
            'tour_id' => $tour->id,
            'booking_date' => $validated['booking_date'],
            'number_of_participants' => $validated['number_of_participants'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Create a Stripe Checkout Session
        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $tour->getTranslation('title', 'en'), // Use base language for Stripe
                        'description' => 'Booking for ' . $validated['booking_date'],
                    ],
                    'unit_amount' => $tour->price * 100, // Price in cents
                ],
                'quantity' => $validated['number_of_participants'],
            ]],
            'mode' => 'payment',
            'success_url' => route('bookings.payment.success', ['locale' => app()->getLocale()]) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('bookings.payment.cancel', ['locale' => app()->getLocale()]),
            'metadata' => [
                'booking_id' => $booking->id, // Pass our booking ID to the webhook
            ],
            'customer_email' => Auth::user()->email,
        ]);

        // Redirect to Stripe Checkout
        return redirect($session->url, 303);
    }

    /**
     * Display the current user's bookings.
     */
    public function index(): View
    {
        $bookings = Auth::user()->tourBookings()->with('tour')->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Handle successful payment redirect from Stripe.
     */
    public function paymentSuccess(Request $request): View
    {
        return view('bookings.success');
    }

    /**
     * Handle canceled payment redirect from Stripe.
     */
    public function paymentCancel(Request $request): View
    {
        // Optionally, find the pending booking and mark it as canceled.
        // This requires passing the booking ID to the cancel URL.
        return view('bookings.cancel');
    }
}
