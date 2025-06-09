<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf


        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <!-- Select con la lista de personal(ci+nombres) -->
            <x-input-label for="personal_ci" :value="__('Personal')" />
            <select name="personal_ci" id="personal_ci" class="block mt-1 w-full">
                <option value="" disabled selected>Seleccione un personal</option>
                @foreach($personas as $personal)
                    <option value="{{ $personal->ci }}">{{ $personal->ci }} - {{ $personal->nombres }}</option>
                @endforeach
            </select>
        </div>

        @php
            // Imprimir todos los errores de validación
            if ($errors->any()) {
                echo '<div class="mt-4 text-red-600">';
                foreach ($errors->all() as $error) {
                    echo '<p>' . $error . '</p>';
                }
                echo '</div>';
            }
        @endphp

        <div class="mt-4">
            <!-- Select con la lista de roles -->
            <x-input-label for="rol_id" :value="__('Rol')" />
            <select name="rol_id" id="rol_id" class="block mt-1 w-full">
                <option value="" disabled selected>Seleccione un rol</option>
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}">{{ $rol->id.'-'.$rol->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        
    </form>
</x-guest-layout>
