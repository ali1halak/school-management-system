<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\Classroom;

class ClassroomController extends Controller
{
   
    public function index()
    {
        $classrooms = Classroom::withCount(['teachers', 'students'])->latest()->paginate(10);

        return view('classrooms.index', compact('classrooms'));
    }

   
    public function create()
    {
        return view('classrooms.create');
    }

    
    public function store(StoreClassRequest $request)
    {
        
        $request->validated();

        
        Classroom::create([
            'name' => $request->name,
            'description' => $request->description,
            'capacity' => $request->capacity,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'تم إضافة الصف بنجاح.');
    }

  
    public function show(string $id)
    {
        
        $classroom = Classroom::with(['students', 'teachers'])->findOrFail($id);

        return view('classrooms.show', compact('classroom'));
    }

    
    public function edit(string $id)
    {
        $classroom = Classroom::findOrFail($id);

        return view('classrooms.edit', compact('classroom'));
    }

   
    public function update(UpdateClassRequest $request, string $id)
    {
        $classroom = Classroom::findOrFail($id);
        $validated = $request->validated();

        $classroom->update($validated);

        return redirect()->route('classrooms.index')->with('success', 'تم تحديث بيانات الصف بنجاح.');
    }

 
    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroomName = $classroom->name;

        $classroom->delete();

        return redirect()->back()->with('success', "تم حذف الصف الدراسي ({$classroomName}) بنجاح.");
    }
}