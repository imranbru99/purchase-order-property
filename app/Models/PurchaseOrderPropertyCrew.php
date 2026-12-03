<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderPropertyCrew extends Model
{
    protected $table = 'b0422_crew';

    protected $fillable = ['station_name', 'skill_name', 'emergency_name', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
