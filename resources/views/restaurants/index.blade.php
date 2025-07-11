<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Restaurants') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($restaurants as $restaurant)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
                        <a href="{{ route('restaurants.show', ['locale' => app()->getLocale(), 'restaurant' => $restaurant]) }}">
                            <img src="{{ $restaurant->main_image_path ? asset('storage/' . $restaurant->main_image_path) : 'https://placehold.co/600x400/ec4899/white?text=GoLocal' }}" alt="{{ $restaurant->name }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $restaurant->name }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $restaurant->address }}</p>
                            <a href="{{ route('restaurants.show', ['locale' => app()->getLocale(), 'restaurant' => $restaurant]) }}" class="inline-block mt-4 px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700 text-sm font-semibold">
                                {{ __('View Menu') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 md:col-span-3">{{ __('No restaurants are available at the moment.') }}</p>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $restaurants->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
