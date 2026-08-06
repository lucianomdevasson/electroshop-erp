<footer class="bg-slate-950 text-white">
    <div class="mx-auto max-w-7xl px-6 py-16">

        <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-4">

            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            class="h-6 w-6"
                        >
                            <path d="M14.615 1.595a.75.75 0 0 1 .359.852L13.287 9h5.463a.75.75 0 0 1 .572 1.235l-9 10.5a.75.75 0 0 1-1.296-.682L10.713 13H5.25a.75.75 0 0 1-.572-1.235l9-10.5a.75.75 0 0 1 .937-.17Z"/>
                        </svg>
                    </span>

                    <span class="text-xl font-extrabold">
                        ElectroShop
                    </span>
                </a>

                <p class="mt-5 max-w-md leading-7 text-slate-400">
                    Venta de cables, protecciones, iluminación, canalización
                    y materiales eléctricos para profesionales y empresas.
                </p>
            </div>

            <div>
                <h3 class="font-bold">Navegación</h3>

                <ul class="mt-5 space-y-3 text-slate-400">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-white">
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a href="#categorias" class="transition hover:text-white">
                            Categorías
                        </a>
                    </li>
                    <li>
                        <a href="#productos" class="transition hover:text-white">
                            Productos
                        </a>
                    </li>
                    <li>
                        <a href="#marcas" class="transition hover:text-white">
                            Marcas
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold">Cuenta</h3>

                <ul class="mt-5 space-y-3 text-slate-400">
                    <li>
                        <a href="{{ route('login') }}" class="transition hover:text-white">
                            Iniciar sesión
                        </a>
                    </li>

                    @if (Route::has('register'))
                        <li>
                            <a href="{{ route('register') }}" class="transition hover:text-white">
                                Crear cuenta
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="#contacto" class="transition hover:text-white">
                            Contacto
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-slate-800 pt-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>
                © {{ now()->year }} ElectroShop. Todos los derechos reservados.
            </p>

            <p>
                ElectroShop ERP v1.0
            </p>
        </div>

    </div>
</footer>