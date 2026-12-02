<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailCash extends Model
{
    protected $table = 'b0033_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'method_name', 'chase_on', 'late_fee'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
