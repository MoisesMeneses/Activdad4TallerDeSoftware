<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Registrar Atraso de Estudiante</h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-8 bg-white shadow-md p-6 rounded">
        <form action="{{ route('asistencia_estudiantes.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Selector de curso -->
            <div>
                <label class="font-bold">Curso:</label>
                <select name="curso" id="curso" class="w-full border rounded px-3 py-2">
                    <option value="">Seleccione un curso</option>
                    @foreach ($cursos as $curso)
                        <option value="{{ $curso->id }}">{{ $curso->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Selector de estudiante con buscador -->
            <div>
                <label class="font-bold">Estudiante:</label>
                <input type="text" id="searchEstudiante" class="w-full border rounded px-3 py-2" placeholder="Buscar por nombre o apellido">
                <select name="id_estudiante" id="estudiantes" class="w-full border rounded px-3 py-2">
                     <option value="">Seleccione un estudiante</option>
                </select>
            </div>

            <!-- Estado de asistencia -->
            <div>
                <label class="font-bold">Estado:</label>
                <select name="estado" required class="w-full border rounded px-3 py-2">
                    <option value="Atraso">Atraso</option>
                    <option value="Falta">Falta</option>
                    <option value="Permiso">Permiso</option>
                </select>
            </div>

            <!-- Uniforme -->
            <div>
                <label class="font-bold">Uniforme:</label>
                <select name="uniforme" required class="w-full border rounded px-3 py-2">
                    <option value="1">Sí</option>
                    <option value="0">No</option>
                </select>
            </div>

            <!-- Motivo -->
            <div>
                <label class="font-bold">Motivo:</label>
                <select name="motivo" class="w-full border rounded px-3 py-2">
                    <option value="">Seleccione un motivo (Opcional)</option>
                    <option value="Tráfico">Tráfico</option>
                    <option value="Enfermedad">Enfermedad</option>
                    <option value="Problemas familiares">Problemas familiares</option>
                    <option value="Cita médica">Cita médica</option>
                    <option value="Clima">Clima</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <!-- Observación -->
            <div>
                <label class="font-bold">Observación:</label>
                <textarea name="observacion" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <!-- Botón de guardar -->
            <button class="bg-green-700 text-white px-4 py-2 rounded">Registrar Atraso</button>
            <a href="{{ route('asistencia_estudiantes.index') }}" class="bg-gray-300 px-4 py-2 rounded">Cancelar</a>
        </form>
    </div>
</x-app-layout>

<script>
document.getElementById('curso').addEventListener('change', function() {
    cargarEstudiantes(this.value, '');
});

document.getElementById('searchEstudiante').addEventListener('input', function() {
    const cursoId = document.getElementById('curso').value;
    cargarEstudiantes(cursoId, this.value);
});

function cargarEstudiantes(cursoId, searchTerm) {
    const selectEstudiantes = document.getElementById('estudiantes');
    selectEstudiantes.innerHTML = '<option value="">Cargando...</option>';

    fetch(`{{ route('get.curso.estudiante') }}?curso=${cursoId}&search=${searchTerm}`)
        .then(response => {
            if (!response.ok) throw new Error('Error en la solicitud AJAX');
            return response.json();
        })
        .then(data => {
            selectEstudiantes.innerHTML = '<option value="">Seleccione un estudiante</option>';
            
            if (!Array.isArray(data) || data.length === 0) {
                selectEstudiantes.innerHTML += '<option value="">No se encontraron estudiantes</option>';
                return;
            }

            data.forEach(estudiante => {
                const nombreCompleto = `${estudiante.nombres} ${estudiante.apell_paterno} ${estudiante.apell_materno}`;
                selectEstudiantes.innerHTML += `<option value="${estudiante.id}">${nombreCompleto}</option>`;
            });
        })
        .catch(error => {
            console.error('Error al cargar estudiantes:', error);
            selectEstudiantes.innerHTML = '<option value="">Error al cargar datos</option>';
        });
}
</script>