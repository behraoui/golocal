<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'reviewable_id' => 'required',
            'reviewable_type' => 'required|string|in:App\Models\Tour,App\Models\Restaurant', // Whitelist models
        ]);

        $model = app($validated['reviewable_type']);
        $reviewable = $model->findOrFail($validated['reviewable_id']);

        // Check if user has already reviewed this item
        $existingReview = $reviewable->reviews()
                                     ->where('user_id', Auth::id())
                                     ->exists();

        if ($existingReview) {
            return back()->withErrors(['error' => 'You have already reviewed this item.']);
        }

        Review::create([
            'user_id' => Auth::id(),
            'reviewable_id' => $reviewable->id,
            'reviewable_type' => $validated['reviewable_type'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Thank you for your review!');
    }
}
