@props(['active', 'icon' => null])

        
@php
$classes = ($active ?? false)
            ? 'flex px-4 mx-1 rounded-md  items-center px-1 py-1 bg-green-700 text-md font-medium leading-5 text-white focus:outline-none  transition duration-150 ease-in-out'
            : 'flex px-4 mx-1 rounded-md  items-center px-1 py-1  border-b-2 border-transparent text-md font-medium leading-5 text-gray-300 hover:text-gray-300 hover:bg-gray-700 focus:outline-none focus:text-gray-700 focus:bg-gray-300 transition duration-150 ease-in-out';
$icon_classes = 'w-6 h-6 mr-2 text-gray-400';
@endphp




<a {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <span class="{{ $icon }} {{ $icon_classes }}"></span>
    @endif

    {{ $slot }}
</a>
