<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    /**
     * Display a listing of the approved tours.
     */
    public function index(): View
    {
        $tours = Tour::where('status', 'approved')->latest()->paginate(12);

        return view('tours.index', compact('tours'));
    }

    /**
     * Display the specified tour.
     */
    public function show(Tour $tour): View
    {
        // Ensure only approved tours are publicly visible
        if ($tour->status !== 'approved') {
            abort(404);
        }

        // Eager load reviews and the guide's user data
        $tour->load('reviews.user', 'guide');

        return view('tours.show', compact('tour'));
    }
}