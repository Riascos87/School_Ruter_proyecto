<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Rutas escolares</h2>

            <a href="{{ route('routes.create') }}" class="sr-primary">Crear ruta →</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <form method="GET" class="sr-card mb-4 flex flex-wrap items-end gap-3 p-4"><label class="grow">Buscar ruta<input name="search" value="{{ request('search') }}" class="mt-1 block w-full rounded border-gray-300" placeholder="Nombre, institución o destino"></label><label>Dirección<select name="direction" class="mt-1 block rounded border-gray-300"><option value="">Todas</option><option value="outbound" @selected(request('direction')==='outbound')>Ida</option><option value="return" @selected(request('direction')==='return')>Regreso</option></select></label><button class="sr-primary">Filtrar</button><a class="sr-quiet" href="{{ route('reports.routes.pdf', request()->only(['search','direction'])) }}">PDF filtrado</a></form>
            @if (session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="sr-card overflow-hidden">
                @if ($routes->isEmpty())
                    <p class="p-6 text-gray-600">
                        Aún no hay rutas creadas.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Ruta</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Dirección</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Conductor</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Monitor</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Horario / cupo</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($routes as $schoolRoute)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->id }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <p class="font-semibold">{{ $schoolRoute->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $schoolRoute->institution }} · {{ $schoolRoute->destination }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->direction === 'outbound'
                                                ? 'Ida a la institución'
                                                : 'Regreso a casa' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->driver?->name }}
                                            {{ $schoolRoute->driver?->last_name }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->monitor
                                                ? $schoolRoute->monitor->name . ' ' . $schoolRoute->monitor->last_name
                                                : 'Sin asignar' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <p>{{ $schoolRoute->departure_time?->format('H:i') }} – {{ $schoolRoute->arrival_time?->format('H:i') }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $schoolRoute->students_count }} estudiantes asignados
                                                @if ($schoolRoute->driver?->vehicle_capacity)
                                                    / {{ max(0, $schoolRoute->driver->vehicle_capacity - 1 - ($schoolRoute->monitor_id ? 1 : 0)) }} cupos
                                                @endif
                                            </p>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm">
                                            <a class="text-indigo-600 hover:underline"
                                                href="{{ route('routes.show', $schoolRoute) }}">
                                                Ver
                                            </a>

                                            <a class="ms-3 text-amber-600 hover:underline"
                                                href="{{ route('routes.edit', $schoolRoute) }}">
                                                Editar
                                            </a>

                                            <form class="ms-3 inline-flex items-center gap-2"
                                                method="POST"
                                                action="{{ route('routes.destroy', $schoolRoute) }}"
                                                onsubmit="return confirm('¿Eliminar esta ruta? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <input name="deletion_reason" required minlength="10" maxlength="1000" placeholder="Novedad obligatoria" class="w-36 rounded border-gray-300 px-2 py-1 text-xs" />

                                                <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4">
                        {{ $routes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
