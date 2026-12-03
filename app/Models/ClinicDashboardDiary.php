<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardDiary extends Model
{
    protected $table = 'b0288_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'public_flag', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
