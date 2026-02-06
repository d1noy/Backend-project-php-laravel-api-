<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\LessonRequest;
use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Models\Course;


class LessonController extends Controller
{
    /**
     * form lesson
     * 
     * @param Course $course
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Course $course){
        // $lesson = $course->lessons()->withCount('orders')->get();
        return view('lessons.index', [
            'course' => $course,
            'lessons' => $course->lessons,
        ]);
    }
    /**
     * Form lesson create
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function create(Course $course){
        return view('lessons.create', compact('course'));
    }

    /**
     * Create lesson
     * 
     * @param Course $course
     * @param Lesson $lesson
     * @param LessonRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Course $course, Lesson $lesson,LessonRequest $request ){
        if($course->lessons()->count()>=5){
            return redirect()
            ->back()
            ->withErrors([
                'limit' => 'В одном курсе может быть 5 уроков',
            ]);
        }
        $lesson = $course->lessons()->create($request->validated());
        return redirect()->route('lessons.index', ['course'=> $course]);
    }

    /**
     * Edit lesson form
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Lesson $lesson){
        return view('lessons.edit', compact('lesson'));
    }

    /**
     * Update lesson
     * 
     * @param Lesson $lesson
     * @param LessonRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Lesson $lesson, LessonRequest $request){
        $lesson->update($request->validated());
        return redirect()->route('lessons.index', $lesson->courses);
    }

    public function destroy(Lesson $lesson){
        $lesson->delete();
        return redirect()->route('lessons.index', $lesson->courses);
    }

    public function list(Lesson $lesson){
        return view('lessons.list', [
            'lessons' => Lesson::orderBy('id', 'DESC')->get(),
        ]);
    }
}
