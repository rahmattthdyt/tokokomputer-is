@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center whitespace-nowrap shrink-0 px-2.5 py-1.5 rounded-full text-[13px] font-medium bg-[#1D1D1F] text-white transition duration-150'
            : 'inline-flex items-center whitespace-nowrap shrink-0 px-2.5 py-1.5 rounded-full text-[13px] font-medium text-[#515154] hover:text-[#1D1D1F] hover:bg-[#F5F5F7] transition duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
