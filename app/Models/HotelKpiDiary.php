<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiDiary extends Model
{
    protected $table = 'b0573_diary';

    protected $fillable = ['entry_title', 'location_name', 'closed_flag', 'severity', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
