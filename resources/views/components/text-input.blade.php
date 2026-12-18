@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] text-base sm:text-sm border-[#d5d2ec] bg-white/85 text-[#2a2a4a] placeholder:text-[#6c6c8a] focus:border-[#6e56cf] focus:ring-[#6e56cf] rounded-xl shadow-sm']) }}>
