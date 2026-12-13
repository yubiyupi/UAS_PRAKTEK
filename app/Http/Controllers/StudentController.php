<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
public function index(Request $request)
{
    $search = $request->search;

    $students = Student::when($search, function ($query) use ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('nis', 'like', "%{$search}%");
    })->latest()->paginate(10);

    return view('students.index', compact('students', 'search'));
}

    // TAMBAHKAN FUNGSI INI
public function create()
{
    return view('students.create');
}

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'name' => 'required',
            'class' => 'required',
            'major' => 'required',
            'gender' => 'required',
            'email' => 'nullable|email',
            'address' => 'nullable',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }



    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'name' => 'required',
            'class' => 'required',
            'major' => 'required',
            'gender' => 'required',
            'email' => 'nullable|email',
            'address' => 'nullable',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }
}
