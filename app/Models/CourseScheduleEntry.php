<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseScheduleEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'day',
        'slot',
        'subject',
        'notes',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
