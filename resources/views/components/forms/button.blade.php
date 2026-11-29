@props(['href'])

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => 'inline-block rounded-full bg-linear-to-r from-oro-claro/90 to-white/90 px-5 py-2 text-sm font-medium tracking-wide text-[#2B2620] shadow-sm backdrop-blur-sm transition hover:from-oro hover:to-white']) }}>
    {{ $slot }}
</a>
