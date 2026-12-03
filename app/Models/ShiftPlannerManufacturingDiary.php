<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPlannerManufacturingDiary extends Model
{
    protected $table = 'b0170_diary';

    protected $fillable = ['next_step', 'happened_on', 'happened_at', 'closed_flag', 'entry_body', 'minutes_spent'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
