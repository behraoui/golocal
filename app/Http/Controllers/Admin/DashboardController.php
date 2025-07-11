<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\User;
use App\Models\FoodOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with statistics.
     */
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'tours' => Tour::count(),
            'pending_tours' => Tour::where('status', 'pending')->count(),
            'orders' => FoodOrder::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
