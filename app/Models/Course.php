<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
    use SoftDeletes;


    protected $guarded = [];
    protected $table = 'courses';


    public function enrollments() : HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }


    public function getStatusLabelAttribute()
    {
        return match ($this->status)
        {
            'draft' => 'مسودة',
            'under_review' => 'قيد المراجعة',
            'published' => 'منشور',
            'suspended' => 'موقوف',
        };
    }


    public function getStatusColorAttribute()
    {
        return match($this->status)
        {
            'draft' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
            'under_review' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
            'published' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
            'suspended' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
        };
    }

}
