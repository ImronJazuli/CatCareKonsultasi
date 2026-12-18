<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 min-h-[42px] px-4 py-2 bg-[#e11d48] border border-transparent rounded-full font-semibold text-sm text-white shadow-sm hover:bg-[#be123c] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#e11d48] focus-visible:ring-offset-2 transition duration-150']) }}>
    {{ $slot }}
</button>
