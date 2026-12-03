<x-guest-layout>
    <h1>Crea tu cuenta</h1><p class="mb-6 text-sm text-gray-600">Completa los datos del perfil para unirte a la comunidad escolar.</p>
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">Revisa la información ingresada:</p>
            <ul class="mt-2 list-disc ps-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">@csrf
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><x-input-label for="name" value="Nombres"/><x-text-input id="name" class="mt-1 block w-full" name="name" :value="old('name')" required autofocus/><x-input-error :messages="$errors->get('name')"/></div>
            <div><x-input-label for="last_name" value="Apellidos"/><x-text-input id="last_name" class="mt-1 block w-full" name="last_name" :value="old('last_name')" required/><x-input-error :messages="$errors->get('last_name')"/></div>
            <div><x-input-label for="document_type" value="Tipo de documento"/><select id="document_type" name="document_type" class="mt-1 block w-full" required><option value="">Selecciona</option><option value="cc">Cédula de ciudadanía</option><option value="ce">Cédula de extranjería</option><option value="pasaporte">Pasaporte</option><option value="rc">Registro civil</option></select><x-input-error :messages="$errors->get('document_type')"/></div>
            <div><x-input-label for="document" value="Documento"/><x-text-input id="document" class="mt-1 block w-full" name="document" :value="old('document')" inputmode="numeric" pattern="[0-9]{6,10}" aria-describedby="document-help" required/><p id="document-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa entre 6 y 10 dígitos, sin espacios ni letras.</p><x-input-error :messages="$errors->get('document')"/></div>
            <div><x-input-label for="role" value="Rol"/><select id="role" name="role" class="mt-1 block w-full" required><option value="">Selecciona</option><option value="guardian" @selected(old('role') === 'guardian')>Acudiente</option><option value="driver" @selected(old('role') === 'driver')>Conductor</option><option value="monitor" @selected(old('role') === 'monitor')>Monitor</option><option value="administrator" @selected(old('role') === 'administrator')>Solicitar cuenta de administrador</option></select><x-input-error :messages="$errors->get('role')"/><p id="administrator_role_help" class="mt-1 hidden text-xs text-amber-700">La solicitud quedará pendiente. Solo otro administrador activo puede aprobarla y no tendrás acceso antes de su aprobación.</p></div>
            <div><x-input-label for="age" value="Edad (18 a 75 años)"/><x-text-input id="age" class="mt-1 block w-full" type="number" name="age" :value="old('age')" min="18" max="75" aria-describedby="age-help" required/><p id="age-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa un número entero entre 18 y 75.</p><x-input-error :messages="$errors->get('age')"/></div>
            <div id="address_field" class="md:col-span-2"><x-input-label for="address" value="Dirección"/><x-text-input id="address" class="mt-1 block w-full" name="address" :value="old('address')" data-required-for-role="guardian"/><x-input-error :messages="$errors->get('address')"/></div>
            <div><x-input-label for="phone" value="Teléfono"/><x-text-input id="phone" class="mt-1 block w-full" name="phone" :value="old('phone')" inputmode="numeric" pattern="[0-9]{10}" aria-describedby="phone-help" required/><p id="phone-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa exactamente 10 dígitos, sin espacios ni letras.</p><x-input-error :messages="$errors->get('phone')"/></div>
            <div><x-input-label for="email" value="Correo electrónico"/><x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" aria-describedby="email-help" required/><p id="email-help" class="sr-field-hint mt-1 text-xs text-slate-500">Usa un formato como nombre@dominio.com.</p><x-input-error :messages="$errors->get('email')"/></div>
            <div><x-input-label for="password" value="Contraseña"/><div class="relative"><x-text-input id="password" class="mt-1 block w-full pr-14" type="password" name="password" required/><button class="sr-password-toggle" type="button" data-password-toggle="password">Ver</button></div><p class="sr-field-hint mt-1 text-xs text-slate-500">Usa al menos 8 caracteres y cumple los requisitos indicados si aparece un error.</p><x-input-error :messages="$errors->get('password')"/></div>
            <div><x-input-label for="password_confirmation" value="Confirmar contraseña"/><div class="relative"><x-text-input id="password_confirmation" class="mt-1 block w-full pr-14" type="password" name="password_confirmation" required/><button class="sr-password-toggle" type="button" data-password-toggle="password_confirmation">Ver</button></div></div>
        </div>
        <section id="driver_fields" class="mt-5 hidden rounded-xl border border-sky-100 bg-sky-50 p-4">
            <h2 class="font-bold text-blue-900">Documentos y vehículo del conductor</h2>
            <p class="mt-1 text-sm text-slate-600">Adjunta una imagen legible o PDF del documento original. Máximo 5 MB por archivo.</p>
            <div class="mt-3 grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="driver_license_document" value="Documento de la licencia de conducción" />
                    <input id="driver_license_document" type="file" name="driver_license_document" accept=".pdf,.jpg,.jpeg,.png" data-required-for-role="driver" class="mt-1 block w-full rounded border border-gray-300 bg-white p-2" />
                    <p class="mt-1 text-xs text-slate-600" data-file-name-for="driver_license_document">Ningún archivo seleccionado.</p>
                    <x-input-error :messages="$errors->get('driver_license_document')" />
                </div>
                <div>
                    <x-input-label for="school_transport_permit_document" value="Permiso de operación de ruta escolar" />
                    <input id="school_transport_permit_document" type="file" name="school_transport_permit_document" accept=".pdf,.jpg,.jpeg,.png" data-required-for-role="driver" class="mt-1 block w-full rounded border border-gray-300 bg-white p-2" />
                    <p class="mt-1 text-xs text-slate-600" data-file-name-for="school_transport_permit_document">Ningún archivo seleccionado.</p>
                    <x-input-error :messages="$errors->get('school_transport_permit_document')" />
                </div>
                <div>
                    <x-input-label for="vehicle_capacity" value="Capacidad total del vehículo" />
                    <x-text-input id="vehicle_capacity" class="mt-1 block w-full" type="number" name="vehicle_capacity" :value="old('vehicle_capacity')" min="2" max="80" data-required-for-role="driver" />
                    <p class="mt-1 text-xs text-slate-500">Incluye conductor y monitor.</p>
                    <x-input-error :messages="$errors->get('vehicle_capacity')" />
                </div>
                <div>
                    <x-input-label for="vehicle_plate" value="Placa" />
                    <x-text-input id="vehicle_plate" class="mt-1 block w-full" name="vehicle_plate" :value="old('vehicle_plate')" maxlength="12" data-required-for-role="driver" />
                    <x-input-error :messages="$errors->get('vehicle_plate')" />
                </div>
                <div>
                    <x-input-label for="vehicle_model" value="Marca y modelo" />
                    <x-text-input id="vehicle_model" class="mt-1 block w-full" name="vehicle_model" :value="old('vehicle_model')" maxlength="40" data-required-for-role="driver" />
                    <x-input-error :messages="$errors->get('vehicle_model')" />
                </div>
                <div>
                    <x-input-label for="vehicle_color" value="Color" />
                    <x-text-input id="vehicle_color" class="mt-1 block w-full" name="vehicle_color" :value="old('vehicle_color')" maxlength="40" data-required-for-role="driver" />
                    <x-input-error :messages="$errors->get('vehicle_color')" />
                </div>
                <div>
                    <x-input-label for="vehicle_engine_number" value="Número de motor" />
                    <x-text-input id="vehicle_engine_number" class="mt-1 block w-full" name="vehicle_engine_number" :value="old('vehicle_engine_number')" maxlength="60" data-required-for-role="driver" />
                    <x-input-error :messages="$errors->get('vehicle_engine_number')" />
                </div>
                <div>
                    <x-input-label for="vehicle_chassis_number" value="Número de chasis" />
                    <x-text-input id="vehicle_chassis_number" class="mt-1 block w-full" name="vehicle_chassis_number" :value="old('vehicle_chassis_number')" maxlength="60" data-required-for-role="driver" />
                    <x-input-error :messages="$errors->get('vehicle_chassis_number')" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="vehicle_description" value="Otras especificaciones" />
                    <textarea id="vehicle_description" name="vehicle_description" rows="2" maxlength="300" class="mt-1 block w-full rounded-md border-gray-300">{{ old('vehicle_description') }}</textarea>
                    <x-input-error :messages="$errors->get('vehicle_description')" />
                </div>
            </div>
        </section>
        <section id="student_fields" class="mt-5 hidden rounded-xl border border-green-100 bg-green-50 p-4">
            <h2 class="font-bold text-green-900">Perfil del estudiante</h2>
            <p class="mt-1 text-xs text-slate-600">Se creará su cuenta independiente junto con la del acudiente.</p>
            <div class="mt-3 grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="student_name" value="Nombres del estudiante" />
                    <x-text-input id="student_name" class="mt-1 block w-full" name="student_name" :value="old('student_name')" data-required-for-role="guardian" />
                    <x-input-error :messages="$errors->get('student_name')" />
                </div>
                <div>
                    <x-input-label for="student_last_name" value="Apellidos del estudiante" />
                    <x-text-input id="student_last_name" class="mt-1 block w-full" name="student_last_name" :value="old('student_last_name')" data-required-for-role="guardian" />
                    <x-input-error :messages="$errors->get('student_last_name')" />
                </div>
                <div>
                    <x-input-label for="student_document_type" value="Tipo de documento" />
                    <select id="student_document_type" name="student_document_type" class="mt-1 block w-full" data-required-for-role="guardian">
                        <option value="ti" @selected(old('student_document_type') === 'ti')>Tarjeta de identidad</option>
                        <option value="rc" @selected(old('student_document_type') === 'rc')>Registro civil</option>
                        <option value="cc" @selected(old('student_document_type') === 'cc')>Cédula</option>
                        <option value="ce" @selected(old('student_document_type') === 'ce')>Cédula de extranjería</option>
                        <option value="pasaporte" @selected(old('student_document_type') === 'pasaporte')>Pasaporte</option>
                    </select>
                    <x-input-error :messages="$errors->get('student_document_type')" />
                </div>
                <div>
                    <x-input-label for="student_document" value="Documento" />
                    <x-text-input id="student_document" class="mt-1 block w-full" name="student_document" :value="old('student_document')" inputmode="numeric" pattern="[0-9]{6,10}" aria-describedby="student-document-help" data-required-for-role="guardian" />
                    <p id="student-document-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa entre 6 y 10 dígitos, sin espacios ni letras.</p>
                    <x-input-error :messages="$errors->get('student_document')" />
                </div>
                <div>
                    <x-input-label for="student_age" value="Edad (5 a 18 años)" />
                    <x-text-input id="student_age" class="mt-1 block w-full" type="number" name="student_age" :value="old('student_age')" min="5" max="18" aria-describedby="student-age-help" data-required-for-role="guardian" />
                    <p id="student-age-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa un número entero entre 5 y 18.</p>
                    <x-input-error :messages="$errors->get('student_age')" />
                </div>
                <div>
                    <x-input-label for="student_email" value="Correo del estudiante" />
                    <x-text-input id="student_email" class="mt-1 block w-full" type="email" name="student_email" :value="old('student_email')" aria-describedby="student-email-help" data-required-for-role="guardian" />
                    <p id="student-email-help" class="sr-field-hint mt-1 text-xs text-slate-500">Usa un formato como nombre@dominio.com.</p>
                    <x-input-error :messages="$errors->get('student_email')" />
                </div>
                <div>
                    <x-input-label for="student_password" value="Contraseña del estudiante" />
                    <div class="relative">
                        <x-text-input id="student_password" class="mt-1 block w-full pr-14" type="password" name="student_password" data-required-for-role="guardian" />
                        <button class="sr-password-toggle" type="button" data-password-toggle="student_password">Ver</button>
                    </div>
                    <x-input-error :messages="$errors->get('student_password')" />
                </div>
                <div>
                    <x-input-label for="student_password_confirmation" value="Confirmar contraseña" />
                    <div class="relative">
                        <x-text-input id="student_password_confirmation" class="mt-1 block w-full pr-14" type="password" name="student_password_confirmation" data-required-for-role="guardian" />
                        <button class="sr-password-toggle" type="button" data-password-toggle="student_password_confirmation">Ver</button>
                    </div>
                </div>
            </div>
        </section>
        <div class="mt-6 flex items-center justify-between"><a class="text-sm font-bold text-blue-700" href="{{ route('login') }}">Ya tengo cuenta</a><x-primary-button>Registrarme</x-primary-button></div>
    </form>
</x-guest-layout>
