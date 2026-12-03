<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolRoute extends Model
{
    protected $fillable = [
        'name',
        'direction',
        'institution',
        'destination',
        'itinerary',
        'departure_time',
        'arrival_time',
        'driver_id',
        'monitor_id',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime:H:i',
            'arrival_time' => 'datetime:H:i',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'monitor_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(RouteAssignment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'route_assignments',
            'school_route_id',
            'student_id'
        )->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function developments(): HasMany
    {
        return $this->hasMany(Development::class);
    }

    public function absenceNotices(): HasMany
    {
        return $this->hasMany(AbsenceNotice::class);
    }
}
