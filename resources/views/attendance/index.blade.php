<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-extrabold">Lista de asistencia</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif @if($errors->any())<div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div>@endif
        <form method="GET" class="sr-card mb-5 flex flex-wrap items-end gap-4 p-5"><label>Ruta<select name="route_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona una ruta</option>@foreach($routes as $route)<option value="{{ $route->id }}" @selected($selectedRoute?->id===$route->id)>{{ $route->name }} · {{ $route->direction === 'outbound' ? 'Ida' : 'Regreso' }}</option>@endforeach</select></label><label>Fecha<input type="date" name="attendance_date" value="{{ $attendanceDate }}" class="mt-1 block rounded border-gray-300"></label><button class="sr-primary">Ver lista</button></form>
        @if($selectedRoute)
            @if(auth()->user()->role === 'monitor')
                <form method="POST" action="{{ route('attendance.store') }}" class="sr-card overflow-hidden">@csrf<input type="hidden" name="school_route_id" value="{{ $selectedRoute->id }}"><input type="hidden" name="attendance_date" value="{{ $attendanceDate }}"><div class="border-b border-slate-100 p-5"><h3 class="font-extrabold">{{ $selectedRoute->name }}</h3><p class="text-sm text-slate-500">Marca la asistencia de cada estudiante.</p></div><div class="overflow-x-auto"><table class="min-w-full"><thead><tr><th class="p-4 text-left">Estudiante</th><th class="p-4 text-center">Asiste</th><th class="p-4 text-center">Inasistencia</th><th class="p-4 text-center">Inasistencia justificada</th></tr></thead><tbody>@forelse($students as $student)@php($status=$records->get($student->id)?->status)<tr><td class="p-4 font-semibold">{{ $student->name }} {{ $student->last_name }}<input type="hidden" name="attendances[{{ $student->id }}][student_id]" value="{{ $student->id }}"></td><td class="p-4 text-center"><input type="radio" name="attendances[{{ $student->id }}][status]" value="present" required @checked($status==='present')></td><td class="p-4 text-center"><input type="radio" name="attendances[{{ $student->id }}][status]" value="absent" required @checked($status==='absent')></td><td class="p-4 text-center"><input type="radio" name="attendances[{{ $student->id }}][status]" value="justified" required @checked($status==='justified')></td></tr>@empty<tr><td colspan="4" class="p-5 text-slate-500">No hay estudiantes asignados a esta ruta.</td></tr>@endforelse</tbody></table></div>@if($students->isNotEmpty())<div class="p-5"><x-primary-button>Guardar lista</x-primary-button></div>@endif</form>
            @else
                <section class="sr-card overflow-hidden">
                    <div class="border-b border-slate-100 p-5">
                        <h3 class="font-extrabold">{{ $selectedRoute->name }}</h3>
                        <p class="text-sm text-slate-500">Consulta la asistencia registrada por el monitor.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead><tr><th class="p-4 text-left">Estudiante</th><th class="p-4 text-left">Asistencia</th></tr></thead>
                            <tbody>
                                @forelse($students as $student)
                                    @php($status = $records->get($student->id)?->status)
                                    <tr class="border-t">
                                        <td class="p-4 font-semibold">{{ $student->name }} {{ $student->last_name }}</td>
                                        <td class="p-4">{{ $status ? __('attendance.'.$status) : 'Sin registro' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="p-5 text-slate-500">No hay estudiantes asignados a esta ruta.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @endif
        <section class="sr-card mt-6 overflow-x-auto"><div class="p-5"><h3 class="font-extrabold">Registros recientes</h3></div><table class="min-w-full text-sm"><thead><tr><th class="p-3 text-left">Fecha</th><th class="p-3 text-left">Estudiante</th><th class="p-3 text-left">Ruta</th><th class="p-3 text-left">Estado</th></tr></thead><tbody>@forelse($attendances as $attendance)<tr><td class="p-3">{{ $attendance->attendance_date->format('d/m/Y') }}</td><td class="p-3">{{ $attendance->student->name }} {{ $attendance->student->last_name }}</td><td class="p-3">{{ $attendance->schoolRoute->name }}</td><td class="p-3">{{ __('attendance.'.$attendance->status) }}</td></tr>@empty<tr><td colspan="4" class="p-5 text-slate-500">No hay asistencias registradas.</td></tr>@endforelse</tbody></table></section>
    </div></div>
</x-app-layout>
