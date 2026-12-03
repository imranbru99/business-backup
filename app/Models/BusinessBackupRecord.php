<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessBackupRecord extends Model
{
    protected $table = 'b0940_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'finished', 'desk_note', 'opened_on'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'finished' => 'boolean', 'opened_on' => 'date'];
}
