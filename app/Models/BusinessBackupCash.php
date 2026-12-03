<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupCash extends Model
{
    protected $table = 'b0940_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'method_name', 'reference_code', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'chase_on' => 'date'];
}
