<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Trait\UploadImage;
use App\Models\Course;

class CourseController extends Controller
{

    use UploadImage;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::latest()->paginate(10);
        return view('backend.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $course = $request->validated();

        if ($request->hasFile('image')) {
            //without trait
            // $path = $request->file('image')->store('courses','public');
            // $course['image'] = $path;     


            //with trait
            $course['image'] = $this->uploadImage($request->file('image'), 'courses');
        }

        Course::create($course);

        return redirect()->route('courses.index')->with('success', 'تم إضافة الكورس بنجاح.');
    }


    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        return view('backend.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($course->image) {
                $this->deleteImage($course->image);
            }

            $data['image'] = $this->uploadImage(
                $request->file('image'),
                'courses'
            );
        }

        $course->update($data);

        return redirect()
            ->route('courses.index')
            ->with('success', 'تم تعديل بيانات الكورس بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->back();
    }
}
