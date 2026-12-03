<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingDiary extends Model
{
    protected $table = 'b0818_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'attachment_ref', 'cost_impact', 'public_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
