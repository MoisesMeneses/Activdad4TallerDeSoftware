{{-- filepath: c:\laragon\www\proyecto_escuela\resources\views\inventario\index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2>
            {{ __('Inventario') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-4xl mx-auto bg-gray-100 rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-2">Ambiente</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <span class="font-semibold">Código:</span> {{ $ambiente->codigo ?? '-' }}
                </div>
                <div>
                    <span class="font-semibold">Nombre:</span> {{ $ambiente->nombre ?? '-' }}
                </div>
                <a href="{{ route('reporte.inventario.pdf', ['ambiente_id' => $ambiente->id]) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block">
                    📄 Exportar PDF
                </a>
                <!--
                <div class="md:col-span-3">
                    <span class="font-semibold">Descripción:</span> {{ $ambiente->descripcion ?? '-' }}
                </div>
                -->
            </div>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('ambiente.inventario.create', ['ambiente' => $ambiente->id]) }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm font-semibold">Añadir Item</a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Proveedor</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Descripción</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cantidad</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($items as $item)
                                <tr>
                                    <td class="px-4 py-2">{{ $item->id }}</td>
                                    <td class="px-4 py-2">{{ $item->nombre }}</td>
                                    <td class="px-4 py-2">{{ $item->proveedor }}</td>
                                    <td class="px-4 py-2">{{ $item->descripcion }}</td>
                                    <td class="px-4 py-2">{{ $item->cantidad }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="{{ route('ambiente.inventario.edit', ['ambiente'=>$ambiente->id, 'inventario'=>$item->id]) }}" class="inline-block px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-xs">Editar</a>
                                        <form action="{{ route('ambiente.inventario.destroy', ['ambiente'=>$ambiente->id, 'inventario'=>$item->id]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este inventario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-2 text-center text-gray-500">No hay inventario registrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>