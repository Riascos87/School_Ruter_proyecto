<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Avisar ausencia</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        <div class="mb-6 bg-white p-6 shadow sm:rounded-lg"><form method="POST" action="{{ route('absences.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">@csrf
            <label>Estudiante<select id="absence_student" name="student_id" class="mt-1 block w-full rounded border-gray-300" required><option value="">Selecciona</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }} {{ $student->last_name }}</option>@endforeach</select></label>
            <label>Ruta<select id="absence_route" name="school_route_id" class="mt-1 block w-full rounded border-gray-300" required><option value="">Selecciona</option>@foreach($students as $student)@foreach($student->assignments as $assignment)<option value="{{ $assignment->school_route_id }}" data-student="{{ $student->id }}">{{ $assignment->schoolRoute->name }} ({{ $student->name }})</option>@endforeach @endforeach</select></label>
            <label>Fecha<input type="date" name="absence_date" value="{{ now()->toDateString() }}" class="mt-1 block w-full rounded border-gray-300" required></label>
            <label class="md:col-span-2">Justificación<textarea name="reason" rows="3" class="mt-1 block w-full rounded border-gray-300" required></textarea></label><x-primary-button>Enviar aviso</x-primary-button>
        </form></div>
        <script>document.addEventListener('DOMContentLoaded',()=>{const student=document.querySelector('#absence_student'),route=document.querySelector('#absence_route');const sync=()=>{[...route.options].forEach(o=>{if(!o.value)return;o.hidden=student.value&&o.dataset.student!==student.value;});if(route.selectedOptions[0]?.hidden)route.value='';};student.addEventListener('change',sync);sync();});</script>
    </div></div>
</x-app-layout>
