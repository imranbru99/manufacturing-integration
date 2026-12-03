<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationDiary extends Model
{
    protected $table = 'b0219_diary';

    protected $fillable = ['location_name', 'closed_flag', 'severity', 'witness_name', 'attachment_ref', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
