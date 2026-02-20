<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'grade',
        'section',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scheduleEntries()
    {
        return $this->hasMany(ChildScheduleEntry::class);
    }
}
