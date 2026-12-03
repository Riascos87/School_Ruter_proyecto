<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\RouteAssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AbsenceNoticeController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DevelopmentController;
use App\Http\Controllers\TransportRequestController;
use App\Http\Controllers\RouteReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolRouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::resource('routes', SchoolRouteController::class)
    ->parameters(['routes' => 'schoolRoute'])
    ->middleware(['auth', 'role:administrator']);

Route::get('/reports/routes/pdf', [RouteReportController::class, 'download'])
    ->middleware(['auth', 'role:administrator'])
    ->name('reports.routes.pdf');

Route::middleware(['auth', 'role:guardian'])->group(function () {
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::get('/absences', [AbsenceNoticeController::class, 'guardianIndex'])->name('absences.index');
    Route::post('/absences', [AbsenceNoticeController::class, 'store'])->name('absences.store');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/my-route', [StudentPortalController::class, 'index'])->name('student.portal');
});

Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/community/report/pdf', [CommunityController::class, 'downloadReport'])->name('community.report.pdf');
    Route::get('/community/{user}/documents/{document}', [CommunityController::class, 'showDriverDocument'])
        ->whereIn('document', ['license', 'permit'])
        ->name('community.documents.show');
    Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
    Route::patch('/community/{user}/status', [CommunityController::class, 'updateStatus'])->name('community.status');
    Route::delete('/community/{user}', [CommunityController::class, 'destroy'])->name('community.destroy');
    Route::get('/assignments', [RouteAssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/assignments', [RouteAssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{assignment}', [RouteAssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::patch('/requests/{transportRequest}', [TransportRequestController::class, 'review'])->name('requests.review');
});

Route::middleware(['auth', 'role:guardian,driver,monitor,administrator'])->group(function () {
    Route::get('/requests', [TransportRequestController::class, 'index'])->name('requests.index');
});

Route::middleware(['auth', 'role:guardian,driver,monitor'])->group(function () {
    Route::post('/requests', [TransportRequestController::class, 'store'])->name('requests.store');
});

Route::middleware(['auth', 'role:administrator,monitor'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/absence-notices', [AbsenceNoticeController::class, 'monitorIndex'])->name('absences.monitor');
    Route::patch('/absence-notices/{absenceNotice}', [AbsenceNoticeController::class, 'resolve'])->name('absences.resolve');
    Route::get('/developments', [DevelopmentController::class, 'index'])->name('developments.index');
    Route::post('/developments', [DevelopmentController::class, 'store'])->name('developments.store');
});

Route::middleware(['auth', 'role:monitor'])->group(function () {
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
});

Route::middleware(['auth', 'role:driver'])->group(function () {
    Route::get('/vehicle', [VehicleController::class, 'edit'])->name('vehicle.edit');
    Route::put('/vehicle', [VehicleController::class, 'update'])->name('vehicle.update');
});

require __DIR__.'/auth.php';
