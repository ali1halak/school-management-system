<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Classroom;
use App\Models\Teacher;

class TeacherController extends Controller
{
    
    public function index()
    {
        $teachers = Teacher::with('classroom')->latest()->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

   
    public function create()
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('teachers.create', compact('classrooms'));
    }

    
    public function store(StoreTeacherRequest $request)
    {
      
        $request->validated();

        Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialization' => $request->specialization,
            'classroom_id' => $request->classroom_id,
        ]);

        return redirect()->route('teachers.index')->with('success', 'تم إضافة المعلم بنجاح.');
    }

    
    public function edit(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $classrooms = Classroom::orderBy('name')->get();

        return view('teachers.edit', compact('teacher', 'classrooms'));
    }

    
    public function update(UpdateTeacherRequest $request, string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $validated = $request->validated();

        $teacher->update($validated);

        return redirect()->route('teachers.index')->with('success', 'تم تحديث بيانات المعلم بنجاح.');
    }

    
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacherName = $teacher->name;

        $teacher->delete();

        return redirect()->back()->with('success', "تم حذف المعلم ({$teacherName}) بنجاح.");
    }
}