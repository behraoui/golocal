<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center pb-4 border-b dark:border-gray-700">
                        <div>
                            <h3 class="text-lg font-bold">Order #{{ $foodOrder->id }}</h3>
                            <p class="text-sm text-gray-500">Placed on {{ $foodOrder->created_at->format('F j, Y, g:i a') }}</p>
                        </div>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full 
                            @if($foodOrder->status == 'delivered') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @elseif($foodOrder->status == 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                            @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
                            {{ ucfirst(str_replace('_', ' ', $foodOrder->status)) }}
                        </span>
                    </div>

                    <div class="mt-6">
                        <h4 class="font-semibold mb-2">Items Ordered from {{ $foodOrder->restaurant->name }}</h4>
                        <ul class="space-y-2">
                            @foreach ($foodOrder->order_details as $item)
                                <li class="flex justify-between">
                                    <span>{{ $item['quantity'] }} x {{ $item['name'] }}</span>
                                    <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6 border-t dark:border-gray-700 pt-4">
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span>${{ number_format($foodOrder->total_price, 2) }}</span>
                        </div>
                    </div>

                     <div class="mt-6 border-t dark:border-gray-700 pt-4">
                        <h4 class="font-semibold mb-2">Delivery Address</h4>
                        <p>{{ $foodOrder->delivery_address }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
