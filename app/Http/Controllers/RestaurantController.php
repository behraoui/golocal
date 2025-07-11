<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the restaurants.
     */
    public function index(): View
    {
        $restaurants = Restaurant::where('is_open', true)->latest()->paginate(12);
        return view('restaurants.index', compact('restaurants'));
    }

    /**
     * Display the specified restaurant.
     */
    public function show(Restaurant $restaurant): View
    {
        $restaurant->load('menuItems');
        return view('restaurants.show', compact('restaurant'));
    }
}