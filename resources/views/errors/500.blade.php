{{-- Página independiente: no usa el layout para que se muestre
     aunque el error venga del propio layout (nav, footer...). --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Harthora</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-oro: #C9A24D;
            --color-oro-claro: #E9CF8A;
            --color-oro-oscuro: #9C7A2E;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8F4EF] text-slate-800 antialiased">
    <main class="mx-auto flex min-h-screen max-w-screen-xl items-center justify-center px-6 py-16">
        <div class="max-w-xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-oro">Error 500</p>
            <h1 class="mt-4 font-serif text-8xl leading-none text-oro lg:text-9xl">500</h1>
            <p class="mt-6 font-serif text-3xl text-[#2B2620] md:text-4xl">Algo ha salido mal</p>
            <p class="mt-4 text-base text-[#4A443D]">Ha ocurrido un error en el servidor. Estamos trabajando para solucionarlo; inténtalo de nuevo en unos minutos.</p>
            <a href="/"
               class="mt-10 inline-flex items-center gap-2 rounded-full bg-oro px-6 py-3 text-sm font-medium text-white shadow-md shadow-oro/25 transition-colors hover:bg-oro-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-oro">
                Volver al inicio
            </a>
        </div>
    </main>
</body>
</html>
