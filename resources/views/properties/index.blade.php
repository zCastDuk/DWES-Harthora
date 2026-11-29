<x-layouts.app title="Catalogo - Harthora">

    <h1>Explora el catalogo con nuestras propiedades</h1>

    <ul class="mx-auto grid max-w-7xl gap-6 px-6 py-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($properties as $property)
            <li>
                <x-properties.card :property="$property"
                                   :favorite="in_array($property->id, $favorites)" />
            </li>
        @endforeach
    </ul>

    {{-- Paginación de los elementos --}}
    <div class="mx-auto max-w-7xl px-6 pb-12">
        {{ $properties->links() }}
    </div>
</x-layouts.app>
