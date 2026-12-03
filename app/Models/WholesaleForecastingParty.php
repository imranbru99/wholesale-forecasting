<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingParty extends Model
{
    protected $table = 'b0818_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'money_amount', 'handler_name', 'external_ref'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
