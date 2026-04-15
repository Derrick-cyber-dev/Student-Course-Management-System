<?php
namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function show($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return view('courses.notfound');
        }

        $students = $course->students;

        return view('courses.show', compact('course', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string'
        ]);

        Course::create(['title' => $request->title]);
        return redirect('/courses');
    }

    public function destroy($id)
    {
        Course::find($id)->delete();
        return redirect('/courses');
    }
}
