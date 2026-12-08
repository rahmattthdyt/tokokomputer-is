<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-[#B45309] border border-transparent rounded-full font-medium text-sm text-white hover:bg-[#92400E] focus:outline-none focus:ring-2 focus:ring-[#B45309] focus:ring-offset-2 transition duration-150']) }}>
    {{ $slot }}
</button>
