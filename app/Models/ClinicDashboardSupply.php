<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicDashboardSupply extends Model
{
    protected $table = 'b0288_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'preferred', 'min_order', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
