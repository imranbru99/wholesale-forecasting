<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingSupply extends Model
{
    protected $table = 'b0818_supply';

    protected $fillable = ['tax_number', 'pack_qty', 'last_cost', 'lead_days', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
