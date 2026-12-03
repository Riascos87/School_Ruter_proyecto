<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                {{ $schoolRoute->name }}
            </h2>

            <a href="{{ route('routes.index') }}"
                class="text-sm text-indigo-600 hover:underline">
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="mt-1 text-gray-900">{{ $schoolRoute->id }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Dirección</dt>
                        <dd class="mt-1 text-gray-900">
                            {{ $schoolRoute->direction === 'outbound'
                                ? 'Ida a la institución'
                                : 'Regreso a casa' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Institución</dt>
                        <dd class="mt-1 text-gray-900">{{ $schoolRoute->institution }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Destino</dt>
                        <dd class="mt-1 text-gray-900">{{ $schoolRoute->destination }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Horario establecido</dt>
                        <dd class="mt-1 text-gray-900">{{ $schoolRoute->departure_time?->format('H:i') }} – {{ $schoolRoute->arrival_time?->format('H:i') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Conductor</dt>
                        <dd class="mt-1 text-gray-900">
                            {{ $schoolRoute->driver?->name }}
                            {{ $schoolRoute->driver?->last_name }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Monitor</dt>
                        <dd class="mt-1 text-gray-900">
                            {{ $schoolRoute->monitor
                                ? $schoolRoute->monitor->name . ' ' . $schoolRoute->monitor->last_name
                                : 'Sin asignar' }}
                        </dd>
                    </div>

                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Recorrido</dt>
                        <dd class="mt-1 whitespace-pre-line text-gray-900">
                            {{ $schoolRoute->itinerary }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-8">
                    <h3 class="font-semibold text-gray-800">Estudiantes asignados ({{ $schoolRoute->students->count() }})</h3>

                    @if ($schoolRoute->students->isEmpty())
                        <p class="mt-2 text-sm text-gray-600">
                            Aún no hay estudiantes asignados.
                        </p>
                    @else
                        <ul class="mt-2 list-disc ps-5 text-sm text-gray-700">
                            @foreach ($schoolRoute->students as $student)
                                <li>
                                    {{ $student->name }} {{ $student->last_name }}
                                    - {{ $student->document }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <a href="{{ route('routes.edit', $schoolRoute) }}"
                    class="mt-6 inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                    Editar ruta
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
