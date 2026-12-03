<?php

namespace App\Http\Controllers;

use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RouteAssignmentController extends Controller
{
    public function index(): View
    {
        return view('assignments.index', [
            'assignments' => RouteAssignment::with(['student.guardian', 'schoolRoute'])->latest()->paginate(15),
            'students' => User::where('role', 'student')->where('status', 'active')->orderBy('name')->get(),
            'routes' => SchoolRoute::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'student_id' => ['required', 'exists:users,id'],
        ]);

        DB::transaction(function () use ($data): void {
            $route = SchoolRoute::query()->lockForUpdate()->with('driver')->findOrFail($data['school_route_id']);
            $student = User::query()->lockForUpdate()
                ->whereKey($data['student_id'])
                ->where('role', 'student')
                ->where('status', 'active')
                ->first();

            if (! $student) {
                throw ValidationException::withMessages(['student_id' => 'Selecciona un estudiante activo.']);
            }

            $sameDirection = RouteAssignment::query()
                ->where('student_id', $student->id)
                ->whereHas('schoolRoute', fn ($query) => $query->where('direction', $route->direction))
                ->exists();

            if ($sameDirection) {
                throw ValidationException::withMessages(['student_id' => 'El estudiante ya tiene una ruta en esa dirección.']);
            }

            $capacity = (int) ($route->driver?->vehicle_capacity ?? 0);
            $reservedSeats = 1 + ($route->monitor_id ? 1 : 0);
            $studentLimit = max(0, $capacity - $reservedSeats);
            if ($capacity < $reservedSeats + 1) {
                throw ValidationException::withMessages(['school_route_id' => 'El conductor debe registrar capacidad suficiente para el conductor, monitor y al menos un estudiante.']);
            }
            if ($route->assignments()->count() >= $studentLimit) {
                throw ValidationException::withMessages(['school_route_id' => "La ruta alcanzó su cupo de {$studentLimit} estudiantes."]);
            }

            RouteAssignment::firstOrCreate($data);
        });

        return back()->with('success', 'Estudiante asignado a la ruta correctamente.');
    }

    public function destroy(RouteAssignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('success', 'Asignación eliminada correctamente.');
    }
}
