<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Información personal
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Actualiza los datos de contacto de tu cuenta.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-4 md:grid-cols-2">
        <div>
            <x-input-label for="name" value="Nombres" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="last_name" value="Apellidos" />
            <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $user->last_name)" required autocomplete="family-name" />
            <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
        </div>

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Tu correo electrónico aún no está verificado.

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Haz clic aquí para reenviar el correo de verificación.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Enviamos un nuevo enlace de verificación a tu correo.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" value="Teléfono" />
            <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone', $user->phone)" required inputmode="numeric" pattern="[0-9]{10}" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        @if ($user->role === 'guardian')
            <div class="md:col-span-2">
                <x-input-label for="address" value="Dirección" />
                <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" required autocomplete="street-address" />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        @endif
        @if ($user->role === 'driver')
            <div>
                <x-input-label for="driver_license_document" value="Documento de licencia de conducción" />
                <input id="driver_license_document" name="driver_license_document" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full rounded border border-gray-300 p-2" />
                <p class="mt-1 text-xs text-gray-500">{{ $user->driver_license_document ? 'Documento cargado. Selecciona otro archivo para reemplazarlo.' : 'No has cargado este documento.' }} Máximo 5 MB; PDF, JPG o PNG.</p>
                <x-input-error class="mt-2" :messages="$errors->get('driver_license_document')" />
            </div>
            <div>
                <x-input-label for="school_transport_permit_document" value="Documento del permiso de ruta escolar" />
                <input id="school_transport_permit_document" name="school_transport_permit_document" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full rounded border border-gray-300 p-2" />
                <p class="mt-1 text-xs text-gray-500">{{ $user->school_transport_permit_document ? 'Documento cargado. Selecciona otro archivo para reemplazarlo.' : 'No has cargado este documento.' }} Máximo 5 MB; PDF, JPG o PNG.</p>
                <x-input-error class="mt-2" :messages="$errors->get('school_transport_permit_document')" />
            </div>
            <div>
                <x-input-label for="vehicle_capacity" value="Capacidad total del vehículo" />
                <x-text-input id="vehicle_capacity" name="vehicle_capacity" type="number" class="mt-1 block w-full" :value="old('vehicle_capacity', $user->vehicle_capacity)" required min="2" max="80" />
                <p class="mt-1 text-xs text-gray-500">Incluye conductor y monitor.</p>
                <x-input-error class="mt-2" :messages="$errors->get('vehicle_capacity')" />
            </div>
        @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Guardar cambios</x-primary-button>

            @if (session('status') === 'profile-updated')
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
