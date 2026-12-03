<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPlannerManufacturingSupply extends Model
{
    protected $table = 'b0170_supply';

    protected $fillable = ['item_name', 'sku_code', 'lead_days', 'next_delivery', 'contact_name', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
