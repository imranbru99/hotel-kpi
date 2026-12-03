<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiCrew extends Model
{
    protected $table = 'b0573_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'active_crew', 'skill_name', 'review_on', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
