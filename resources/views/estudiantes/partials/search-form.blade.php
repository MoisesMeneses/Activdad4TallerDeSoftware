

<form action="#" method="GET" class="mb-4 flex" id="search-form">
    <div class="flex items-center space-x-4">
        <x-input-label for="curso_id" :value="__('Selecciona el curso')" class="font-semibold text-gray-700" />
        <select name="curso_id" id="curso_id">
            @foreach ($cursos as $curso)
                <option 
                    value="{{ route('curso.estudiantes.index', $curso->id) }}" 
                    {{ request()->route('curso')->id == $curso->id ? 'selected' : '' }}
                >
                    {{ $curso->nombre }}
                </option>
            @endforeach
        </select>
        <script>
            document.getElementById('curso_id').addEventListener('change', function() {
                if (this.value) {
                    window.location.href = this.value;
                }
            });
        </script>
    </div>
</form>