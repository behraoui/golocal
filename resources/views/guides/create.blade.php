<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Become a Guide') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">{{ __('Share Your Local Expertise') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        {{ __('Complete the form below to start offering tours and experiences to travelers from around the world.') }}
                    </p>

                    <form method="POST" action="{{ route('guides.store', ['locale' => app()->getLocale()]) }}">
                        @csrf

                        <!-- Phone Number -->
                        <div>
                            <x-input-label for="phone_number" :value="__('Phone Number')" />
                            <x-text-input id="phone_number" class="block mt-1 w-full" type="tel" name="phone_number" :value="old('phone_number')" required autofocus />
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                        </div>

                        <!-- Bio (English) -->
                        <div class="mt-4">
                            <x-input-label for="bio_en" :value="__('About You (English)')" />
                            <x-textarea id="bio_en" name="bio_en" class="block mt-1 w-full" rows="5" required>{{ old('bio_en') }}</x-textarea>
                            <x-input-error :messages="$errors->get('bio_en')" class="mt-2" />
                        </div>
                        
                        <!-- Other Language Bios (Optional) -->
                        <div class="mt-4">
                            <x-input-label for="bio_fr" :value="__('About You (French)')" />
                            <x-textarea id="bio_fr" name="bio_fr" class="block mt-1 w-full" rows="5">{{ old('bio_fr') }}</x-textarea>
                        </div>
                        <div class="mt-4">
                            <x-input-label for="bio_ar" :value="__('About You (Arabic)')" />
                            <x-textarea id="bio_ar" name="bio_ar" class="block mt-1 w-full" rows="5">{{ old('bio_ar') }}</x-textarea>
                        </div>

                        <!-- Languages Spoken -->
                        <div class="mt-4">
                            <x-input-label :value="__('Languages You Speak')" />
                            <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach(['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية', 'es' => 'Español'] as $code => $name)
                                <label class="flex items-center">
                                    <input type="checkbox" name="languages[]" value="{{ $code }}" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ $name }}</span>
                                </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('languages')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Submit Application') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
