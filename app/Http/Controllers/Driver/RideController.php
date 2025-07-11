<?php

namespace App\Http\Controllers\Driver;

use App\Events\RideAccepted;
use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class RideController extends Controller
{
    /**
     * Accept a ride request.
     */
    public function accept(Request $request, Ride $ride): RedirectResponse
    {
        // Ensure the ride is still searching for a driver
        if ($ride->status !== 'searching') {
            return back()->withErrors(['error' => 'This ride is no longer available.']);
        }

        $driver = Auth::user();

        // Use a database transaction to prevent race conditions
        \DB::transaction(function () use ($ride, $driver) {
            $ride->driver_id = $driver->id;
            $ride->status = 'accepted';
            $ride->save();

            // Update the driver's status
            $driver->taxiDriverProfile->status = 'on_ride';
            $driver->taxiDriverProfile->save();
        });

        // Dispatch event to notify the passenger
        RideAccepted::dispatch($ride->fresh());

        return redirect()->route('driver.dashboard', ['locale' => app()->getLocale()])
                         ->with('success', 'Ride accepted! You are now on your way to the passenger.');
    }
}
