<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationSupply extends Model
{
    protected $table = 'b0219_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'next_delivery', 'min_order', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
