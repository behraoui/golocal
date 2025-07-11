<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.tours') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if($tours->isEmpty())
                        <p>{{ __('No tours available at the moment.') }}</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($tours as $tour)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                    <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'tour' => $tour]) }}">
                                        <img src="{{ $tour->main_image_path ? asset('storage/' . $tour->main_image_path) : 'https://placehold.co/600x400/6366f1/white?text=GoLocal' }}" alt="{{ $tour->title }}" class="w-full h-48 object-cover">
                                    </a>
                                    <div class="p-4">
                                        <h3 class="text-lg font-bold">
                                            <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'tour' => $tour]) }}">{{ $tour->title }}</a>
                                        </h3>
                                        <p class="text-gray-600 dark:text-gray-400">{{ $tour->location }}</p>
                                        <div class="mt-4 flex justify-between items-center">
                                            <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">${{ number_format($tour->price, 2) }}</span>
                                            <a href="{{ route('tours.show', ['locale' => app()->getLocale(), 'tour' => $tour]) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                                {{ __('View Details') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $tours->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>