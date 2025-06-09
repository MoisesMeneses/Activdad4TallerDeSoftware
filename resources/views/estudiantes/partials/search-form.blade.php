

<form action="{{ route('estudiantes.index') }}" method="GET" class="mb-4 flex" id="search-form">
    <div class="flex items-center space-x-4">
        <x-input-label for="curso_id" :value="__('Selecciona el curso')" class="font-semibold text-gray-700" />
        <select name="curso_id" id="curso_id" onchange="document.getElementById('search-form').submit()">
            @if (!request()->has('curso_id'))
                <option value="" selected disabled>-- Selecciona un curso --</option>
            @endif
            @foreach ($cursos as $curso)
                <option 
                    value="{{ $curso->id }}"
                    {{ request('curso_id') == $curso->id ? 'selected' : '' }}
                >
                    {{ $curso->nombre }}
                </option>
            @endforeach
        </select>
    </div>
</form>