<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailSupply extends Model
{
    protected $table = 'b0033_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred', 'quality_ok'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
