@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 w-full px-3 py-2.5 rounded-lg border border-teal-300 bg-teal-50 text-start text-base font-semibold text-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-500 transition duration-150 ease-in-out'
            : 'flex items-center gap-3 w-full px-3 py-2.5 rounded-lg border border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 hover:border-gray-200 focus:outline-none focus:ring-2 focus:ring-teal-500 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
