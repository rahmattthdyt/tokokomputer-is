<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-[#0066CC] border border-transparent rounded-full font-medium text-sm text-white hover:bg-[#0052A3] focus:bg-[#0052A3] active:bg-[#00448A] focus:outline-none focus:ring-2 focus:ring-[#0066CC] focus:ring-offset-2 transition duration-150']) }}>
    {{ $slot }}
</button>
