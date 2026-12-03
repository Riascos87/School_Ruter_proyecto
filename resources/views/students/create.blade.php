<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Registrar estudiante</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        <form method="POST" action="{{ route('students.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">@csrf
            @foreach(['name'=>'Nombres','last_name'=>'Apellidos','document'=>'Documento','address'=>'Dirección','phone'=>'Teléfono','email'=>'Correo propio'] as $field => $label)
                <div class="{{ $field === 'address' ? 'md:col-span-2' : '' }}"><x-input-label :for="$field" :value="$label" /><x-text-input :id="$field" class="mt-1 block w-full" :type="$field === 'email' ? 'email' : 'text'" :name="$field" :value="old($field)" :inputmode="in_array($field, ['document', 'phone'], true) ? 'numeric' : null" :pattern="$field === 'document' ? '[0-9]{6,10}' : ($field === 'phone' ? '[0-9]{10}' : null)" :maxlength="in_array($field, ['document', 'phone'], true) ? 10 : null" :aria-describedby="$field === 'document' ? 'student-document-help' : ($field === 'phone' ? 'student-phone-help' : ($field === 'email' ? 'student-email-help' : null))" required />
                    @if($field === 'document')
                        <p id="student-document-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa entre 6 y 10 dígitos, sin espacios ni letras.</p>
                    @elseif($field === 'phone')
                        <p id="student-phone-help" class="sr-field-hint mt-1 text-xs text-slate-500">Ingresa exactamente 10 dígitos, sin espacios ni letras.</p>
                    @elseif($field === 'email')
                        <p id="student-email-help" class="sr-field-hint mt-1 text-xs text-slate-500">Usa un formato como nombre@dominio.com.</p>
                    @endif
                    <x-input-error :messages="$errors->get($field)" class="mt-1" />
                </div>
            @endforeach
            <div><x-input-label for="document_type" value="Tipo de documento" /><select id="document_type" name="document_type" class="mt-1 block w-full rounded border-gray-300" required><option value="ti" @selected(old('document_type') === 'ti')>Tarjeta de identidad</option><option value="rc" @selected(old('document_type') === 'rc')>Registro civil</option><option value="cc" @selected(old('document_type') === 'cc')>Cédula</option><option value="ce" @selected(old('document_type') === 'ce')>Cédula de extranjería</option><option value="pasaporte" @selected(old('document_type') === 'pasaporte')>Pasaporte</option></select><x-input-error :messages="$errors->get('document_type')" class="mt-1" /></div>
            <div><x-input-label for="age" value="Edad (5 a 18 años)" /><x-text-input id="age" class="mt-1 block w-full" type="number" name="age" min="5" max="18" required /><x-input-error :messages="$errors->get('age')" /></div>
            <div><x-input-label for="password" value="Contraseña" /><div class="relative"><x-text-input id="password" class="mt-1 block w-full pr-14" type="password" name="password" required /><button class="sr-password-toggle" type="button" data-password-toggle="password">Ver</button></div><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
            <div><x-input-label for="password_confirmation" value="Confirmar contraseña" /><div class="relative"><x-text-input id="password_confirmation" class="mt-1 block w-full pr-14" type="password" name="password_confirmation" required /><button class="sr-password-toggle" type="button" data-password-toggle="password_confirmation">Ver</button></div></div>
            <div class="md:col-span-2"><x-primary-button>Crear cuenta del estudiante</x-primary-button> <a class="ms-3 text-sm text-gray-600" href="{{ route('students.index') }}">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
