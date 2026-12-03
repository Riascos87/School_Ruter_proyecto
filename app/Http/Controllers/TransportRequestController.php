<?php

namespace App\Http\Controllers;

use App\Models\SchoolRoute;
use App\Models\TransportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransportRequestController extends Controller
{
    private const TYPES = [
        'driver' => ['driver_route', 'driver_monitor'],
        'monitor' => ['monitor_route', 'monitor_driver'],
        'guardian' => ['student_route'],
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = TransportRequest::with(['requester', 'reviewer'])->latest();
        if ($user->role !== 'administrator') {
            $query->where('requester_id', $user->id);
        }

        return view('requests.index', [
            'requests' => $query->paginate(20),
            'availableTypes' => self::TYPES[$user->role] ?? [],
            'availableRoutes' => $user->role === 'monitor'
                ? SchoolRoute::query()->whereNull('monitor_id')->orderBy('name')->get()
                : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:driver_route,driver_monitor,monitor_route,monitor_driver,student_route'],
            'direction' => ['nullable', 'in:outbound,return'],
            'school_route_id' => ['nullable', 'integer', 'exists:school_routes,id'],
            'reason' => ['required', 'string', 'max:200'],
            'note' => ['required', 'string', 'max:1000'],
        ]);

        $allowed = self::TYPES[$request->user()->role] ?? [];
        if (! in_array($data['type'], $allowed, true)) {
            throw ValidationException::withMessages(['type' => 'No puedes crear este tipo de solicitud.']);
        }

        $details = [
            'direction' => $data['direction'] ?? null, 'reason' => $data['reason'], 'note' => $data['note'],
            'requester_name' => $request->user()->name.' '.$request->user()->last_name,
            'requester_document_type' => $request->user()->document_type,
            'requester_document' => $request->user()->document,
        ];
        if ($data['type'] === 'monitor_driver') {
            $route = SchoolRoute::query()->whereNull('monitor_id')->find($data['school_route_id']);
            if (! $route) {
                throw ValidationException::withMessages(['school_route_id' => 'Selecciona una ruta disponible para monitor.']);
            }
            if (SchoolRoute::query()->where('monitor_id', $request->user()->id)->where('direction', $route->direction)->exists()) {
                throw ValidationException::withMessages(['school_route_id' => 'Ya tienes una ruta asignada en esta dirección.']);
            }
            $details = array_merge($details, ['route_id' => $route->id, 'route_name' => $route->name, 'direction' => $route->direction]);
        }

        TransportRequest::create([
            'requester_id' => $request->user()->id,
            'type' => $data['type'],
            'details' => $details,
        ]);

        return back()->with('success', 'Solicitud enviada al administrador.');
    }

    public function review(Request $request, TransportRequest $transportRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $transportRequest, $data): void {
            $transportRequest->refresh();
            if ($transportRequest->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Esta solicitud ya fue revisada.']);
            }

            if ($data['status'] === 'approved' && $transportRequest->type === 'monitor_driver') {
                $route = SchoolRoute::query()->lockForUpdate()->find($transportRequest->details['route_id'] ?? null);
                if (! $route || $route->monitor_id) {
                    throw ValidationException::withMessages(['status' => 'La ruta ya no está disponible para asignar monitor.']);
                }
                if (SchoolRoute::query()->where('monitor_id', $transportRequest->requester_id)->where('direction', $route->direction)->exists()) {
                    throw ValidationException::withMessages(['status' => 'El monitor ya tiene una ruta en esta dirección.']);
                }
                $capacity = (int) ($route->driver?->vehicle_capacity ?? 0);
                $studentLimit = $capacity - 2;
                if ($studentLimit < 1 || $route->assignments()->count() > $studentLimit) {
                    throw ValidationException::withMessages(['status' => 'La capacidad del vehículo no permite agregar un monitor y conservar los cupos de los estudiantes asignados.']);
                }
                $route->update(['monitor_id' => $transportRequest->requester_id]);
            }

            $transportRequest->update([
                'status' => $data['status'],
                'review_note' => $data['review_note'] ?? null,
                'reviewed_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Solicitud actualizada.');
    }
}
