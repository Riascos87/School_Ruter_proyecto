<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($user->role === 'driver' && isset($validated['vehicle_capacity'])) {
            $routes = $user->drivenRoutes()->withCount('students')->get();
            foreach ($routes as $route) {
                $minimumCapacity = $route->students_count + 1 + ($route->monitor_id ? 1 : 0);
                if ($validated['vehicle_capacity'] < $minimumCapacity) {
                    throw ValidationException::withMessages([
                        'vehicle_capacity' => 'La capacidad no puede ser menor que los estudiantes asignados, el conductor y el monitor de tus rutas.',
                    ]);
                }
            }
        }

        $documentFields = ['driver_license_document', 'school_transport_permit_document'];
        $oldDocumentPaths = [];
        $newDocumentPaths = [];

        try {
            foreach ($documentFields as $field) {
                if (! $request->hasFile($field)) {
                    unset($validated[$field]);

                    continue;
                }

                $path = $request->file($field)->store('driver-documents', 'local');
                if (! $path) {
                    throw new RuntimeException('No fue posible guardar el documento del conductor.');
                }

                $oldDocumentPaths[] = $user->{$field};
                $newDocumentPaths[] = $path;
                $validated[$field] = $path;
            }

            $user->fill($validated);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();
        } catch (Throwable $exception) {
            if ($newDocumentPaths !== []) {
                Storage::disk('local')->delete($newDocumentPaths);
            }

            throw $exception;
        }

        $oldDocumentPaths = array_filter($oldDocumentPaths);
        if ($oldDocumentPaths !== []) {
            Storage::disk('local')->delete($oldDocumentPaths);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->update(['status' => 'inactive']);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('status', 'Tu cuenta quedó inactiva. Solo un administrador puede eliminarla definitivamente.');
    }
}
