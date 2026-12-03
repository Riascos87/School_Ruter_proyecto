<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de usuarios</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 9px; }
        h1 { color: #1d4ed8; margin: 0 0 6px; }
        .subtitle { color: #4b5563; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1d4ed8; color: white; text-align: left; }
        th, td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
        tr:nth-child(even) { background: #f9fafb; }
        .footer { margin-top: 14px; color: #6b7280; font-size: 8px; }
    </style>
</head>
<body>
    <h1>School Ruter - Directorio de usuarios</h1>
    <p class="subtitle">Generado el {{ $generatedAt->format('d/m/Y H:i') }} · Total de usuarios: {{ $users->count() }}</p>
    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Rol / estado</th>
                <th>Documento / contacto</th>
                <th>Conductor / vehículo</th>
                <th>Vinculaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }} {{ $user->last_name }}<br>{{ $user->email }}</td>
                    <td>{{ __('roles.'.$user->role) }}<br>{{ __('statuses.'.$user->status) }}</td>
                    <td>{{ __('document_types.'.$user->document_type) }} {{ $user->document }}<br>{{ $user->phone }}@if($user->address)<br>{{ $user->address }}@endif</td>
                    <td>
                        @if ($user->role === 'driver')
                            Licencia: {{ $user->driver_license_document ? 'Documento cargado' : 'Sin cargar' }}<br>
                            Permiso escolar: {{ $user->school_transport_permit_document ? 'Documento cargado' : 'Sin cargar' }}<br>
                            Capacidad total: {{ $user->vehicle_capacity ?: 'Sin registrar' }}
                            @if ($user->vehicle)
                                <br>Placa: {{ $user->vehicle->plate }}<br>
                                Modelo: {{ $user->vehicle->model }} · Color: {{ $user->vehicle->color }}<br>
                                Motor: {{ $user->vehicle->engine_number }}<br>
                                Chasis: {{ $user->vehicle->chassis_number }}<br>
                                Especificaciones: {{ $user->vehicle->description ?: 'Sin especificar' }}
                            @endif
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($user->role === 'guardian')
                            Estudiantes: {{ $user->students->map(fn ($student) => $student->name.' '.$student->last_name.' ('.$student->document.')')->join(', ') ?: 'Sin estudiantes' }}
                        @elseif ($user->role === 'student')
                            Acudiente: {{ $user->guardian ? $user->guardian->name.' '.$user->guardian->last_name : 'Sin acudiente' }}
                        @elseif ($user->role === 'driver')
                            Rutas: {{ $user->drivenRoutes->map(fn ($route) => $route->name.' ('.$route->students_count.' estudiantes)')->join(', ') ?: 'Sin rutas' }}
                        @elseif ($user->role === 'monitor')
                            Rutas: {{ $user->monitoredRoutes->map(fn ($route) => $route->name.' ('.$route->students_count.' estudiantes)')->join(', ') ?: 'Sin rutas' }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No hay usuarios para los filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="footer">Desarrolladores: Camilo Riascos Leones y Emily Delaia Tabares Ortiz · SENA – Centro de Servicios Financieros · Todos los derechos reservados.</p>
</body>
</html>
