<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailRecord extends Model
{
    protected $table = 'b0033_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'taxable_item', 'approved_flag'];

    protected $casts = ['sold_on' => 'date', 'taxable_item' => 'boolean', 'approved_flag' => 'boolean'];
}
