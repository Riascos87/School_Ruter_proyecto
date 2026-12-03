<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Actualizar contraseña
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Usa una contraseña larga y segura para proteger tu cuenta.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Contraseña actual" />
            <div class="relative"><x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full pr-14" autocomplete="current-password" /><button class="sr-password-toggle" type="button" data-password-toggle="update_password_current_password">Ver</button></div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Nueva contraseña" />
            <div class="relative"><x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full pr-14" autocomplete="new-password" /><button class="sr-password-toggle" type="button" data-password-toggle="update_password_password">Ver</button></div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Confirmar contraseña" />
            <div class="relative"><x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full pr-14" autocomplete="new-password" /><button class="sr-password-toggle" type="button" data-password-toggle="update_password_password_confirmation">Ver</button></div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Guardar</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >Cambios guardados.</p>
            @endif
        </div>
    </form>
</section>
