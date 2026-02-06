<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'lesson_id',
        'name',
        'email',
        'course_id',
        'start_date',
        'status',
        'order_id',
    ];

    public function course(){
        return $this->belongsTo(Course::class,'course_id');
    }

    public function lesson(){
        return $this->belongsTo(Lesson::class,'lesson_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
