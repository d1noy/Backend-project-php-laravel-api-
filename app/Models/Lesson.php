<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'name',
        'description',
        'video_link',
        'hours',
        'course_id'
    ];

    public function courses(){
        return $this->hasOne(Course::class, 'id', 'course_id');
    }

     public function orders(){
        return $this->hasMany(Order::class, 'lesson_id');
    }
}
