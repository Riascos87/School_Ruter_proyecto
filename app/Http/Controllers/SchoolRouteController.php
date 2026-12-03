<?php

namespace App\Http\Controllers;

use App\Models\DeletionRecord;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolRouteController extends Controller
{
    public function index(Request $request): View
    {
        $query = SchoolRoute::with(['driver', 'monitor'])->withCount('students');
        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->where(fn ($routes) => $routes->where('name', 'like', "%{$term}%")->orWhere('institution', 'like', "%{$term}%")->orWhere('destination', 'like', "%{$term}%"));
        }
        if ($request->filled('direction')) {
            $query->where('direction', $request->string('direction')->toString());
        }
        $routes = $query
            ->latest()
            ->paginate(10)->withQueryString();

        return view('routes.index', compact('routes'));
    }

    public function create(): View
    {
        return view('routes.create', $this->routePeople());
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolRoute::create($this->validatedData($request));

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue creada correctamente.');
    }

    public function show(SchoolRoute $schoolRoute): View
    {
        $schoolRoute->load([
            'driver',
            'monitor',
            'students',
            'attendances',
        ]);

        return view('routes.show', compact('schoolRoute'));
    }

    public function edit(SchoolRoute $schoolRoute): View
    {
        return view(
            'routes.edit',
            array_merge(
                ['schoolRoute' => $schoolRoute],
                $this->routePeople()
            )
        );
    }

    public function update(
        Request $request,
        SchoolRoute $schoolRoute
    ): RedirectResponse {
        $schoolRoute->update(
            $this->validatedData($request, $schoolRoute)
        );

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue actualizada correctamente.');
    }

    public function destroy(Request $request, SchoolRoute $schoolRoute): RedirectResponse
    {
        $data = $request->validate(['deletion_reason' => ['required', 'string', 'min:10', 'max:1000']]);
        DB::transaction(function () use ($data, $request, $schoolRoute): void {
            DeletionRecord::create([
                'entity_type' => 'school_route', 'entity_id' => $schoolRoute->id,
                'reason' => $data['deletion_reason'], 'deleted_by' => $request->user()->id,
            ]);
            $schoolRoute->delete();
        });

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue eliminada correctamente.');
    }

    private function routePeople(): array
    {
        $drivers = User::query()
            ->where('role', 'driver')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $monitors = User::query()
            ->where('role', 'monitor')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return compact('drivers', 'monitors');
    }

    private function validatedData(
        Request $request,
        ?SchoolRoute $schoolRoute = null
    ): array {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'direction' => ['required', Rule::in(['outbound', 'return'])],
            'institution' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:200'],
            'itinerary' => ['required', 'string', 'max:2000'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['required', 'date_format:H:i', 'after:departure_time'],
            'driver_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'driver')
                    ->where('status', 'active'),
            ],
            'monitor_id' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where('role', 'monitor')
                    ->where('status', 'active'),
            ],
        ]);

        $query = SchoolRoute::query()
            ->where('driver_id', $data['driver_id'])
            ->where('direction', $data['direction']);

        if ($schoolRoute) {
            $query->whereKeyNot($schoolRoute->id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'driver_id' => 'Este conductor ya tiene una ruta en esa dirección.',
            ]);
        }

        if ($data['monitor_id'] ?? null) {
            $query = SchoolRoute::query()
                ->where('monitor_id', $data['monitor_id'])
                ->where('direction', $data['direction']);

            if ($schoolRoute) {
                $query->whereKeyNot($schoolRoute->id);
            }

            if ($query->exists()) {
                throw ValidationException::withMessages([
                    'monitor_id' => 'Este monitor ya tiene una ruta en esa dirección.',
                ]);
            }
        }

        $driverCapacity = (int) User::query()->whereKey($data['driver_id'])->value('vehicle_capacity');
        $studentCapacity = $driverCapacity - 1 - ($data['monitor_id'] ? 1 : 0);
        if ($studentCapacity < 1) {
            throw ValidationException::withMessages([
                'driver_id' => 'El vehículo debe tener al menos un cupo disponible para estudiantes, además del conductor y el monitor.',
            ]);
        }

        if ($schoolRoute && $schoolRoute->assignments()->count() > $studentCapacity) {
            throw ValidationException::withMessages([
                'driver_id' => 'La capacidad seleccionada es menor que el número de estudiantes ya asignados a esta ruta.',
            ]);
        }

        return $data;
    }
}
