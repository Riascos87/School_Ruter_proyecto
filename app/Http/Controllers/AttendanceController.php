<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $routeQuery = SchoolRoute::query()->orderBy('name');

        if ($user->role === 'monitor') {
            $routeQuery->where('monitor_id', $user->id);
        }

        $routes = $routeQuery->get();
        $routeIds = $routes->pluck('id');
        $selectedRoute = $routes->firstWhere('id', (int) $request->query('route_id'));
        $attendanceDate = $request->query('attendance_date', now()->toDateString());
        $students = $selectedRoute ? $selectedRoute->students()->orderBy('name')->get() : collect();
        $records = $selectedRoute ? Attendance::query()->where('school_route_id', $selectedRoute->id)->whereDate('attendance_date', $attendanceDate)->get()->keyBy('student_id') : collect();

        return view('attendance.index', [
            'routes' => $routes,
            'selectedRoute' => $selectedRoute,
            'attendanceDate' => $attendanceDate,
            'students' => $students,
            'records' => $records,
            'attendances' => Attendance::with(['schoolRoute', 'student', 'recorder'])->whereIn('school_route_id', $routeIds)->latest('attendance_date')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'attendance_date' => ['required', 'date'],
            'attendances' => ['required', 'array', 'min:1'],
            'attendances.*.student_id' => ['required', 'integer', 'exists:users,id'],
            'attendances.*.status' => ['required', 'in:present,absent,justified'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($data, $user): void {
            $route = SchoolRoute::query()->lockForUpdate()->findOrFail($data['school_route_id']);

            if ($user->role === 'monitor' && (int) $route->monitor_id !== (int) $user->id) {
                abort(403);
            }

            $assignedIds = RouteAssignment::query()
                ->where('school_route_id', $route->id)
                ->pluck('student_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();
            $submittedIds = collect($data['attendances'])
                ->pluck('student_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            if ($assignedIds !== $submittedIds) {
                throw ValidationException::withMessages([
                    'attendances' => 'Debes marcar la asistencia de todos los estudiantes asignados a esta ruta.',
                ]);
            }

            foreach ($data['attendances'] as $attendance) {
                Attendance::updateOrCreate(
                    ['school_route_id' => $route->id, 'student_id' => $attendance['student_id'], 'attendance_date' => $data['attendance_date']],
                    ['status' => $attendance['status'], 'notes' => null, 'recorded_by' => $user->id]
                );
            }
        });

        return redirect()->route('attendance.index', ['route_id' => $data['school_route_id'], 'attendance_date' => $data['attendance_date']])->with('success', 'Lista de asistencia guardada correctamente.');
    }
}
