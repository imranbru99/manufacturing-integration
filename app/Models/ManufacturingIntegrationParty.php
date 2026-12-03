<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationParty extends Model
{
    protected $table = 'b0219_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'priority_band', 'window_end', 'condition_note'];

    protected $casts = ['window_end' => 'datetime'];
}
