<x-layouts.app title="419 - Harthora">
    <section class="bg-[#F8F4EF]">
        <div class="mx-auto flex min-h-[70vh] max-w-screen-xl items-center justify-center px-6 py-16">
            <div class="max-w-xl text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-oro">Error 419</p>
                <h1 class="mt-4 font-serif text-8xl leading-none text-oro lg:text-9xl">419</h1>
                <p class="mt-6 font-serif text-3xl text-[#2B2620] md:text-4xl">La sesión ha caducado</p>
                <p class="mt-4 text-base text-[#4A443D]">Ha pasado demasiado tiempo desde que abriste esta página. Vuelve atrás e inténtalo de nuevo.</p>
                <a href="{{ url()->previous() }}"
                   class="mt-10 inline-flex items-center gap-2 rounded-full bg-oro px-6 py-3 text-sm font-medium text-white shadow-md shadow-oro/25 transition-colors hover:bg-oro-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oro">
                    Volver atrás
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
