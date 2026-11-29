<x-layouts.app title="429 - Harthora">
    <section class="bg-[#F8F4EF]">
        <div class="mx-auto flex min-h-[70vh] max-w-screen-xl items-center justify-center px-6 py-16">
            <div class="max-w-xl text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-oro">Error 429</p>
                <h1 class="mt-4 font-serif text-8xl leading-none text-oro lg:text-9xl">429</h1>
                <p class="mt-6 font-serif text-3xl text-[#2B2620] md:text-4xl">Demasiadas peticiones</p>
                <p class="mt-4 text-base text-[#4A443D]">Has hecho demasiadas peticiones en poco tiempo. Espera un momento y vuelve a intentarlo.</p>
                <a href="{{ url()->previous() }}"
                   class="mt-10 inline-flex items-center gap-2 rounded-full bg-oro px-6 py-3 text-sm font-medium text-white shadow-md shadow-oro/25 transition-colors hover:bg-oro-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oro">
                    Volver atrás
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
