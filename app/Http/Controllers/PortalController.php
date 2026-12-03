<?php
namespace App\Http\Controllers;
use App\Models\{Course,Staff,Message};
use App\Http\Requests\MessageRequest;
class PortalController extends Controller {
 public function courses(\Illuminate\Http\Request $request){$term = trim($request->validate(['q'=>'nullable|string|max:100'])['q'] ?? ''); $courses = Course::orderBy('code')->when($term !== '', fn($query) => $query->where(fn($q) => $q->where('code','like','%'.$term.'%')->orWhere('name','like','%'.$term.'%')))->get(); return view('portal.courses',compact('courses','term'));}
 public function course(Course $course){return view('portal.course',compact('course'));}
 public function staff(){return view('portal.staff',['staff'=>Staff::all()]);}
 public function contact(MessageRequest $request){Message::create($request->validated());return back()->with('status','Your message has been saved for the HOD.');}
}
