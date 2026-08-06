@extends('layouts.public')

@section('title', 'Inicio')

@section('content')

<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-950 via-slate-950 to-slate-900"></div>

    <div class="relative mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-2 lg:items-center lg:py-28">

        <div>
            <span class="inline-flex items-center rounded-full border border-blue-400/30 bg-blue-500/10 px-4 py-2 text-sm font-semibold text-blue-200">
                Distribuidor de materiales eléctricos
            </span>

            <h1 class="mt-6 max-w-2xl text-5xl font-black leading-tight tracking-tight sm:text-6xl">
                Todo lo que necesitás para tu instalación eléctrica.
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                Cables, protecciones, iluminación, canalización y herramientas de las mejores marcas, con stock actualizado y atención profesional.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="#categorias" class="btn-primary">
                    Ver categorías
                </a>

                <a href="#contacto"
                   class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                    Solicitar cotización
                </a>
            </div>

            <div class="mt-10 grid max-w-xl grid-cols-3 gap-5 border-t border-white/10 pt-8">
                <div>
                    <p class="text-2xl font-extrabold">+5.000</p>
                    <p class="mt-1 text-sm text-slate-400">Productos</p>
                </div>

                <div>
                    <p class="text-2xl font-extrabold">+30</p>
                    <p class="mt-1 text-sm text-slate-400">Marcas</p>
                </div>

                <div>
                    <p class="text-2xl font-extrabold">24/7</p>
                    <p class="mt-1 text-sm text-slate-400">Catálogo online</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-6 rounded-3xl bg-blue-500/20 blur-3xl"></div>

            <div class="relative rounded-3xl border border-white/10 bg-white/10 p-8 shadow-2xl backdrop-blur">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             class="h-7 w-7">
                            <path d="M14.615 1.595a.75.75 0 0 1 .359.852L13.287 9h5.463a.75.75 0 0 1 .572 1.235l-9 10.5a.75.75 0 0 1-1.296-.682L10.713 13H5.25a.75.75 0 0 1-.572-1.235l9-10.5a.75.75 0 0 1 .937-.17Z"/>
                        </svg>
                    </span>

                    <div>
                        <p class="font-bold">Buscador inteligente</p>
                        <p class="text-sm text-slate-300">Buscá por producto, código o marca</p>
                    </div>
                </div>

                <form class="mt-8">
                    <label for="search" class="sr-only">Buscar productos</label>

                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.8"
                             stroke="currentColor"
                             class="pointer-events-none absolute left-4 top-1/2 h-6 w-6 -translate-y-1/2 text-slate-400">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z"/>
                        </svg>

                        <input
                            id="search"
                            type="search"
                            placeholder="Ej: cable 2,5 mm, térmica 20A..."
                            class="w-full rounded-2xl border border-white/10 bg-white px-14 py-5 text-slate-900 outline-none ring-0 placeholder:text-slate-400 focus:border-blue-400"
                        >
                    </div>

                    <button type="submit" class="btn-primary mt-4 w-full">
                        Buscar productos
                    </button>
                </form>

                <div class="mt-6 flex flex-wrap gap-2 text-sm">
                    <span class="text-slate-400">Búsquedas populares:</span>
                    <a href="#" class="rounded-full bg-white/10 px-3 py-1 text-slate-200 hover:bg-white/20">Cable 2,5 mm</a>
                    <a href="#" class="rounded-full bg-white/10 px-3 py-1 text-slate-200 hover:bg-white/20">Térmica 20A</a>
                    <a href="#" class="rounded-full bg-white/10 px-3 py-1 text-slate-200 hover:bg-white/20">LED</a>
                </div>
            </div>
        </div>

    </div>
</section>

<section id="categorias" class="mx-auto max-w-7xl px-6 py-20">
    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="font-semibold text-blue-600">Catálogo</p>
            <h2 class="mt-2 text-4xl font-black tracking-tight text-slate-900">
                Comprá por categoría
            </h2>
            <p class="mt-3 text-slate-600">
                Accedé rápidamente a las familias de productos más buscadas.
            </p>
        </div>
    </div>

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

        @foreach ([
            ['Cables', 'Conductores para instalaciones residenciales e industriales.'],
            ['Protecciones', 'Térmicas, disyuntores y tableros eléctricos.'],
            ['Iluminación', 'Lámparas, reflectores y luminarias LED.'],
            ['Canalización', 'Caños, cajas, bandejas y accesorios.'],
        ] as [$title, $description])

            <a href="#"
               class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         class="h-6 w-6">
                        <path d="M14.615 1.595a.75.75 0 0 1 .359.852L13.287 9h5.463a.75.75 0 0 1 .572 1.235l-9 10.5a.75.75 0 0 1-1.296-.682L10.713 13H5.25a.75.75 0 0 1-.572-1.235l9-10.5a.75.75 0 0 1 .937-.17Z"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-xl font-bold text-slate-900">
                    {{ $title }}
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    {{ $description }}
                </p>

                <span class="mt-5 inline-flex items-center font-semibold text-blue-600">
                    Ver productos
                    <span class="ml-2 transition group-hover:translate-x-1">→</span>
                </span>
            </a>

        @endforeach

    </div>
</section>

<section id="productos" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-6">

        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="font-semibold text-blue-600">
                    Productos destacados
                </p>

                <h2 class="mt-2 text-4xl font-black tracking-tight text-slate-900">
                    Los más elegidos
                </h2>

                <p class="mt-3 max-w-2xl text-slate-600">
                    Una selección de materiales eléctricos para instalaciones residenciales,
                    comerciales e industriales.
                </p>
            </div>

            <a href="#"
               class="inline-flex items-center font-semibold text-blue-600 transition hover:text-blue-700">
                Ver catálogo completo
                <span class="ml-2">→</span>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ([
                [
                    'name' => 'Cable unipolar 2,5 mm²',
                    'brand' => 'Prysmian',
                    'price' => '$ 85.000',
                    'unit' => 'Rollo de 100 metros',
                    'stock' => 'Disponible',
                ],
                [
                    'name' => 'Llave térmica bipolar 20A',
                    'brand' => 'Schneider Electric',
                    'price' => '$ 28.500',
                    'unit' => 'Por unidad',
                    'stock' => 'Disponible',
                ],
                [
                    'name' => 'Disyuntor diferencial 40A',
                    'brand' => 'Sica',
                    'price' => '$ 47.900',
                    'unit' => 'Por unidad',
                    'stock' => 'Últimas unidades',
                ],
                [
                    'name' => 'Reflector LED 50W',
                    'brand' => 'Philips',
                    'price' => '$ 32.400',
                    'unit' => 'Por unidad',
                    'stock' => 'Disponible',
                ],
            ] as $product)

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                    <div class="relative flex aspect-square items-center justify-center bg-slate-100 p-8">

                        <span class="absolute left-4 top-4 rounded-full bg-blue-600 px-3 py-1 text-xs font-bold text-white">
                            Destacado
                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.3"
                             class="h-28 w-28 text-slate-300 transition duration-300 group-hover:scale-110 group-hover:text-blue-500">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6.75 3.75h10.5v16.5H6.75zM9 7.5h6M9 10.5h6M9 15h2.25"/>
                        </svg>
                    </div>

                    <div class="p-5">

                        <p class="text-sm font-semibold text-blue-600">
                            {{ $product['brand'] }}
                        </p>

                        <h3 class="mt-2 min-h-14 text-lg font-bold leading-6 text-slate-900">
                            {{ $product['name'] }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $product['unit'] }}
                        </p>

                        <div class="mt-5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xl font-black text-slate-900">
                                    {{ $product['price'] }}
                                </p>

                                <p class="mt-1 text-xs font-semibold text-emerald-600">
                                    {{ $product['stock'] }}
                                </p>
                            </div>

                            <button type="button"
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white transition hover:bg-blue-700"
                                    aria-label="Agregar al carrito">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.8"
                                     stroke="currentColor"
                                     class="h-5 w-5">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M2.25 3h1.386a1.5 1.5 0 0 1 1.45 1.114L5.61 6H19.5l-1.5 7.5H7.125M9 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm8.25 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                                </svg>

                            </button>
                        </div>

                    </div>
                </article>

            @endforeach

        </div>
    </div>
</section>

<section id="marcas" class="border-y border-slate-200 bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">
            <p class="font-semibold text-blue-600">
                Calidad garantizada
            </p>

            <h2 class="mt-2 text-4xl font-black tracking-tight text-slate-900">
                Trabajamos con las mejores marcas
            </h2>

            <p class="mx-auto mt-3 max-w-2xl text-slate-600">
                Productos originales y respaldo de fabricantes reconocidos
                en el mercado eléctrico.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">

            @foreach ([
                'Schneider',
                'Prysmian',
                'Sica',
                'Kalop',
                'Cambre',
                'Philips',
            ] as $brand)

                <div class="flex min-h-28 items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 text-center shadow-sm transition hover:border-blue-300 hover:shadow-md">

                    <span class="text-lg font-extrabold tracking-tight text-slate-500">
                        {{ $brand }}
                    </span>

                </div>

            @endforeach

        </div>
    </div>
</section>

<section id="contacto" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-6">

        <div class="relative overflow-hidden rounded-3xl bg-blue-600 px-8 py-14 text-white shadow-xl sm:px-14 lg:px-16">

            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-blue-400/30"></div>

            <div class="relative grid gap-10 lg:grid-cols-2 lg:items-center">

                <div>
                    <p class="font-semibold text-blue-100">
                        Atención personalizada
                    </p>

                    <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">
                        ¿Necesitás cotizar una obra o instalación?
                    </h2>

                    <p class="mt-5 max-w-xl text-lg leading-8 text-blue-100">
                        Enviá tu lista de materiales y nuestro equipo comercial preparará
                        una cotización adaptada a tu proyecto.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="https://wa.me/5491100000000"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 font-bold text-blue-700 transition hover:bg-blue-50"
                        >
                            Consultar por WhatsApp
                        </a>

                        <a
                            href="mailto:ventas@electroshop.com"
                            class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-6 py-3 font-bold text-white transition hover:bg-white/20"
                        >
                            Enviar un correo
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/20 bg-white/10 p-7 backdrop-blur">

                    <h3 class="text-xl font-bold">
                        Información comercial
                    </h3>

                    <dl class="mt-6 space-y-5">

                        <div>
                            <dt class="text-sm font-semibold text-blue-200">
                                Horario de atención
                            </dt>
                            <dd class="mt-1 font-medium">
                                Lunes a viernes de 8:00 a 18:00
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-semibold text-blue-200">
                                Correo
                            </dt>
                            <dd class="mt-1 font-medium">
                                ventas@electroshop.com
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-semibold text-blue-200">
                                Envíos
                            </dt>
                            <dd class="mt-1 font-medium">
                                Capital Federal, Gran Buenos Aires y todo el país
                            </dd>
                        </div>

                    </dl>

                </div>

            </div>
        </div>

    </div>
</section>


@endsection
