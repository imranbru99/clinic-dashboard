<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardCrew extends Model
{
    protected $table = 'b0288_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hourly_rate', 'hired_on', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
