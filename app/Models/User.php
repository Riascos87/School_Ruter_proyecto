<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'last_name',
        'document_type',
        'document',
        'role',
        'status',
        'address',
        'age',
        'phone',
        'driver_license',
        'school_transport_permit',
        'driver_license_document',
        'school_transport_permit_document',
        'vehicle_capacity',
        'guardian_id',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'guardian_id');
    }

    public function vehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class, 'driver_id');
    }

    public function drivenRoutes(): HasMany
    {
        return $this->hasMany(SchoolRoute::class, 'driver_id');
    }

    public function monitoredRoutes(): HasMany
    {
        return $this->hasMany(SchoolRoute::class, 'monitor_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(RouteAssignment::class, 'student_id');
    }

    public function transportRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class, 'requester_id');
    }

    public function reviewedRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class, 'reviewed_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function recordedAttendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'recorded_by');
    }

    public function developments(): HasMany
    {
        return $this->hasMany(Development::class, 'reported_by');
    }

    public function absenceNotices(): HasMany
    {
        return $this->hasMany(AbsenceNotice::class, 'student_id');
    }
}
