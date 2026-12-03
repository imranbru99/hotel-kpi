<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiRecord extends Model
{
    protected $table = 'b0573_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'priority_band', 'money_amount', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean', 'money_amount' => 'decimal:2'];
}
