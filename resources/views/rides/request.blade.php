<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Request a Ride') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Form Section -->
                    <div class="p-6 md:p-8 col-span-1">
                        <h3 class="text-lg font-semibold mb-4">{{ __('Set your destination') }}</h3>
                        <form id="ride-request-form" method="POST" action="{{ route('rides.store', ['locale' => app()->getLocale()]) }}">
                            @csrf
                            
                            <!-- Pickup Location -->
                            <div class="mb-4">
                                <x-input-label for="pickup_location_name" :value="__('Pickup Location')" />
                                <x-text-input id="pickup_location_name" class="block mt-1 w-full" type="text" name="pickup_location_name" required />
                                <input type="hidden" name="pickup_latitude" id="pickup_latitude">
                                <input type="hidden" name="pickup_longitude" id="pickup_longitude">
                            </div>

                            <!-- Dropoff Location -->
                            <div class="mb-4">
                                <x-input-label for="dropoff_location_name" :value="__('Dropoff Location')" />
                                <x-text-input id="dropoff_location_name" class="block mt-1 w-full" type="text" name="dropoff_location_name" required />
                                <input type="hidden" name="dropoff_latitude" id="dropoff_latitude">
                                <input type="hidden" name="dropoff_longitude" id="dropoff_longitude">
                            </div>
                            
                            <x-input-error :messages="$errors->any()" class="mt-2" />

                            <div class="mt-6">
                                <x-primary-button class="w-full text-center justify-center">
                                    {{ __('Find a Driver') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>

                    <!-- Map Section -->
                    <div class="md:col-span-2 bg-gray-200 dark:bg-gray-700 min-h-[400px] md:min-h-full flex items-center justify-center">
                        <div id="map" class="w-full h-full">
                            {{-- Google Map will be initialized here --}}
                            <div class="text-center text-gray-500">
                                <p>{{ __('Map loading...') }}</p>
                                <p class="text-sm">{{ __('Google Maps API key required.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    {{-- Replace YOUR_API_KEY with your actual Google Maps API Key --}}
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places&callback=initMap" async defer></script>
    <script>
        function initMap() {
            const map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 34.0333, lng: -5.0000 }, // Default to Fes, Morocco
                zoom: 13,
            });

            const pickupInput = document.getElementById('pickup_location_name');
            const dropoffInput = document.getElementById('dropoff_location_name');

            const pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput);
            const dropoffAutocomplete = new google.maps.places.Autocomplete(dropoffInput);

            pickupAutocomplete.bindTo('bounds', map);
            dropoffAutocomplete.bindTo('bounds', map);

            pickupAutocomplete.addListener('place_changed', () => {
                const place = pickupAutocomplete.getPlace();
                if (place.geometry) {
                    document.getElementById('pickup_latitude').value = place.geometry.location.lat();
                    document.getElementById('pickup_longitude').value = place.geometry.location.lng();
                }
            });

            dropoffAutocomplete.addListener('place_changed', () => {
                const place = dropoffAutocomplete.getPlace();
                if (place.geometry) {
                    document.getElementById('dropoff_latitude').value = place.geometry.location.lat();
                    document.getElementById('dropoff_longitude').value = place.geometry.location.lng();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>