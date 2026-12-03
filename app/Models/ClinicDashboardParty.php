<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardParty extends Model
{
    protected $table = 'b0288_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'consent_on_file', 'tax_amount'];

    protected $casts = ['balance_due' => 'decimal:2', 'consent_on_file' => 'boolean', 'tax_amount' => 'decimal:2'];
}
