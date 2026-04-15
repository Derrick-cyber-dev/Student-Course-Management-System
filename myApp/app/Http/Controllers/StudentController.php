<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function edit($id)
    {
        $student = Student::find($id);
        $courses = Course::all();            
        return view('students.edit', compact('student', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer|min:1',
            'id_courses' => 'required|exists:courses,id'
        ]);

        Student::create([
            'name' => $request->name,
            'age' => $request->age,
            'id_courses' => $request->id_courses
        ]);

        return redirect('/students');
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return redirect('/students');
        }

        $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer|min:1',
            'id_courses' => 'required|exists:courses,id'
        ]);

        $student->update([
            'name' => $request->name,
            'age' => $request->age,
            'id_courses' => $request->id_courses
        ]);

        return redirect('/students');
    }


    public function destroy($id)
    {
        Student::find($id)->delete();
        return redirect('/students');
    }
}
