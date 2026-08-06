@extends('layouts.public')

@section('title', 'Inicio')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-24">

    <div class="grid lg:grid-cols-2 gap-16 items-center">

        <div>

            <h1 class="text-6xl font-black leading-tight">

                Materiales eléctricos para profesionales.

            </h1>

            <p class="mt-8 text-xl text-slate-600">

                Catálogo online con miles de productos, stock en tiempo real
                y gestión completa para tu negocio.

            </p>

            <div class="mt-10 flex gap-4">

			<a href="#"
			   class="btn-primary">

				Ver catálogo

		</a>

		<a href="{{ route('login') }}"
		   class="btn-secondary">

			Ingresar

		</a>

            </div>

        </div>

       <div class="card p-12 flex items-center justify-center">

    <div class="text-center">

        <div class="text-7xl">

            ⚡

        </div>

        <h3 class="text-3xl font-bold mt-6">

            ElectroShop ERP

        </h3>

        <p class="text-slate-500 mt-3">

            Sistema profesional para venta de materiales eléctricos.

        </p>

    </div>

</div>

        </div>

    </div>

</section>

<section class="max-w-7xl mx-auto px-6 py-20">

    <h2 class="text-4xl font-bold text-center mb-14">

        ¿Por qué elegir ElectroShop?

    </h2>

    <div class="grid md:grid-cols-3 gap-8">

        <x-feature-card
            icon="⚡"
            title="Miles de Productos">

            Encontrá cables, térmicas, iluminación y todo lo necesario para tu instalación.

        </x-feature-card>

        <x-feature-card
            icon="📦"
            title="Stock en Tiempo Real">

            Conocé la disponibilidad de cada producto antes de comprar.

        </x-feature-card>

        <x-feature-card
            icon="🚚"
            title="Entrega Rápida">

            Preparado para envíos a todo el país y retiro en sucursal.

        </x-feature-card>

    </div>

</section>
@endsection