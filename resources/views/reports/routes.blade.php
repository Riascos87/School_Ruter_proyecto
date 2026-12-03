<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de rutas escolares</title>
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 10px; }
        h1 { color: #1d4ed8; margin: 0 0 6px; }
        .subtitle { color: #4b5563; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1d4ed8; color: white; text-align: left; }
        th, td { border: 1px solid #d1d5db; padding: 7px; vertical-align: top; }
        tr:nth-child(even) { background: #f9fafb; }
        .footer { margin-top: 18px; color: #6b7280; font-size: 9px; }
    </style>
</head>
<body>
    <h1>School Ruter - Reporte de rutas</h1>

    <p class="subtitle">
        Generado el {{ $generatedAt->format('d/m/Y H:i') }}
        · Total de rutas: {{ $routes->count() }}
        @if (collect($filters)->filter()->isNotEmpty())
            · Filtros:
            @if (! empty($filters['search'])) búsqueda "{{ $filters['search'] }}" @endif
            @if (! empty($filters['direction'])) dirección {{ $filters['direction'] === 'outbound' ? 'ida' : 'regreso' }} @endif
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ruta</th>
                <th>Dirección</th>
                <th>Institución / horario</th>
                <th>Conductor</th>
                <th>Monitor</th>
                <th>Estudiantes</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($routes as $schoolRoute)
                <tr>
                    <td>{{ $schoolRoute->id }}</td>
                    <td>{{ $schoolRoute->name }}</td>
                    <td>
                        {{ $schoolRoute->direction === 'outbound'
                            ? 'Ida a la institución'
                            : 'Regreso a casa' }}
                    </td>
                    <td>{{ $schoolRoute->institution }}<br><small>{{ $schoolRoute->departure_time?->format('H:i') }} – {{ $schoolRoute->arrival_time?->format('H:i') }}</small></td>
                    <td>
                        {{ $schoolRoute->driver?->name }}
                        {{ $schoolRoute->driver?->last_name }}
                    </td>
                    <td>
                        {{ $schoolRoute->monitor
                            ? $schoolRoute->monitor->name . ' ' . $schoolRoute->monitor->last_name
                            : 'Sin asignar' }}
                    </td>
                    <td>{{ $schoolRoute->students_count }} / {{ max(0, (int) ($schoolRoute->driver?->vehicle_capacity ?? 0) - 1 - ($schoolRoute->monitor_id ? 1 : 0)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay rutas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">
        Reporte administrativo de operación de transporte escolar. Desarrolladores: Camilo Riascos Leones y Emily Delaia Tabares Ortiz · SENA – Centro de Servicios Financieros.
    </p>
</body>
</html>
