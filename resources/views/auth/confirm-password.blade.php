<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Esta es una sección segura. Confirma tu contraseña para continuar.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Contraseña" />

            <div class="relative">
                <x-text-input id="password" class="block mt-1 w-full pr-14"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <button class="sr-password-toggle" type="button" data-password-toggle="password">Ver</button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                Confirmar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
