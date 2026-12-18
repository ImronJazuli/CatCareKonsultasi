@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#2a2a4a]']) }}>
    {{ $value ?? $slot }}
</label>
