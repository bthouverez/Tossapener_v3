@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 text-white border-b-4 border-white text-sm font-medium leading-5 focus:outline-none focus:border-orange-400 transition font-bold'
            : 'inline-flex items-center px-1 pt-1 text-white border-b-4 border-transparent text-sm font-medium leading-5 hover:text-orange-300 hover:border-orange-300 focus:outline-none focus:text-orange-400 focus:border-orange-400 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
