<header class="bg-white shadow">
    <div class="mx-auto h-14 flex items-center bg-blue-950 justify-between">
        <div class="flex items-center space-x-2 pl-4">
            <div class="text-white">
                <span class="icon-[mdi--menu] cursor-pointer text-xl"></span>
            </div>
            <div class="text-gray-50 font-semibold text-xl  leading-tight pb-1">
                @if (isset($header))
                    {{ $header }}
                @else
                    </div>
                    <h1 class="text-xl font-semibold text-gray-50 leading-tight">
                    Dashboard
                    </h1>
                @endif
            </div>
        </div>
        <div class="pr-4">
            <x-dropdown align="right" width="48" class="mt-2">
                <x-slot name="trigger">
                    <button class="text-sm text-gray-50 hover:text-gray-200 hover:bg-gray-600 py-2 font-bold items-center flex space-x-2">
                        <span class="icon-[mdi--account] text-lg"></span>
                        <span>
                            {{ __('Perfil') }}
                        </span>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        <span class="icon-[mdi--account-circle] text-lg"></span>
                        {{ __('Perfil') }}
                    </x-dropdown-link>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            <span class="icon-[mdi--logout] text-lg"></span>
                            {{ __('Cerrar sesión') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>