<nav class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-16">

            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                ⚡ ElectroShop ERP
            </a>

            <div class="space-x-6">

                <a href="#" class="hover:text-blue-600">Inicio</a>

                <a href="#" class="hover:text-blue-600">Productos</a>

                <a href="#" class="hover:text-blue-600">Categorías</a>

                <a href="#" class="hover:text-blue-600">Contacto</a>

                @auth

                    <a href="{{ route('dashboard') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Panel
                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Ingresar
                    </a>

                @endauth

            </div>

        </div>

    </div>
</nav>