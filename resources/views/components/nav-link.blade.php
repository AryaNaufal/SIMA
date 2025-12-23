@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block py-2.5 px-4 rounded bg-gray-700 text-white transition duration-200'
            : 'block py-2.5 px-4 rounded text-gray-300 hover:bg-gray-700 hover:text-white transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
