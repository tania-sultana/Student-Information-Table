<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentCreateRequest;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('index', compact('students'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(StudentCreateRequest $request)
    {
        // dd($request->all());
        $fileName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/students'), $filename);
            $fileName = $filename;
        }
        
        Student::create([
            'name' => $request->name,
            'roll' => $request->roll,
            'address' => $request->address,
            'phone' => $request->phone,
            'image' => $fileName,
        ]);

        return to_route('student.index')->with('success', 'Student added successfully!');
    }

    public function edit(Student $student)
    {
        return view('edit', compact('student'));
    }

    public function update(StudentCreateRequest $request, Student $student)
    {
        $fileName = $student->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/students'), $filename);
            $fileName = $filename;
        }

        $student->update(
            [
                'name' => $request->name,
                'roll' => $request->roll,
                'address' => $request->address,
                'phone' => $request->phone,
                'image' => $fileName,
            ]
        );

        return to_route('student.index')->with('success', 'Student updated successfully!');
    }

    public function delete(Student $student)
    {
        $path = public_path('assets/images/students/' . $student->image);
        if ($student->image && file_exists($path)) {
            unlink($path);
        }

        $student->delete();

        return to_route('student.index')->with('success', 'Student deleted successfully!');
    }
}
