@props([
    'property',
    'favorite' => false,   // true si ya está en los favoritos del cliente
])

@php
    $statusLabels = [
        'available' => 'En venta',
        'reserved'  => 'Reservada',
        'sold'      => 'Vendida',
    ];

    // Foto: public/images/properties/{id}.jpg; si no existe, la de portada
    $image = file_exists(public_path("images/properties/{$property->id}.jpg"))
        ? asset("images/properties/{$property->id}.jpg")
        : asset('images/stock/portada.png');
@endphp

<article class="group relative overflow-hidden rounded-2xl">

    {{-- Imagen de la carta --}}
    <div class="aspect-4/3 overflow-hidden">
        <img src="{{$image}}" alt="{{$property->title}}"
             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
    </div>

    {{-- Ficha de texto --}}
    <div class="space-y-2 p-4">

        {{-- Estado, exclusiva y favorito --}}
        <div class="flex items-center justify-between gap-2">
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-[#F8F4EF] px-3 py-1 text-xs font-medium text-[#2B2620] ring-1 ring-oro-claro/60">
                    {{ $statusLabels[$property->status] ?? $property->status }}
                </span>

                {{-- Solo durante su mes premium --}}
                @if ($property->is_exclusive && $property->published_at?->isFuture())
                    <span class="rounded-full bg-oro px-3 py-1 text-xs font-medium text-white">Exclusiva</span>
                @endif
            </div>

            {{-- Favorito: solo clientes (PropertyPolicy::markFavorite) --}}
            @can('markFavorite', $property)
                {{-- relative z-10 para quedar por encima del enlace que cubre la tarjeta --}}
                <form method="POST" class="relative z-10"
                      action="{{ $favorite ? route('client.favorites.destroy', $property) : route('client.favorites.store', $property) }}">
                    @csrf
                    @if ($favorite)
                        @method('DELETE')
                    @endif
                    <button type="submit"
                            aria-label="{{ $favorite ? 'Quitar de favoritos' : 'Añadir a favoritos' }}"
                            aria-pressed="{{ $favorite ? 'true' : 'false' }}"
                            class="rounded-full p-1.5 text-oro-oscuro transition hover:bg-[#F8F4EF] hover:text-oro">
                        <svg class="size-5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                             fill="{{ $favorite ? 'currentColor' : 'none' }}" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z" />
                        </svg>
                    </button>
                </form>
            @endcan
        </div>

        {{--Enlace para ver la casa--}}
        <h4 class="font-serif text-lg leading-tight text-black">
            <a href="{{ route ('properties.show', $property) }}" class="after:absolute after:inset-0">
                {{ $property->title }}
            </a>
        </h4>
        <p class="flex items-center gap-1.5 text-sm text-amber-950">
            {{ $property->zone->neighborhood }}, {{ $property->zone->city }}
        </p>

        <div class="flex items-center justify-between gap-3 border-t border-oro-claro/40 pt-3">
            <p class="text-lg font-semibold text-oro-oscuro">
                {{ number_format($property->price, 0, ',', '.') }} €
            </p>

            {{-- En móvil se ocultan las características --}}
            <ul class="hidden items-center gap-3 text-xs text-[#4A443D] sm:flex" aria-label="Características">
                <li>{{ $property->bedrooms }} hab.</li>
                <li>{{ $property->bathrooms }} baños</li>
                <li>{{ number_format($property->usable_area, 0, ',', '.') }} m²</li>
            </ul>
        </div>

    </div>

</article>
