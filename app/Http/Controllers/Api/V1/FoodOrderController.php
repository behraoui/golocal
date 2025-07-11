<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FoodOrder;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Resources\V1\FoodOrderResource;
use Illuminate\Validation\ValidationException;

class FoodOrderController extends Controller
{
    /**
     * Store a newly created food order in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Http\Resources\V1\FoodOrderResource
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'delivery_address' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $restaurant = Restaurant::findOrFail($validated['restaurant_id']);
        $menuItemIds = collect($validated['items'])->pluck('menu_item_id');

        // Fetch all requested menu items from the database at once
        $menuItems = MenuItem::whereIn('id', $menuItemIds)
                             ->where('restaurant_id', $restaurant->id) // Ensure items belong to the correct restaurant
                             ->get()
                             ->keyBy('id');

        // Verify that all requested items were found and are available
        if (count($menuItemIds) !== $menuItems->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more menu items are invalid or do not belong to this restaurant.',
            ]);
        }

        $totalPrice = 0;
        $orderDetails = [];

        foreach ($validated['items'] as $orderItem) {
            $menuItem = $menuItems[$orderItem['menu_item_id']];
            if (!$menuItem->is_available) {
                throw ValidationException::withMessages([
                    'items' => "The item '{$menuItem->name}' is currently unavailable.",
                ]);
            }

            $itemPrice = $menuItem->price * $orderItem['quantity'];
            $totalPrice += $itemPrice;
            $orderDetails[] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->getTranslation('name', 'en'), // Store base name for consistency
                'quantity' => $orderItem['quantity'],
                'price' => $menuItem->price,
            ];
        }

        // For API, we'll create the order as pending. Payment processing would be a separate step.
        $order = FoodOrder::create([
            'user_id' => $request->user()->id,
            'restaurant_id' => $restaurant->id,
            'order_details' => $orderDetails,
            'total_price' => $totalPrice,
            'delivery_address' => $validated['delivery_address'],
            'status' => 'pending',
        ]);

        return new FoodOrderResource($order->load('restaurant'));
    }
}