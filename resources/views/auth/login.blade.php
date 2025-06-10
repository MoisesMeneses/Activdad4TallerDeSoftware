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
            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <h2 class="login-title">Iniciar Sesión</h2>

                <div>
                    <label for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" />
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-me">
                    <label>
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                </div>

                <div>
                    <button type="submit" class="boton-login">Ingresar</button>
                </div>
            </form>
        </div>

        <div class="footer">
            © 2025
        </div>
    </div>
</x-login-layout>