<?php

namespace App\Http\Controllers;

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
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'roll' => 'required|unique:students,roll',
            'address' => 'required',
            'phone' => 'required',
            // 'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['name', 'roll', 'address', 'phone']);
        $fileName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/students'), $filename);
            $data['image'] = $filename;
        }

        Student::create($data);

        return redirect()->route('student.index')->with('success', 'Student added successfully!');
    }
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'roll' => 'required|unique:students,roll,' . $student->id,
            'address' => 'required',
            'phone' => 'required',
            // 'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['name', 'roll', 'address', 'phone']);


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/students'), $filename);
            $data['image'] = $filename;
        }

        $student->update($data);

        return redirect()->route('student.index')->with('success', 'Student updated successfully!');
    }

    public function delete($id)
    {
        $student = Student::findOrFail($id);

        if ($student->image && file_exists(public_path('assets/images/students/' . $student->image))) {
            unlink(public_path('assets/images/students/' . $student->image));
        }

        $student->delete();

        return redirect()->route('student.index')->with('success', 'Student deleted successfully!');
    }
}
