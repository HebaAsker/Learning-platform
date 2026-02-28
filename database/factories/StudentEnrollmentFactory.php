<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentEnrollment>
 */
class StudentEnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => $this->faker->randomElement(['active','completed','cancelled']),
            'enrolled_at' => $this->faker->dateTimeBetween('-1 year','now'),

            ];
        }
            // مش حاطين student_id و course_id هناعشان هنربطهم من خلال العلاقة في السييدر.
}
