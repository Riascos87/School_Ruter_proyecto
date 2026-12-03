<?php

namespace App\Http\Controllers;

use App\Models\DeletionRecord;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(Request $request): View
    {
        return view('community.index', [
            'users' => $this->filteredUsers($request)->paginate(25)->withQueryString(),
        ]);
    }

    public function downloadReport(Request $request)
    {
        return Pdf::loadView('reports.users', [
            'users' => $this->filteredUsers($request)->get(),
            'generatedAt' => now(),
        ])->setPaper('letter', 'landscape')
            ->download('reporte-usuarios-'.now()->format('Y-m-d_His').'.pdf');
    }

    public function showDriverDocument(User $user, string $document)
    {
        abort_unless($user->role === 'driver', 404);

        $field = match ($document) {
            'license' => 'driver_license_document',
            'permit' => 'school_transport_permit_document',
            default => abort(404),
        };
        $path = $user->{$field};
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], 'inline');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive', 'rejected'])],
        ]);

        if ($user->role === 'administrator' && $user->status === 'pending' && in_array($data['status'], ['active', 'rejected'], true)) {
            $user->update(['status' => $data['status']]);

            return back()->with('success', $data['status'] === 'active' ? 'Administrador aprobado correctamente.' : 'Solicitud de administrador rechazada.');
        }
        if ($user->status === 'inactive' && $data['status'] === 'active') {
            $user->update(['status' => 'active']);

            return back()->with('success', 'Cuenta reactivada correctamente.');
        }

        return back()->with('error', 'El cambio de estado solicitado no está permitido.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['deletion_reason' => ['required', 'string', 'min:10', 'max:1000']]);
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde Comunidad.');
        }

        $deleted = DB::transaction(function () use ($data, $request, $user): bool {
            $activeAdministrators = User::query()
                ->where('role', 'administrator')
                ->where('status', 'active')
                ->lockForUpdate()
                ->get();

            if ($user->role === 'administrator' && $user->status === 'active' && $activeAdministrators->count() <= 1) {
                return false;
            }

            DeletionRecord::create([
                'entity_type' => 'user',
                'entity_id' => $user->id,
                'reason' => $data['deletion_reason'],
                'deleted_by' => $request->user()->id,
            ]);
            $user->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'No puedes eliminar al único administrador activo.');
        }

        return back()->with('success', 'Usuario eliminado definitivamente con la novedad registrada.');
    }

    private function filteredUsers(Request $request): Builder
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['administrator', 'guardian', 'driver', 'monitor', 'student'])],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'pending', 'rejected'])],
        ]);

        return User::query()
            ->with([
                'guardian',
                'students',
                'vehicle',
                'drivenRoutes' => fn ($query) => $query->withCount('students'),
                'monitoredRoutes' => fn ($query) => $query->withCount('students'),
            ])
            ->when($filters['search'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $users) use ($term): void {
                    $users->where('name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%")
                        ->orWhere('document', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($filters['role'] ?? null, fn (Builder $query, string $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderBy('status')
            ->orderBy('role')
            ->orderBy('name');
    }
}
