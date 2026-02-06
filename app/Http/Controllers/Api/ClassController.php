<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Http\Resources\CourseCollection;

class ClassController extends Controller
{
    public function courses(Request $request){
        $perPage = $request->get('per_page', 5);
        $course = Course::paginate($perPage);
        return new CourseCollection($course);
    }

    public function lessons(){
        return LessonResource::collection(Lesson::all());
    }

    public function payment(Request $request, Course $course){
        if(now()->gte($course->start_date) || now()->gt($course->end_date)){
            return response()->json([
                "error" => 'Нельзя записатьася на данный курс'
            ]);
        }

        return response()->json([
            "pay_url" => url('/payment{$course->id}')
        ]);
    }
}
