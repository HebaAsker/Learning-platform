<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('backend.students.index',compact('students'));
    }

    public function show(string $id)
    {
        $student = Student::with('enrollments')->findOrFail($id);
        return view('backend.students.show',compact('student'));
    }

}
