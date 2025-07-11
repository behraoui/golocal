<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create a New Tour') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('guide.tours.store', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Title (English) -->
                        <div>
                            <x-input-label for="title_en" :value="__('Tour Title (English)')" />
                            <x-text-input id="title_en" class="block mt-1 w-full" type="text" name="title_en" :value="old('title_en')" required autofocus />
                            <x-input-error :messages="$errors->get('title_en')" class="mt-2" />
                        </div>
                        
                        <!-- Title (French & Arabic) -->
                        <div class="mt-4">
                            <x-input-label for="title_fr" :value="__('Tour Title (French)')" />
                            <x-text-input id="title_fr" class="block mt-1 w-full" type="text" name="title_fr" :value="old('title_fr')" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="title_ar" :value="__('Tour Title (Arabic)')" />
                            <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" :value="old('title_ar')" />
                        </div>

                        <!-- Description (English) -->
                        <div class="mt-4">
                            <x-input-label for="description_en" :value="__('Description (English)')" />
                            <x-textarea id="description_en" name="description_en" class="block mt-1 w-full" rows="5" required>{{ old('description_en') }}</x-textarea>
                            <x-input-error :messages="$errors->get('description_en')" class="mt-2" />
                        </div>

                        <!-- Description (French & Arabic) -->
                        <div class="mt-4">
                            <x-input-label for="description_fr" :value="__('Description (French)')" />
                            <x-textarea id="description_fr" name="description_fr" class="block mt-1 w-full" rows="5">{{ old('description_fr') }}</x-textarea>
                        </div>
                        <div class="mt-4">
                            <x-input-label for="description_ar" :value="__('Description (Arabic)')" />
                            <x-textarea id="description_ar" name="description_ar" class="block mt-1 w-full" rows="5">{{ old('description_ar') }}</x-textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <!-- Location -->
                            <div>
                                <x-input-label for="location" :value="__('Location (City, Country)')" />
                                <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location')" required />
                                <x-input-error :messages="$errors->get('location')" class="mt-2" />
                            </div>

                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Price per Person (USD)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price')" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Duration -->
                            <div>
                                <x-input-label for="duration_hours" :value="__('Duration (in hours)')" />
                                <x-text-input id="duration_hours" class="block mt-1 w-full" type="number" name="duration_hours" :value="old('duration_hours')" required />
                                <x-input-error :messages="$errors->get('duration_hours')" class="mt-2" />
                            </div>

                            <!-- Max Participants -->
                            <div>
                                <x-input-label for="max_participants" :value="__('Max Participants')" />
                                <x-text-input id="max_participants" class="block mt-1 w-full" type="number" name="max_participants" :value="old('max_participants')" required />
                                <x-input-error :messages="$errors->get('max_participants')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Main Image -->
                        <div class="mt-4">
                            <x-input-label for="main_image" :value="__('Main Tour Image')" />
                            <input type="file" id="main_image" name="main_image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                            <x-input-error :messages="$errors->get('main_image')" class="mt-2" />
                        </div>


                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Submit for Approval') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
