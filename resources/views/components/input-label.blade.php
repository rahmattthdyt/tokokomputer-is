@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#1D1D1F]']) }}>
    {{ $value ?? $slot }}
</label>
