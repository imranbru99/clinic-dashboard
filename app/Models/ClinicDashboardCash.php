<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardCash extends Model
{
    protected $table = 'b0288_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'issued_on', 'due_on', 'net_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
