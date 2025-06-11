<div class="flex h-screen bg-gray-100 ">
    <!-- Sidebar -->
    <div class="md:min-w-52  bg-blue-950 border-r border-gray-200">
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
        <div class="border-t py-4  border-b">
            <div class="text-gray-50 font-semibold">{{ Auth::user()->nombre_completo }}</div>
            <div class="text-green-600 text-sm font-bold">{{ Auth::user()->rol }}</div>    
        </div>
        <nav class="flex flex-col space-y-2 mt-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Inicio') }}
            </x-nav-link>
            <!-- Puedes agregar más enlaces aquí -->
            <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')">
                <span class="icon-[mdi--user] mr-2"></span>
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
    <div class="">
        @yield('content')
    </div>
</div>