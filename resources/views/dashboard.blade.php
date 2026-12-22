<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="h-6 w-6 text-teal-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 2a6 6 0 00-6 6v3.541l-.646.647a.5.5 0 01-.708.708L7 12l1.146 1.147a.5.5 0 01.708-.708L11 9.541V8a6 6 0 006-6z" />
                    </svg>
                    <span class="font-medium text-gray-900">{{ __("Anda telah masuk ke sistem.") }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
