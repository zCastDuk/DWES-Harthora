<x-layouts.app title="Favoritos - Harthora">

    <h1>Tus favoritos</h1>

    <ul class="mx-auto grid max-w-7xl gap-6 px-6 py-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($properties as $favorite)
            <li>
                <x-properties.card :property="$favorite"
                                   :favorite="true" />
            </li>
        @empty
            <p>No has guardado nada en favoritos. Echa un vistazo al catalogo <a href="{{route('properties')}}">Ver Catalogo</a></p>
        @endforelse
    </ul>

    {{-- Paginación de los elementos --}}
    <div class="mx-auto max-w-7xl px-6 pb-12">
        {{ $favorites->links() }}
    </div>
</x-layouts.app>
