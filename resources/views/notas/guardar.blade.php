<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Notas Guardadas</h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <p class="text-green-700 font-bold text-lg">Las notas han sido guardadas correctamente.</p>

        <a href="{{ route('notas.seleccionar') }}" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Volver a Selección</a>
    </div>
</x-app-layout>