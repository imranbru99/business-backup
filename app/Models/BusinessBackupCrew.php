<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupCrew extends Model
{
    protected $table = 'b0940_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'phone_no', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
