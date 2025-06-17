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
            <div class="text-green-600 text-sm font-bold">{{ Auth::user()->rol_nombre }}</div>    
        </div>
        <nav class="flex flex-col space-y-2 mt-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="icon-[mdi--home]">
                {{ __('Inicio') }}
            </x-nav-link>
            <!-- Puedes agregar más enlaces aquí -->
            @can('ver usuario')
            <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')">
                <span class="icon-[mdi--user] mr-2"></span>
                {{ __('Usuarios') }}
            </x-nav-link>
            @endcan

            @can('ver personal')
            <x-nav-link :href="route('docentes.index')" :active="request()->routeIs('docentes.*')"
            icon="icon-[mdi--teacher]">
                {{ __('Personal') }}
            </x-nav-link>
            @endcan

            @can('ver estudiante')
            <x-nav-link :href="route('curso.estudiantes.index',1)" :active="request()->routeIs('curso.estudiantes.*')"
                icon="icon-[mdi--human-child]">
                {{ __('Estudiantes') }}
            </x-nav-link>
            @endcan

            @can('ver inventario')
            <x-nav-link :href="route('ambiente.inventario.lista_cursos')" :active="request()->routeIs('ambiente.inventario.*')"
                icon="icon-[mdi--box-variant]">
                {{ __('Inventario') }}
            </x-nav-link>
            @endcan

            @can('ver nota')
            <x-nav-link :href="route('vernotas')" :active="request()->routeIs('vernotas')"
                icon="icon-[mdi--note-multiple]">
                {{ __('Ver Notas') }}
            </x-nav-link>
            @endcan

            @can('crear nota')
             <x-nav-link :href="route('notas.seleccionar')" :active="request()->routeIs('notas.seleccionar')"
                icon="icon-[mdi--note-multiple]">
                {{ __('Ingresar Notas') }}
            </x-nav-link>
            @endcan
            

            @can('ver horario')
            <x-nav-link :href="route('curso.horario.lista_cursos')" :active="request()->routeIs('curso.horario.*')"
                icon="icon-[mdi--invoice-schedule]">
    
                {{ __('Horarios') }}
            </x-nav-link>
            @endcan

            @can('ver asistencia')
            <x-nav-link :href="route('asistencia_estudiantes.index')" :active="request()->routeIs('asistencia_estudiantes.*')"
                icon="icon-[mdi--clock-alert]">
                {{ __('Atrasos Estudiantes') }}
            </x-nav-link>
            @endcan

            @can('ver curso')
            <x-nav-link :href="route('curso.index')" :active="request()->routeIs('curso.*')"
                icon="icon-[mdi--school]">
                {{ __('Cursos') }}
            </x-nav-link>
            @endcan

        </nav>
    </div>

    <!-- Contenido principal -->
    <div class="">
        @yield('content')
    </div>
</div>