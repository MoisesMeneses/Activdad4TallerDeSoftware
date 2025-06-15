<x-app-layout>

    <x-slot name="header">
        <h2 class="">
            {{ __('Inicio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="">
                    @php
                        $user = Auth::user();
                        $rol = $user->getRoleNames()->first();
                    @endphp
                    <div class="text-gray-800 text-xl">
                        @switch($rol)
                        @case('director')
                            Bienvenida, Directora
                        @break

                        @case('docente')
                            Bienvenido(a), Docente
                        @break

                        @case('admin')
                            Bienvenido, Admin
                        @break

                        @case('regente')
                            Bienvenido, Regente
                        @break

                        @case('secretaria')
                            Bienvenido, Secretaria
                        @break

                        @case('docente computacion')
                            Bienvenido(a), Docente
                        @break

                        @case('trabajador social')
                            Bienvenido(a), Trabajador(a) Social
                        @break

                        @default
                            Bienvenido(a), Usuario
                        @endswitch
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>