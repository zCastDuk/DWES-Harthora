@props([
    'alt',
    'src',
])

<div class="relative w-full h-[70vh] min-h-[400px] overflow-hidden">
    {{-- Foto de fondo --}}
    <img src="{{ asset($src) }}" alt="{{ $alt }}"
         class="absolute inset-0 w-full h-full object-cover">

    {{-- Degradado: oscurece arriba y se funde con el blanco abajo --}}
    <div class="absolute inset-0 bg-linear-to-b from-black/30 via-transparent to-white"></div>

    <div class="relative z-10 flex h-full items-end justify-center px-6 pb-[18%]">
        {{ $slot }}
    </div>
</div>
