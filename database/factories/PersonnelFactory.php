<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
            'title' => $this->faker->randomElement(['Mr', 'Mrs', 'PhD', 'Msc', 'MA', 'BA']),
            'name' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'father_name' => $this->faker->firstName(),
            'photo' => $this->faker->sha256,
            'birthdate' => $this->faker->dateTimeThisCentury(),
            'birth_place' => $this->faker->city(),
            'birthplace_country_id' => \App\Models\Country::inRandomOrder()->first()->id,
            'gender' => $this->faker->boolean,
            'id_document_type' => $this->faker->randomElement(['passport', 'id_card']),
            'id_number' => $this->faker->sha256,
            'security_number' => $this->faker->sha256,
            'employment_type' => $this->faker->boolean,
            'email' => $this->faker->unique()->safeEmail(),
            'citizenship' => \App\Models\Country::inRandomOrder()->first()->id,
        ];
    }
}
