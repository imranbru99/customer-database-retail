<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailParty extends Model
{
    protected $table = 'b0033_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'city_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
