<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'], 'last_name' => ['required', 'string', 'max:60'],
            'document_type' => ['required', 'in:cc,ce,pasaporte,rc'], 'document' => ['required', 'digits_between:6,10', 'unique:users,document'],
            'role' => ['required', 'in:guardian,driver,monitor,administrator'], 'address' => ['nullable', 'required_if:role,guardian', 'string', 'max:250'],
            'age' => ['required', 'integer', 'between:18,75'], 'phone' => ['required', 'digits:10'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'driver_license_document' => ['required_if:role,driver', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'school_transport_permit_document' => ['required_if:role,driver', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'vehicle_capacity' => ['nullable', 'integer', 'between:2,80', 'required_if:role,driver'],
            'vehicle_plate' => ['required_if:role,driver', 'string', 'max:12', 'unique:vehicles,plate'],
            'vehicle_model' => ['required_if:role,driver', 'string', 'max:40'],
            'vehicle_color' => ['required_if:role,driver', 'string', 'max:40'],
            'vehicle_engine_number' => ['required_if:role,driver', 'string', 'max:60', 'unique:vehicles,engine_number'],
            'vehicle_chassis_number' => ['required_if:role,driver', 'string', 'max:60', 'unique:vehicles,chassis_number'],
            'vehicle_description' => ['nullable', 'string', 'max:300'],
            'student_name' => ['nullable', 'string', 'max:60', 'required_if:role,guardian'],
            'student_last_name' => ['nullable', 'string', 'max:60', 'required_if:role,guardian'],
            'student_document_type' => ['nullable', 'in:cc,ti,ce,pasaporte,rc', 'required_if:role,guardian'],
            'student_document' => ['nullable', 'digits_between:6,10', 'unique:users,document', 'required_if:role,guardian'],
            'student_age' => ['nullable', 'integer', 'between:5,18', 'required_if:role,guardian'],
            'student_email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'required_if:role,guardian'],
            'student_password' => ['nullable', 'confirmed', Rules\Password::defaults(), 'required_if:role,guardian'],
        ]);

        if ($validated['role'] === 'guardian' && $validated['document'] === $validated['student_document']) {
            throw ValidationException::withMessages(['student_document' => 'El documento del estudiante debe ser diferente al del acudiente.']);
        }

        $documentPaths = [];
        try {
            if ($validated['role'] === 'driver') {
                foreach ([
                    'driver_license_document',
                    'school_transport_permit_document',
                ] as $field) {
                    $path = $validated[$field]->store('driver-documents', 'local');
                    if (! $path) {
                        throw new RuntimeException('No fue posible guardar los documentos del conductor.');
                    }
                    $documentPaths[$field] = $path;
                }
            }

            $user = DB::transaction(function () use ($validated, $documentPaths): User {
                $userAttributes = [
                    'name' => $validated['name'], 'last_name' => $validated['last_name'], 'document_type' => $validated['document_type'],
                    'document' => $validated['document'], 'role' => $validated['role'],
                    'status' => $validated['role'] === 'administrator' ? 'pending' : 'active', 'address' => $validated['address'] ?? null,
                    'age' => $validated['age'], 'phone' => $validated['phone'], 'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ];

                if ($validated['role'] === 'driver') {
                    $userAttributes['driver_license_document'] = $documentPaths['driver_license_document'] ?? null;
                    $userAttributes['school_transport_permit_document'] = $documentPaths['school_transport_permit_document'] ?? null;
                    $userAttributes['vehicle_capacity'] = $validated['vehicle_capacity'];
                }

                $user = User::create($userAttributes);

                if ($validated['role'] === 'driver') {
                    $user->vehicle()->create([
                        'plate' => $validated['vehicle_plate'],
                        'model' => $validated['vehicle_model'],
                        'color' => $validated['vehicle_color'],
                        'engine_number' => $validated['vehicle_engine_number'],
                        'chassis_number' => $validated['vehicle_chassis_number'],
                        'description' => $validated['vehicle_description'] ?? null,
                    ]);
                }

                if ($validated['role'] === 'guardian') {
                    $user->students()->create([
                        'name' => $validated['student_name'], 'last_name' => $validated['student_last_name'],
                        'document_type' => $validated['student_document_type'], 'document' => $validated['student_document'],
                        'role' => 'student', 'status' => 'active', 'address' => $validated['address'], 'age' => $validated['student_age'],
                        'phone' => $validated['phone'], 'email' => $validated['student_email'], 'password' => Hash::make($validated['student_password']),
                    ]);
                }

                return $user;
            });
        } catch (Throwable $exception) {
            if ($documentPaths !== []) {
                Storage::disk('local')->delete(array_values($documentPaths));
            }

            throw $exception;
        }

        event(new Registered($user));

        return redirect()->route('login')->with('status', $user->role === 'administrator'
            ? 'Solicitud enviada. Un administrador debe aprobar tu cuenta antes de iniciar sesión.'
            : 'Registro completado. Ya puedes iniciar sesión.');
    }
}
