<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardRecord extends Model
{
    protected $table = 'b0288_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'clinical_note', 'quantity_count', 'window_start'];

    protected $casts = ['fee_amount' => 'decimal:2', 'window_start' => 'datetime'];
}
