<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.book_a_tour') }}: {{ $tour->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">{{ __('messages.booking_for') }} "{{ $tour->title }}"</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Price: <span class="font-bold">${{ number_format($tour->price, 2) }}</span> / person
                    </p>

                    <form method="POST" action="{{ route('bookings.store', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <input type="hidden" name="tour_id" value="{{ $tour->id }}">

                        <!-- Booking Date -->
                        <div class="mb-4">
                            <x-input-label for="booking_date" :value="__('messages.booking_date')" />
                            <x-text-input id="booking_date" class="block mt-1 w-full" type="date" name="booking_date" :value="old('booking_date')" required :min="date('Y-m-d')" />
                            <x-input-error :messages="$errors->get('booking_date')" class="mt-2" />
                        </div>

                        <!-- Number of Participants -->
                        <div class="mb-4">
                            <x-input-label for="number_of_participants" :value="__('messages.number_of_participants')" />
                            <x-text-input id="number_of_participants" class="block mt-1 w-full" type="number" name="number_of_participants" :value="old('number_of_participants', 1)" required min="1" max="{{ $tour->max_participants }}" />
                            <x-input-error :messages="$errors->get('number_of_participants')" class="mt-2" />
                        </div>
                        
                        <x-input-error :messages="$errors->any()" class="mt-2" />

                        <div class="mt-6">
                            <x-primary-button class="w-full text-center justify-center">
                                {{ __('Proceed to Payment') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>