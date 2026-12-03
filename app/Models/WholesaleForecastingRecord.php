<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingRecord extends Model
{
    protected $table = 'b0818_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'window_end', 'condition_note', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
