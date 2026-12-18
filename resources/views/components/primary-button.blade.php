<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 min-h-[42px] px-5 py-2.5 bg-[#6e56cf] border border-transparent rounded-full font-semibold text-sm text-white shadow-[0_4px_14px_rgba(110,86,207,0.32)] hover:bg-[#5b44b8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6e56cf] focus-visible:ring-offset-2 active:translate-y-0 transition duration-150 disabled:opacity-50 disabled:cursor-not-allowed']) }}>
    {{ $slot }}
</button>
