<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationCash extends Model
{
    protected $table = 'b0219_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
