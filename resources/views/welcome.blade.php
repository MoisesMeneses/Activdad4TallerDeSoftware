<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Colegio 31 de Octubre C</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body class="antialiased">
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
            © 2025
        </div>
    </div>
</body>
</html>
