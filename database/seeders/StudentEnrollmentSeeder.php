<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Database\Seeder;

class StudentEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::where('status', 'subscribe')->get();
        $courses = Course::where('status', 'published')->get();


        foreach($students as $student )
        {
            if($courses->count() === 0)
            {
                continue;
            }
            $randomCourses = $courses->random(rand(1,min(5,$courses->count())));

            foreach ($randomCourses as $course)
            {
                $student->courses()->attach($course->id,StudentEnrollment::factory()->make()->toArray());
            }
        }
        
    }


//     المعنى:
// rand(1, 5) → الطالب ممكن يسجل في من 1 لـ 5 كورسات
// لكن لو عدد الكورسات أقل من 5
// منستخدمش رقم أكبر من المتاح
// عشان كده استخدمنا min()



}
