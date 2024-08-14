<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScholarshipApplication>
 */
class ScholarshipApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'city' => $this->faker->city,
            'school_name' => $this->faker->company,
            'school_average' => $this->faker->randomFloat(2, 0, 100),
            'interested_program_ids' => implode(',', $this->faker->randomElements(['45', '44', '38', '35', '33'], 2)),
            'interested_scholarship' => $this->faker->sentence,
            'applicant_message' => $this->faker->paragraph,
            'is_albanian' => $this->faker->boolean,
            'status' => $this->faker->randomElement([1, 2, 3]),
            'applicant_contacted' => $this->faker->boolean,
            'admission_note' => $this->faker->text,
            'country_id' => $this->faker->numberBetween(1, 200),
            'scholarship_id' => $this->faker->numberBetween(3, 44),
        ];
    }
}
