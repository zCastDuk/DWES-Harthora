@props([
    'name',
    'subtitle' => null,
    'information' => null,
])

<section class="border-b border-oro-claro/60 bg-white">
    <div class="mx-auto max-w-6xl px-6 py-12 text-center">
        <h1 class="text-3xl text-[#2B2620]">{{ $name }}</h1>
        @if ($subtitle)
            <p class="mt-2 text-sm uppercase tracking-widest text-oro-oscuro">{{ $subtitle }}</p>
        @endif
        @if ($information)
            <p class="mt-2 text-sm uppercase tracking-widest text-oro-oscuro">{{ $information }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
