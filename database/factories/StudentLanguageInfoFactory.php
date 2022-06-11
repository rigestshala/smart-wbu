<?php

namespace Database\Factories;

use App\Models\StudentLanguageInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentLanguageInfo>
 */
class StudentLanguageInfoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'language_id' => \DB::table('student_languages')->get()->random()->id,
            'is_native' => $this->faker->boolean,
            'level' => $this->faker->randomElement(StudentLanguageInfo::$level),
            "exam_type" => $this->faker->name,
            "exam_date" => $this->faker->dateTimeThisDecade,
            "score" => $this->faker->numberBetween(0,100),
        ];
    }
}
