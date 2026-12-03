<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingIntegrationCrew extends Model
{
    protected $table = 'b0219_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'active_crew', 'station_name', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
