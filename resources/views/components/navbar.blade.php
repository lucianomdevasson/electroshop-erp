<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex h-20 items-center justify-between gap-8">

            {{-- Marca --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="currentColor"
                        class="h-6 w-6"
                    >
                        <path d="M14.615 1.595a.75.75 0 0 1 .359.852L13.287 9h5.463a.75.75 0 0 1 .572 1.235l-9 10.5a.75.75 0 0 1-1.296-.682L10.713 13H5.25a.75.75 0 0 1-.572-1.235l9-10.5a.75.75 0 0 1 .937-.17Z" />
                    </svg>
                </span>

                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-slate-900">
                        ElectroShop
                    </span>
                    <span class="block text-xs font-semibold uppercase tracking-widest text-blue-600">
                        Materiales eléctricos
                    </span>
                </div>
            </a>

            {{-- Navegación de escritorio --}}
            <nav class="hidden items-center gap-7 lg:flex">
                <a href="{{ route('home') }}"
                   class="font-medium text-slate-700 transition hover:text-blue-600">
                    Inicio
                </a>

                <a href="#categorias"
                   class="font-medium text-slate-700 transition hover:text-blue-600">
                    Categorías
                </a>

                <a href="#productos"
                   class="font-medium text-slate-700 transition hover:text-blue-600">
                    Productos
                </a>

                <a href="#marcas"
                   class="font-medium text-slate-700 transition hover:text-blue-600">
                    Marcas
                </a>

                <a href="#contacto"
                   class="font-medium text-slate-700 transition hover:text-blue-600">
                    Contacto
                </a>
            </nav>

            {{-- Acciones --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">
                        Mi panel
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden font-semibold text-slate-700 transition hover:text-blue-600 sm:block">
                        Ingresar
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">
                            Crear cuenta
                        </a>
                    @endif
                @endauth
            </div>

        </div>
    </div>
</header>