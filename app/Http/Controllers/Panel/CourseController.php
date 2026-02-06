<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Course form
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Course $course){
        $course = Course::orderBy('id', 'DESC')->paginate(5);
        return view('courses.index', compact('course'));

    }

    /**
     *  Create course form
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function create(){
        return view('courses.create');
    }

    /**
     * Create course
     * 
     * @param Course $course
     * @param CourseRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Course $course, CourseRequest $request){
        Course::query()->create($request->validated());
        return redirect()->route('admin-panel');
    }

    public function edit(Course $course){
        return view('courses.edit', compact('course'));
    }

    public function update(Course $course, CourseRequest $request){
        Course::query()->update($request->validated());
        return redirect()->route('admin-panel');
    }

    public function destroy(Course $course){
        $course->delete();
        return redirect()->route('admin-panel');
    }
}
