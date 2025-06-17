<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Asistencias de {{ $personal->nombres }} {{ $personal->apell_paterno }}
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-6">
        @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if (session('warning'))
        <div class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
            {{ session('warning') }}
        </div>
        @endif

        @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <div class="mb-4 flex gap-4">
            <form action="{{ route('asistencia.entrada', $personal->ci) }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    🟢 Registrar Entrada
                </button>
            </form>

            <form action="{{ route('asistencia.salida', $personal->ci) }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    🔵 Registrar Salida
                </button>
            </form>
        </div>

        <table class="min-w-full bg-white shadow border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4">Fecha</th>
                    <th class="py-2 px-4">Hora Ingreso</th>
                    <th class="py-2 px-4">Hora Salida</th>
                    <th class="py-2 px-4">Minutos de Atraso</th>
                    <th class="py-2 px-4">Abandono</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($asistencias as $asistencia)
                <tr class="border-t">
                    <td class="py-2 px-4">{{ $asistencia->fecha }}</td>
                    <td class="py-2 px-4">{{ $asistencia->hora_ingreso }}</td>
                    <td class="py-2 px-4">{{ $asistencia->hora_salida ?? '-' }}</td>
                    <td class="py-2 px-4">{{ $asistencia->minutos_atraso }}</td>
                    <td class="py-2 px-4">{{ $asistencia->abandono ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>