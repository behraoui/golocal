<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Ride;
use App\Models\User;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('rides.{rideId}', function (User $user, int $rideId) {
    $ride = Ride::findOrFail($rideId);
    return $user->id === $ride->user_id || $user->id === $ride->driver_id;
});
