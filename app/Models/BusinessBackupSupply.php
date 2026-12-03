<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupSupply extends Model
{
    protected $table = 'b0940_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
