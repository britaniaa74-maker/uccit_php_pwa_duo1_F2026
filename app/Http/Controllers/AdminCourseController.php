<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Http\Requests\CourseRequest;
class AdminCourseController extends Controller {
 public function index(){return view('portal.admin.courses',['courses'=>Course::orderBy('code')->get()]);}
 public function create(){return view('portal.admin.course-form',['course'=>new Course]);}
 public function store(CourseRequest $request){Course::create($request->validated());return redirect()->route('admin.courses.index')->with('status','Course added.');}
 public function edit(Course $course){return view('portal.admin.course-form',compact('course'));}
 public function update(CourseRequest $request,Course $course){$course->update($request->validated());return redirect()->route('admin.courses.index')->with('status','Course updated.');}
 public function destroy(Course $course){$course->delete();return back()->with('status','Course deleted.');}
}
