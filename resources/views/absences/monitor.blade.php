<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Avisos de ausencia</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        <div class="overflow-hidden bg-white shadow sm:rounded-lg"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="p-3 text-left">Fecha</th><th class="p-3 text-left">Estudiante</th><th class="p-3 text-left">Ruta</th><th class="p-3 text-left">Motivo</th><th class="p-3 text-left">Estado</th><th class="p-3"></th></tr></thead><tbody>@forelse($notices as $notice)<tr class="border-t"><td class="p-3">{{ $notice->absence_date->format('d/m/Y') }}</td><td class="p-3">{{ $notice->student->name }} {{ $notice->student->last_name }}</td><td class="p-3">{{ $notice->schoolRoute->name }}</td><td class="p-3">{{ $notice->reason }}</td><td class="p-3">{{ __('absence_statuses.'.$notice->status) }}</td><td class="p-3">@if($notice->status === 'pending')<form class="inline" method="POST" action="{{ route('absences.resolve', $notice) }}">@csrf @method('PATCH')<button name="status" value="confirmed" class="text-green-600">Confirmar</button><button name="status" value="rejected" class="ms-2 text-red-600">Rechazar</button></form>@endif</td></tr>@empty<tr><td colspan="6" class="p-5 text-gray-600">No hay avisos.</td></tr>@endforelse</tbody></table></div>
        <div class="mt-4">{{ $notices->links() }}</div>
    </div></div>
</x-app-layout>
