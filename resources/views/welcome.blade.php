<x-login-layout>
    <div class="contenedor-central">
        <div class="encabezado">
            <div class="logo-texto">
                <img src="{{ asset('image/logo-escudo.png') }}" alt="Escudo Colegio">
                <div class="nombre-colegio">
                    <div>Colegio</div>
                    <div>31 de Octubre "C"</div>
                </div>
            </div>
            <div class="lema">
                <div>“Disciplina, estudio y deporte”</div>
                <div>¡Adelante 31 de Octubre!</div>
            </div>
        </div>

        <div class="centro">
            <a href="{{ route('login') }}" class="boton-acceder">ACCEDER</a>
        </div>

        <div class="footer">
            © 2026
        </div>
    </div>

</x-login-layout>