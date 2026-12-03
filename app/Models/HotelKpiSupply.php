<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiSupply extends Model
{
    protected $table = 'b0573_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'next_delivery', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
