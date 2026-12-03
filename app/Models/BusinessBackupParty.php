<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupParty extends Model
{
    protected $table = 'b0940_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'owner_name', 'money_amount', 'window_end'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
