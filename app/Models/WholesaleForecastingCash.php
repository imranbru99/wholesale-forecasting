<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleForecastingCash extends Model
{
    protected $table = 'b0818_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'money_note', 'issued_on', 'paid_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
