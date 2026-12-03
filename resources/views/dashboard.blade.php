<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-extrabold">Panel de {{ __('roles.'.auth()->user()->role) }}</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <section class="sr-dashboard-banner"><p class="text-lg font-bold">Hola, {{ auth()->user()->name }}.</p><p>Estas son las acciones disponibles para tu perfil dentro de School Route Tracker.</p></section>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
        @if(auth()->user()->role === 'administrator')
            <a class="sr-action-card" href="{{ route('routes.index') }}"><span>🚌</span><h3>Rutas</h3><p>Crear y administrar recorridos.</p></a><a class="sr-action-card" href="{{ route('assignments.index') }}"><span>↔</span><h3>Asignaciones</h3><p>Relacionar estudiantes y rutas.</p></a><a class="sr-action-card" href="{{ route('reports.routes.pdf') }}"><span>▣</span><h3>Reporte PDF</h3><p>Descargar el informe de rutas.</p></a><a class="sr-action-card" href="{{ route('absences.monitor') }}"><span>!</span><h3>Avisos de ausencia</h3><p>Consulta los avisos enviados por los acudientes.</p></a>
        @elseif(auth()->user()->role === 'guardian')
            <a class="sr-action-card" href="{{ route('students.index') }}"><span>◎</span><h3>Mis estudiantes</h3><p>Registra y consulta a tus estudiantes.</p></a><a class="sr-action-card" href="{{ route('absences.index') }}"><span>!</span><h3>Ausencias</h3><p>Informa una ausencia con anticipación.</p></a><a class="sr-action-card" href="{{ route('requests.index') }}"><span>✉</span><h3>Solicitudes</h3><p>Envía y consulta solicitudes.</p></a>
        @elseif(auth()->user()->role === 'monitor')
            <a class="sr-action-card" href="{{ route('attendance.index') }}"><span>✓</span><h3>Asistencia</h3><p>Registra la asistencia diaria.</p></a><a class="sr-action-card" href="{{ route('developments.index') }}"><span>⚑</span><h3>Novedades</h3><p>Reporta novedades del recorrido.</p></a><a class="sr-action-card" href="{{ route('requests.index') }}"><span>✉</span><h3>Solicitudes</h3><p>Gestiona tus solicitudes.</p></a>
        @elseif(auth()->user()->role === 'driver')
            <a class="sr-action-card" href="{{ route('vehicle.edit') }}"><span>🚌</span><h3>Mi vehículo</h3><p>Actualiza la información del vehículo.</p></a><a class="sr-action-card" href="{{ route('requests.index') }}"><span>✉</span><h3>Solicitudes</h3><p>Gestiona tus solicitudes.</p></a>
        @elseif(auth()->user()->role === 'student')
            <a class="sr-action-card" href="{{ route('student.portal') }}"><span>🚌</span><h3>Mi ruta</h3><p>Consulta tu recorrido, acudiente y asistencias.</p></a>
        @else
            <a class="sr-action-card" href="{{ route('profile.edit') }}"><span>◎</span><h3>Mi perfil</h3><p>Consulta los datos de tu cuenta.</p></a>
        @endif
        </div>
    </div></div>
</x-app-layout>
