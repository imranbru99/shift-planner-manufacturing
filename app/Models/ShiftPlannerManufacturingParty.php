<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPlannerManufacturingParty extends Model
{
    protected $table = 'b0170_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'reference_code', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
