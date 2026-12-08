<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-white border border-[#D2D2D7] rounded-full font-medium text-sm text-[#1D1D1F] hover:bg-[#F5F5F7] focus:outline-none focus:ring-2 focus:ring-[#0066CC] focus:ring-offset-2 disabled:opacity-40 transition duration-150']) }}>
    {{ $slot }}
</button>
