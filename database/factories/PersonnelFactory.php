<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use \App\Models\Country;
use \App\Models\Personnel;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class PersonnelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->randomElement( Personnel::$title ),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'father_name' => $this->faker->firstName(),
            'photo' => $this->faker->sha256,
            'birthdate' => $this->faker->dateTimeThisCentury(),
            'birthplace_city' => $this->faker->city(),
            'birthplace_country_id' => Country::inRandomOrder()->first()->id,
            'gender' => $this->faker->boolean,
            'id_document_type' => $this->faker->randomElement( Personnel::$document ),
            'id_personal_number' => $this->faker->sha256,
            'security_number' => $this->faker->sha256,
            'employment_type' => $this->faker->boolean,
            'email' => $this->faker->unique()->safeEmail(),
            'citizenship' => Country::inRandomOrder()->first()->id,
        ];
    }
}
