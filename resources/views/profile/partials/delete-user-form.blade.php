<section class="space-y-4">
    <header><h2 class="text-lg font-bold text-gray-900">Desactivar mi cuenta</h2><p class="mt-1 text-sm text-gray-600">Tu información se conserva y la cuenta quedará inactiva. Un administrador podrá reactivarla o eliminarla definitivamente si corresponde.</p></header>
    <form method="post" action="{{ route('profile.destroy') }}" class="flex flex-wrap items-end gap-3">@csrf @method('delete')
        <div><x-input-label for="password" value="Confirma tu contraseña"/><div class="relative"><x-text-input id="password" name="password" type="password" class="mt-1 block w-full pr-14" required/><button class="sr-password-toggle" type="button" data-password-toggle="password">Ver</button></div><x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2"/></div>
        <x-danger-button>Desactivar cuenta</x-danger-button>
    </form>
</section>
