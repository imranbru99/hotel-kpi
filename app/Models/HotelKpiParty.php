<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelKpiParty extends Model
{
    protected $table = 'b0573_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'due_on', 'source_name', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
