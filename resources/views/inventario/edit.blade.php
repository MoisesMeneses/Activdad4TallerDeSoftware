<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Inventario') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-4xl mx-auto bg-gray-100 rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-bold mb-2">Editar Inventario</h3>
            <form action="{{ route('ambiente.inventario.update', ['ambiente' => $ambiente->id, 'inventario' => $inventario->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $inventario->nombre) }}" class="mt-1 block
                        w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="proveedor" class="block text-sm font-medium text-gray-700">Proveedor</label>
                        <input type="text" id="proveedor" name="proveedor" value="{{ old('proveedor', $inventario->proveedor) }}" class="mt-1 block
                        w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('descripcion', $inventario->descripcion) }}</textarea>
                    </div>
                    <div>
                        <label for="cantidad" class="block text-sm font-medium text-gray-700">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', $inventario->cantidad) }}" class="mt-1 block
                        w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Actualizar Inventario</button>
                        <a href="{{ route('ambiente.inventario.index', $ambiente->id) }}" class="inline-block px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4">Detalles del Ambiente</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="font-semibold">Código:</span> {{ $ambiente->codigo ?? '-' }}
                        </div>
                        <div>
                            <span class="font-semibold">Nombre:</span> {{ $ambiente->nombre ?? '-' }}
                        </div>
                        <div class="md:col-span-3">
                            <span class="font-semibold">Descripción:</span> {{ $ambiente->descripcion ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>