<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailDiary extends Model
{
    protected $table = 'b0033_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'witness_name', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
