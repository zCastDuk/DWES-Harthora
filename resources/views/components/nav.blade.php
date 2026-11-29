@php
    // 'route' es el nombre de la ruta; 'match' es lo que marca el enlace como activo
    $links = [
        ['label' => 'Home',     'route' => 'home',          'match' => 'home'],
        ['label' => 'Contacto', 'route' => 'contact',       'match' => 'contact'],
        ['label' => 'Catálogo', 'route' => 'properties', 'match' => 'properties.*'],
        //['label' => 'Premium',  'route' => 'premium',       'match' => 'premium'],
    ];
@endphp

<header class="sticky top-0 z-50 bg-white">
    <div class="container mx-auto grid grid-cols-[1fr_auto_1fr] items-center gap-4 px-4 py-4 md:px-6 lg:px-20">

        <div class="justify-self-start text-sm md:text-base">
            @guest
                <a href="{{ route('login') }}" class="text-[#4A443D] hover:text-[#A8834F]">Iniciar sesión</a>
            @endguest
            @auth
                <a href="{{ route('dashboard') }}" class="text-[#4A443D] hover:text-[#A8834F]">Panel</a>
            @endauth
        </div>

        <div class="flex flex-col items-center">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/brand/logoPeq-plano.svg') }}" alt="Harthora" class="h-6 md:h-10 w-auto">
            </a>

            <nav aria-label="Navegación principal" class="mt-3">
                <ul class="flex items-center gap-6 md:gap-10">
                    @foreach ($links as $link)
                        @php $active = request()->routeIs($link['match']); @endphp
                        <li>
                            <a href="{{ route($link['route']) }}"
                               @if ($active) aria-current="page" @endif
                               class="relative py-2 text-sm transition-colors
                                      {{ $active
                                          ? 'font-semibold text-[#2B2620] after:absolute after:inset-x-0 after:-bottom-1.5 after:h-0.5 after:rounded-full after:bg-[#A8834F]'
                                          : 'text-[#4A443D] hover:text-[#A8834F]' }}">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="justify-self-end text-sm md:text-base">
            @guest
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#A8834F] px-3 py-2 font-semibold text-white md:px-6 md:py-3">
                    Registrarse <span class="hidden md:inline">→</span>
                </a>
            @endguest
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[#4A443D] hover:text-[#A8834F]">Cerrar sesión</button>
                </form>
            @endauth
        </div>

    </div>
</header>
