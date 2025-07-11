<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $restaurant->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold">{{ __('Menu') }}</h3>
                    <form action="{{ route('orders.store', ['locale' => app()->getLocale()]) }}" method="POST">
                        @csrf
                        <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                        
                        <div class="mt-6 space-y-4">
                            @forelse ($restaurant->menuItems->where('is_available', true) as $item)
                                <div class="flex items-center justify-between p-4 border rounded-lg dark:border-gray-700">
                                    <div>
                                        <h4 class="font-semibold">{{ $item->name }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item->description }}</p>
                                        <p class="font-bold text-pink-600 dark:text-pink-400">${{ number_format($item->price, 2) }}</p>
                                    </div>
                                    <div>
                                        <x-input-label for="items[{{ $item->id }}][quantity]" value="Qty" class="sr-only" />
                                        <x-text-input type="number" name="items[{{ $item->id }}][id]" value="{{ $item->id }}" class="hidden" />
                                        <x-text-input type="number" name="items[{{ $item->id }}][quantity]" min="0" value="0" class="w-20" />
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">{{ __('This restaurant has no items available on its menu right now.') }}</p>
                            @endforelse
                        </div>

                        @if($restaurant->menuItems->where('is_available', true)->isNotEmpty())
                        <div class="mt-6">
                             <x-input-label for="delivery_address" :value="__('Delivery Address')" />
                             <x-text-input id="delivery_address" class="block mt-1 w-full" type="text" name="delivery_address" required />
                        </div>

                        <div class="mt-6 border-t dark:border-gray-700 pt-6">
                            <x-primary-button class="w-full justify-center text-lg py-3">
                                {{ __('Place Order') }}
                            </x-primary-button>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>