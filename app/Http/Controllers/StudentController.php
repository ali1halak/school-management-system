<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Classroom;
use App\Models\Student;

class StudentController extends Controller
{
   
    public function index()
    {
        $students = Student::with('classroom')->latest()->paginate(10);

        return view('students.index', compact('students'));
    }

    
    public function create()
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('students.create', compact('classrooms'));
    }

   
    public function store(StoreStudentRequest $request)
    {
        
        $request->validated();

        
        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'birth_date' => $request->birth_date,
            'phone' => $request->phone,
            'classroom_id' => $request->classroom_id,
        ]);

        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح.');
    }

   
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::orderBy('name')->get();

        return view('students.edit', compact('student', 'classrooms'));
    }

  
    public function update(UpdateStudentRequest $request, string $id)
    {
        $student = Student::findOrFail($id);
        $validated = $request->validated();

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }

    
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $studentName = $student->name;

        $student->delete();

        return redirect()->back()->with('success', "تم حذف الطالب ({$studentName}) بنجاح.");
    }
}