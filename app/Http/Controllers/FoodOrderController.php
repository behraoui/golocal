<?php

namespace App\Http\Controllers;

use App\Models\FoodOrder;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FoodOrderController extends Controller
{
    /**
     * Show the form for creating a new food order (the menu).
     */
    public function create(Restaurant $restaurant): View
    {
        $menuItems = $restaurant->menuItems()->where('is_available', true)->get();
        return view('food.menu', compact('restaurant', 'menuItems'));
    }

    /**
     * Store a newly created food order in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'delivery_address' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $restaurant = Restaurant::findOrFail($validated['restaurant_id']);
        $menuItemIds = collect($validated['items'])->pluck('id');
        $menuItems = MenuItem::whereIn('id', $menuItemIds)->get()->keyBy('id');

        $totalPrice = 0;
        $orderDetails = [];

        foreach ($validated['items'] as $orderItem) {
            $menuItem = $menuItems[$orderItem['id']];
            $totalPrice += $menuItem->price * $orderItem['quantity'];
            $orderDetails[] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->getTranslation('name', 'en'), // Store base name
                'quantity' => $orderItem['quantity'],
                'price' => $menuItem->price,
            ];
        }

        // TODO: Stripe Payment Integration

        $order = FoodOrder::create([
            'user_id' => Auth::id(),
            'restaurant_id' => $restaurant->id,
            'order_details' => $orderDetails,
            'total_price' => $totalPrice,
            'delivery_address' => $validated['delivery_address'],
            'status' => 'pending',
        ]);

        return redirect()->route('orders.show', ['locale' => app()->getLocale(), 'foodOrder' => $order->id])
                         ->with('success', 'Order placed successfully!');
    }

    /**
     * Display the specified food order.
     */
    public function show(FoodOrder $foodOrder): View
    {
        if ($foodOrder->user_id !== Auth::id()) {
            abort(403);
        }
        $foodOrder->load('restaurant');
        return view('orders.show', compact('foodOrder'));
    }
}
