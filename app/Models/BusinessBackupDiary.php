<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupDiary extends Model
{
    protected $table = 'b0940_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'entry_body', 'attachment_ref', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
