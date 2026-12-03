<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationRecord extends Model
{
    protected $table = 'b0219_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'due_on', 'money_amount', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
