<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Events\RideRequested;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RideController extends Controller
{
    /**
     * Show the form for requesting a new ride.
     */
    public function create(): View
    {
        return view('rides.request');
    }

    /**
     * Store a newly created ride request in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_location_name' => 'required|string|max:255',
            'pickup_latitude' => 'required|numeric',
            'pickup_longitude' => 'required|numeric',
            'dropoff_location_name' => 'required|string|max:255',
            'dropoff_latitude' => 'required|numeric',
            'dropoff_longitude' => 'required|numeric',
        ]);

        // TODO: Calculate fare based on distance

        $ride = Ride::create([
            'user_id' => Auth::id(),
            'status' => 'searching',
            ...$validated
        ]);

        // Broadcast the event to available drivers
        RideRequested::dispatch($ride);

        return redirect()->route('rides.show', ['locale' => app()->getLocale(), 'ride' => $ride->id])
                         ->with('success', 'Searching for a driver...');
    }

    /**
     * Display the status of a specific ride.
     */
    public function show(Ride $ride): View
    {
        // Authorize that the current user can view this ride
        if ($ride->user_id !== Auth::id()) {
            abort(403);
        }

        $ride->load('driver.taxiDriverProfile');

        return view('rides.show', compact('ride'));
    }
}
