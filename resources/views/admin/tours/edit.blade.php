<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Tour') }}: {{ $tour->getTranslation('title', 'en') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    {{-- The form would be very similar to the guide's create form --}}
                    {{-- For brevity, we'll show a placeholder, but the real implementation would have all fields --}}
                    <p>Editing form for "{{ $tour->getTranslation('title', 'en') }}" would go here.</p>
                    <p>You would pre-fill all the input fields with the existing tour data, for example:</p>
                    
                    <form method="POST" action="{{ route('admin.tours.update', ['locale' => app()->getLocale(), 'tour' => $tour]) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mt-4">
                            <x-input-label for="title_en" :value="__('Tour Title (English)')" />
                            <x-text-input id="title_en" class="block mt-1 w-full" type="text" name="title_en" :value="old('title_en', $tour->getTranslation('title', 'en'))" required />
                        </div>
                        
                        <div class="mt-4">
                             <x-input-label for="status" :value="__('Status')" />
                             <select name="status" id="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="pending" @selected($tour->status == 'pending')>Pending</option>
                                <option value="approved" @selected($tour->status == 'approved')>Approved</option>
                                <option value="rejected" @selected($tour->status == 'rejected')>Rejected</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Update Tour') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>