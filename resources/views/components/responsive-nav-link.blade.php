@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2.5 rounded-xl text-start text-sm font-medium text-white bg-[#1D1D1F] transition duration-150'
            : 'block w-full px-4 py-2.5 rounded-xl text-start text-sm font-medium text-[#515154] hover:text-[#1D1D1F] hover:bg-[#F5F5F7] transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
