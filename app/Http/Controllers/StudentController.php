<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = $request->user()
            ->students()
            ->where('role', 'student')
            ->latest()
            ->get();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'document_type' => ['required', 'in:cc,ti,ce,pasaporte,rc'],
            'document' => ['required', 'digits_between:6,10', 'unique:users,document'],
            'address' => ['required', 'string', 'max:250'],
            'age' => ['required', 'integer', 'between:5,18'],
            'phone' => ['required', 'digits:10'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->students()->create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'document_type' => $validated['document_type'],
            'document' => $validated['document'],
            'role' => 'student',
            'status' => 'active',
            'address' => $validated['address'],
            'age' => $validated['age'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'La cuenta del estudiante fue creada correctamente.');
    }
}