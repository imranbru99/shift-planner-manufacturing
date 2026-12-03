<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPlannerManufacturingCrew extends Model
{
    protected $table = 'b0170_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'hired_on', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
