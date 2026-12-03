<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiCash extends Model
{
    protected $table = 'b0573_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'reference_code', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
