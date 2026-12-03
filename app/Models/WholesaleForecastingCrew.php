<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingCrew extends Model
{
    protected $table = 'b0818_crew';

    protected $fillable = ['skill_name', 'review_on', 'overtime_ok', 'crew_note', 'emergency_name', 'shift_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
