<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildScheduleEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'day',
        'slot',
        'subject',
        'notes',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
