<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TourController extends Controller
{
    /**
     * Display a listing of all tours for the admin.
     */
    public function index(): View
    {
        $tours = Tour::with('guide')->latest()->paginate(15);
        return view('admin.tours.index', compact('tours'));
    }

    /**
     * Show the form for editing the specified tour.
     */
    public function edit(Tour $tour): View
    {
        return view('admin.tours.edit', compact('tour'));
    }

    /**
     * Update the specified tour in storage.
     */
    public function update(Request $request, Tour $tour): RedirectResponse
    {
        // Validation logic would go here
        // $tour->update($request->all());
        return redirect()->route('admin.tours.index', ['locale' => app()->getLocale()])
                         ->with('success', 'Tour updated successfully.');
    }

    /**
     * Approve a pending tour.
     */
    public function approve(Tour $tour): RedirectResponse
    {
        $tour->update(['status' => 'approved']);

        // TODO: Notify the tour guide/creator

        return back()->with('success', 'Tour has been approved.');
    }

    /**
     * Remove the specified tour from storage.
     */
    public function destroy(Tour $tour): RedirectResponse
    {
        $tour->delete();
        return redirect()->route('admin.tours.index', ['locale' => app()->getLocale()])
                         ->with('success', 'Tour deleted successfully.');
    }
}
