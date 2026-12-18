<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 min-h-[42px] px-4 py-2 bg-white/80 border border-[#d5d2ec] rounded-full font-semibold text-sm text-[#2a2a4a] shadow-sm hover:bg-[#e4dfff] hover:border-[#6e56cf] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6e56cf] focus-visible:ring-offset-2 disabled:opacity-40 transition duration-150']) }}>
    {{ $slot }}
</button>
