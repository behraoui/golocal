<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">{{ __('Total Users') }}</h3>
                    <p class="text-3xl font-bold mt-2 text-gray-900 dark:text-gray-100">{{ $stats['users'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">{{ __('Total Tours') }}</h3>
                    <p class="text-3xl font-bold mt-2 text-gray-900 dark:text-gray-100">{{ $stats['tours'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">{{ __('Pending Tours') }}</h3>
                    <p class="text-3xl font-bold mt-2 text-gray-900 dark:text-gray-100">{{ $stats['pending_tours'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">{{ __('Total Orders') }}</h3>
                    <p class="text-3xl font-bold mt-2 text-gray-900 dark:text-gray-100">{{ $stats['orders'] }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Quick Actions') }}</h3>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.tours.index', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            {{ __('Manage Tours') }}
                        </a>
                        {{-- Add other quick action links here --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
