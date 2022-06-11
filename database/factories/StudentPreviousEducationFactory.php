<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\StudentLanguageInfo;
use App\Models\StudentPreviousEducation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentPreviousEducation>
 */
class StudentPreviousEducationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'education_type' => $this->faker->randomKey(StudentPreviousEducation::$education_types),
            'school_name' => $this->faker->name,
            'school_type' => $this->faker->randomKey(StudentPreviousEducation::$school_types),
            'school_city' => $this->faker->city,
            'school_country_id' => Country::inRandomOrder()->first()->id,
            'graduation_date' => $this->faker->date,
            'average' => $this->faker->randomFloat(2,0,10),
            'average_vkm' => $this->faker->boolean ? $this->faker->randomFloat(2,0,10) : null,
            'study_language_id' => \DB::table('student_languages')->get()->random()->id,
            'diploma_no' => $this->faker->sha256,
            'faculty' => $this->faker->name,
            'department' => $this->faker->name,
            'program' =>  $this->faker->name,
            'matriculation_no' => $this->faker->boolean ? str($this->faker->sha256)->limit(20, '') : null,
        ];
    }

    public function highSchool()
    {
        return $this->state(function (array $attributes) {
            return [
                'education_type' => array_search('high school', StudentPreviousEducation::$education_types),
            ];
        });
    }

    public function university()
    {
        return $this->state(function (array $attributes) {
            return [
                'education_type' => $this->faker->randomElement([2, 3]),
            ];
        });
    }
}
