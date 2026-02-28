<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::where('status','published')->latest()->paginate(5);
        return view('backend.index', compact('courses'));
    }


    public function search(Request $request)
    {
        $query = trim($request->search); // trim() تشيل المسافات من البداية والنهاية

    if (!$query || strlen($query) < 2) {
        return response()->json([
            'courses' => [],
            'students' => [],
        ]);
    }
        $courses = Course::where('name', 'like', "{$query}%")->select('id','name')->limit(6)->get();   //ليه كتبنا id أصلاً؟ 🤔 🎯 السبب الأساسي عشان لما المستخدم يضغط على نتيجة لازم نوديه لصفحة التفاصيل.
        $student = Student::where('name', 'like' , "{$query}%" )->select('id','name')->limit(6)->get();
        return response()->json([
                'courses' => $courses,
                'students' => $student,
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
