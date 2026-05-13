<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('inicio') }}" class="font-bold text-xl text-gray-800">
                        Café Funcional
                    </a>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('inicio') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-900">Inicio</a>
                    <a href="{{ route('menu') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500">Menú</a>
                    <a href="{{ route('nosotros') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500">Nosotros</a>
                    <a href="{{ route('contacto') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500">Contacto</a>
                    @auth
                    <a href="{{ route('mensajes') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500">Mensajes</a>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @guest
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 mr-4">Login</a>
                    <a href="{{ route('register') }}" class="text-sm text-gray-700">Registro</a>
                @endguest

                @auth
                    <span class="text-sm text-gray-700 mr-4">{{ Auth::user()->name ?? '' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500">Cerrar sesión</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>