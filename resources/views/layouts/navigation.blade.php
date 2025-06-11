<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <div class="w-64 bg-blue-950 border-r border-gray-200">
        <!-- Logo -->
        <div class="flex items-center justify-start h-14">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <x-application-logo class=" w-auto  fill-current text-gray-800" />
                <div class="text-white flex-1 text-left">
                    <!-- Nombre del colegio en 2 lineas-->
                    <h1 class="text-white text-lg font-bold">
                        Colegio
                    </h1>
                    <h2 class="text-white text-sm font-semibold">
                        "31 de Octubre C"
                    </h2>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        

        <!-- User Info & Dropdown -->
        <div class="border-t pt-4">
            <div class="text-gray-800 font-semibold">{{ Auth::user()->nombre_completo }}</div>
            <div class="text-green-800 text-sm font-bold">{{ Auth::user()->rol }}</div>

            <x-dropdown align="right" width="48" class="mt-2">
                <x-slot name="trigger">
                    <button class="text-sm text-gray-600 hover:text-gray-800 mt-2">
                        {{ __('Opciones') }}
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Perfil') }}
                    </x-dropdown-link>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Cerrar sesión') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
        <nav class="flex flex-col space-y-2 mt-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Inicio') }}
            </x-nav-link>
            <!-- Puedes agregar más enlaces aquí -->
            <x-nav-link :href="route('usuarios')" :active="request()->routeIs('usuarios')">
                {{ __('Usuarios') }}
            </x-nav-link>
           <x-nav-link :href="route('docentes.index')" :active="request()->routeIs('docentes.*')">
                {{ __('Docentes') }}
            </x-nav-link>
            <x-nav-link :href="route('curso.estudiantes.index',1)" :active="request()->routeIs('curso.estudiantes.*')">
                {{ __('Estudiantes') }}
            </x-nav-link>
            <x-nav-link :href="route('inventario')" :active="request()->routeIs('inventario')">
                {{ __('Inventario') }}
            </x-nav-link>
            <x-nav-link :href="route('vernotas')" :active="request()->routeIs('vernotas')">
                {{ __('Ver Notas') }}
            </x-nav-link>
            <x-nav-link :href="route('curso.horario.lista_cursos')" :active="request()->routeIs('curso.horario.*')">
                {{ __('Horarios') }}
            </x-nav-link>
            <x-nav-link :href="route('atrasos_estudiantes')" :active="request()->routeIs('atrasos_estudiantes')">
                {{ __('Atrasos Estudiantes') }}
            </x-nav-link>
        </nav>
    </div>

    <!-- Contenido principal -->
    <div class="flex-1 p-1">
        @yield('content')
    </div>
</div>