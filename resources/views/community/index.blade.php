<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-extrabold">Comunidad escolar</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            <form class="sr-card mb-5 flex flex-wrap gap-3 p-4" method="GET">
                <input class="grow rounded border-gray-300" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, documento o correo">
                <select name="role" class="rounded border-gray-300">
                    <option value="">Todos los roles</option>
                    @foreach (['administrator' => 'Administrador', 'guardian' => 'Acudiente', 'driver' => 'Conductor', 'monitor' => 'Monitor', 'student' => 'Estudiante'] as $key => $label)
                        <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded border-gray-300">
                    <option value="">Todos los estados</option>
                    @foreach (['active' => 'Activo', 'inactive' => 'Inactivo', 'pending' => 'Pendiente', 'rejected' => 'Rechazado'] as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="sr-primary">Filtrar</button>
                <a class="sr-quiet" href="{{ route('community.index') }}">Limpiar</a>
                <a class="sr-primary" href="{{ route('community.report.pdf', request()->only(['search', 'role', 'status'])) }}">Descargar PDF</a>
            </form>

            <section class="sr-card overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr>
                            <th class="p-4">Persona</th>
                            <th class="p-4">Rol</th>
                            <th class="p-4">Documento</th>
                            <th class="p-4">Información</th>
                            <th class="p-4">Vinculaciones</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="p-4 font-semibold">
                                    {{ $user->name }} {{ $user->last_name }}
                                    <small class="mt-1 block font-normal text-slate-500">{{ $user->email }}</small>
                                </td>
                                <td class="p-4">{{ __('roles.'.$user->role) }}</td>
                                <td class="p-4">{{ __('document_types.'.$user->document_type) }} · {{ $user->document }}</td>
                                <td class="p-4 text-xs">
                                    @if ($user->role === 'driver')
                                        <b>Licencia:</b>
                                        @if ($user->driver_license_document)
                                            <a class="text-blue-700 underline" href="{{ route('community.documents.show', [$user, 'license']) }}" target="_blank" rel="noopener">Ver documento</a>
                                        @else
                                            Sin cargar
                                        @endif
                                        <br>
                                        <b>Permiso escolar:</b>
                                        @if ($user->school_transport_permit_document)
                                            <a class="text-blue-700 underline" href="{{ route('community.documents.show', [$user, 'permit']) }}" target="_blank" rel="noopener">Ver documento</a>
                                        @else
                                            Sin cargar
                                        @endif
                                        <br><b>Capacidad:</b> {{ $user->vehicle_capacity ?: 'Sin registrar' }}
                                        @if ($user->vehicle)
                                            <br><b>Vehículo:</b> {{ $user->vehicle->plate }} · {{ $user->vehicle->model }} · {{ $user->vehicle->color }}
                                            <br><b>Motor:</b> {{ $user->vehicle->engine_number }}
                                            <br><b>Chasis:</b> {{ $user->vehicle->chassis_number }}
                                            @if ($user->vehicle->description)
                                                <br><b>Especificaciones:</b> {{ $user->vehicle->description }}
                                            @endif
                                        @endif
                                    @else
                                        {{ $user->phone }}<br>{{ $user->address }}
                                    @endif
                                </td>
                                <td class="p-4 text-xs">
                                    @if ($user->role === 'guardian')
                                        <b>Estudiantes:</b> {{ $user->students->pluck('name')->join(', ') ?: 'Sin estudiantes' }}
                                    @elseif ($user->role === 'student')
                                        <b>Acudiente:</b> {{ $user->guardian?->name ?? 'Sin acudiente' }}
                                    @elseif ($user->role === 'driver')
                                        <b>Rutas:</b> {{ $user->drivenRoutes->pluck('name')->join(', ') ?: 'Sin rutas' }}
                                    @elseif ($user->role === 'monitor')
                                        <b>Rutas:</b> {{ $user->monitoredRoutes->pluck('name')->join(', ') ?: 'Sin rutas' }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-4">
                                    <span class="rounded-full px-2 py-1 text-xs font-bold {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : ($user->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">{{ __('statuses.'.$user->status) }}</span>
                                </td>
                                <td class="p-4">
                                    @if ($user->role === 'administrator' && $user->status === 'pending')
                                        <form class="mb-2 flex gap-2" method="POST" action="{{ route('community.status', $user) }}">
                                            @csrf @method('PATCH')
                                            <button class="font-bold text-green-700" name="status" value="active">Aprobar</button>
                                            <button class="font-bold text-red-700" name="status" value="rejected">Rechazar</button>
                                        </form>
                                    @elseif ($user->status === 'inactive')
                                        <form class="mb-2" method="POST" action="{{ route('community.status', $user) }}">
                                            @csrf @method('PATCH')
                                            <button class="font-bold text-green-700" name="status" value="active">Reactivar</button>
                                        </form>
                                    @endif
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('community.destroy', $user) }}" class="flex gap-1">
                                            @csrf @method('DELETE')
                                            <input required minlength="10" name="deletion_reason" class="w-28 rounded border-gray-300 px-1 text-xs" placeholder="Novedad obligatoria">
                                            <button class="font-bold text-red-700" onclick="return confirm('Esta eliminación es definitiva.');">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
