<?php

namespace App\Http\Controllers;

use App\Models\AbsenceNotice;
use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AbsenceNoticeController extends Controller
{
    public function guardianIndex(Request $request): View
    {
        $guardian = $request->user();
        $students = $guardian->students()->where('role', 'student')->with('assignments.schoolRoute')->get();

        return view('absences.guardian', [
            'students' => $students,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'absence_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $guardian = $request->user();
        $isChild = $guardian->students()->whereKey($data['student_id'])->where('role', 'student')->exists();
        $assigned = RouteAssignment::where('student_id', $data['student_id'])->where('school_route_id', $data['school_route_id'])->exists();

        if (! $isChild || ! $assigned) {
            throw ValidationException::withMessages(['student_id' => 'Selecciona un estudiante propio y una ruta asignada.']);
        }

        AbsenceNotice::updateOrCreate(
            ['student_id' => $data['student_id'], 'school_route_id' => $data['school_route_id'], 'absence_date' => $data['absence_date']],
            ['guardian_id' => $guardian->id, 'reason' => $data['reason'], 'status' => 'pending', 'resolved_by' => null]
        );

        return back()->with('success', 'Aviso registrado. El monitor asignado y la administración pueden consultarlo.');
    }

    public function monitorIndex(Request $request): View
    {
        $user = $request->user();
        $query = AbsenceNotice::with(['student', 'guardian', 'schoolRoute', 'resolver'])->latest('absence_date');

        if ($user->role === 'monitor') {
            $query->whereHas('schoolRoute', fn ($routeQuery) => $routeQuery->where('monitor_id', $user->id));
        }

        return view('absences.monitor', ['notices' => $query->paginate(20)]);
    }

    public function resolve(Request $request, AbsenceNotice $absenceNotice): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:confirmed,rejected']]);
        $user = $request->user();

        if ($user->role === 'monitor' && (int) $absenceNotice->schoolRoute->monitor_id !== (int) $user->id) {
            abort(403);
        }

        $absenceNotice->update(['status' => $data['status'], 'resolved_by' => $user->id]);
        return back()->with('success', 'Aviso actualizado.');
    }
}
