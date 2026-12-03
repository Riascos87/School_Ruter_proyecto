@csrf

@if (isset($schoolRoute))
    @method('PUT')
@endif

@if ($errors->any())
    <div class="mb-4 rounded border border-red-300 bg-red-50 p-4 text-red-700">
        <p class="font-semibold">Corrige los siguientes errores:</p>
        <ul class="mt-2 list-disc ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nombre de la ruta" />
        <x-text-input id="name" class="block mt-1 w-full"
            type="text" name="name"
            :value="old('name', $schoolRoute->name ?? '')"
            required maxlength="80" />
    </div>

    <div>
        <x-input-label for="direction" value="Dirección" />
        <select id="direction" name="direction" required
            class="block mt-1 w-full rounded-md border-gray-300">
            <option value="">Selecciona una dirección</option>
            <option value="outbound"
                @selected(old('direction', $schoolRoute->direction ?? '') === 'outbound')>
                Ida a la institución
            </option>
            <option value="return"
                @selected(old('direction', $schoolRoute->direction ?? '') === 'return')>
                Regreso a casa
            </option>
        </select>
    </div>

    <div>
        <x-input-label for="institution" value="Institución de destino" />
        <x-text-input id="institution" class="block mt-1 w-full"
            type="text" name="institution"
            :value="old('institution', $schoolRoute->institution ?? '')"
            required maxlength="120" />
    </div>

    <div>
        <x-input-label for="destination" value="Destino principal" />
        <x-text-input id="destination" class="block mt-1 w-full"
            type="text" name="destination"
            :value="old('destination', $schoolRoute->destination ?? '')"
            required maxlength="200" />
    </div>

    <div>
        <x-input-label for="driver_id" value="Conductor" />
        <select id="driver_id" name="driver_id" required
            class="block mt-1 w-full rounded-md border-gray-300">
            <option value="">Selecciona un conductor</option>
            @foreach ($drivers as $driver)
                <option value="{{ $driver->id }}"
                    @selected((string) old('driver_id', $schoolRoute->driver_id ?? '') === (string) $driver->id)>
                    {{ $driver->name }} {{ $driver->last_name }} - {{ $driver->document }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <x-input-label for="monitor_id" value="Monitor (opcional)" />
        <select id="monitor_id" name="monitor_id"
            class="block mt-1 w-full rounded-md border-gray-300">
            <option value="">Sin monitor asignado</option>
            @foreach ($monitors as $monitor)
                <option value="{{ $monitor->id }}"
                    @selected((string) old('monitor_id', $schoolRoute->monitor_id ?? '') === (string) $monitor->id)>
                    {{ $monitor->name }} {{ $monitor->last_name }} - {{ $monitor->document }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <x-input-label for="itinerary" value="Recorrido o paradas" />
        <textarea id="itinerary" name="itinerary" rows="5" required maxlength="2000"
            class="block mt-1 w-full rounded-md border-gray-300">{{ old('itinerary', $schoolRoute->itinerary ?? '') }}</textarea>
    </div>

    <div>
        <x-input-label for="departure_time" value="Hora de salida" />
        <x-text-input id="departure_time" class="block mt-1 w-full" type="time" name="departure_time" :value="old('departure_time', isset($schoolRoute?->departure_time) ? $schoolRoute->departure_time->format('H:i') : '')" required />
    </div>

    <div>
        <x-input-label for="arrival_time" value="Hora estimada de llegada" />
        <x-text-input id="arrival_time" class="block mt-1 w-full" type="time" name="arrival_time" :value="old('arrival_time', isset($schoolRoute?->arrival_time) ? $schoolRoute->arrival_time->format('H:i') : '')" required />
    </div>
</div>

<div class="mt-6 flex gap-3">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>

    <a href="{{ route('routes.index') }}"
        class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700">
        Cancelar
    </a>
</div>
