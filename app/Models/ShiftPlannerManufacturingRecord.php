<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPlannerManufacturingRecord extends Model
{
    protected $table = 'b0170_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'released', 'due_on', 'sequence_no'];

    protected $casts = ['released' => 'boolean', 'due_on' => 'date'];
}
