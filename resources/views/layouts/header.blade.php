<header class="bg-white shadow">
    <div class="mx-auto h-14 flex items-center bg-blue-950">
        <div class="">
            -
        </div>
        <div class="text-gray-50 font-semibold text-xl  leading-tight">
            @if (isset($header))
            {{ $header }}
            @else
        </div>
            <h1 class="text-xl font-semibold text-gray-50 leading-tight">
                Dashboard
            </h1>
        @endif
    </div>
</header>