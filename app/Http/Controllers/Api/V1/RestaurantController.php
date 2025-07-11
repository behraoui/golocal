<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Resources\V1\RestaurantResource;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the restaurants.
     */
    public function index()
    {
        $restaurants = Restaurant::where('is_open', true)->paginate(15);
        return RestaurantResource::collection($restaurants);
    }

    /**
     * Display the specified restaurant and its menu.
     */
    public function show(Restaurant $restaurant)
    {
        // Eager load the menu items that are available
        $restaurant->load(['menuItems' => function ($query) {
            $query->where('is_available', true);
        }]);

        return new RestaurantResource($restaurant);
    }
}
