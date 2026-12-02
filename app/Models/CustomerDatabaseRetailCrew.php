<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDatabaseRetailCrew extends Model
{
    protected $table = 'b0033_crew';

    protected $fillable = ['crew_name', 'role_title', 'station_name', 'skill_name', 'overtime_ok', 'crew_note'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
