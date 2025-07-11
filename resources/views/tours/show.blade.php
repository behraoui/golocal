<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $tour->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <img src="{{ $tour->main_image_path ? asset('storage/' . $tour->main_image_path) : 'https://placehold.co/1200x400/6366f1/white?text=GoLocal' }}" alt="{{ $tour->title }}" class="w-full h-96 object-cover">
                
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Main Content -->
                        <div class="md:col-span-2">
                            <h1 class="text-3xl font-bold mb-2">{{ $tour->title }}</h1>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $tour->location }}</p>
                            
                            <div class="prose dark:prose-invert max-w-none">
                                {!! nl2br(e($tour->description)) !!}
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="md:col-span-1">
                            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                                <p class="text-3xl font-bold text-center mb-4">${{ number_format($tour->price, 2) }} <span class="text-base font-normal">/ person</span></p>
                                <ul class="space-y-2 text-sm mb-6">
                                    <li class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ __('Duration') }}: {{ $tour->duration_hours }} {{ __('hours') }}</li>
                                    <li class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg> {{ __('Max Guests') }}: {{ $tour->max_participants }}</li>
                                </ul>
                                <a href="{{ route('bookings.create', ['locale' => app()->getLocale(), 'tour' => $tour]) }}" class="w-full text-center block bg-indigo-600 text-white rounded-md py-3 font-bold hover:bg-indigo-700">{{ __('Book Now') }}</a>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    <div class="mt-12">
                        <h3 class="text-2xl font-bold mb-4">{{ __('Reviews') }}</h3>
                        <!-- Review Submission Form -->
                        @auth
                        <form action="{{ route('reviews.store', ['locale' => app()->getLocale()]) }}" method="POST" class="mb-8">
                            @csrf
                            <input type="hidden" name="reviewable_id" value="{{ $tour->id }}">
                            <input type="hidden" name="reviewable_type" value="App\Models\Tour">
                            
                            <div>
                                <x-input-label for="rating" :value="__('Rating')" />
                                <select name="rating" id="rating" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="5">★★★★★</option>
                                    <option value="4">★★★★☆</option>
                                    <option value="3">★★★☆☆</option>
                                    <option value="2">★★☆☆☆</option>
                                    <option value="1">★☆☆☆☆</option>
                                </select>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="comment" :value="__('Comment')" />
                                <x-textarea name="comment" id="comment" class="block mt-1 w-full" rows="3"></x-textarea>
                            </div>

                            <div class="mt-4">
                                <x-primary-button>{{ __('Submit Review') }}</x-primary-button>
                            </div>
                        </form>
                        @else
                        <p class="mb-8"><a href="{{ route('login', app()->getLocale()) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('Log in') }}</a> {{ __('to leave a review.') }}</p>
                        @endauth

                        <!-- Display Reviews -->
                        <div class="space-y-6">
                            @forelse ($tour->reviews as $review)
                                <div class="flex space-x-4">
                                    <div class="flex-shrink-0">
                                        {{-- Placeholder for user avatar --}}
                                        <div class="h-10 w-10 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center font-bold">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="font-bold">{{ $review->user->name }}</span>
                                            <span class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-yellow-500">
                                            @for ($i = 0; $i < 5; $i++)
                                                {{ $i < $review->rating ? '★' : '☆' }}
                                            @endfor
                                        </div>
                                        <p class="mt-1">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <p>{{ __('No reviews yet.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>