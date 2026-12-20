@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center whitespace-nowrap px-3 py-2 border-b-2 border-green-700 text-sm font-medium leading-5 text-green-800 bg-green-50 focus:outline-none transition duration-150 ease-in-out'
    : 'inline-flex items-center whitespace-nowrap px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-600 hover:text-green-800 hover:bg-green-50 hover:border-green-300 focus:outline-none focus:text-green-800 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
