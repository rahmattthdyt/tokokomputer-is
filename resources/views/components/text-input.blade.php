@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#D2D2D7] bg-white text-[#1D1D1F] placeholder-[#6E6E73] focus:border-[#0066CC] focus:ring-[#0066CC] rounded-xl shadow-none text-sm']) }}>
