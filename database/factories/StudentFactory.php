<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Country;
use App\Models\Student;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->firstName(),
            'surname' => $this->faker->lastName(),
            'father_name' => $this->faker->firstName(),
            'gender' => $this->faker->boolean,
            'birthdate' => $this->faker->dateTimeThisCentury(),
            'birthplace_district' => $this->faker->city(),
            'birthplace_municipality' => $this->faker->city(),
            'birthplace_city' => $this->faker->city(),
            'birthplace_country_id' => Country::inRandomOrder()->first()->id,
            'id_document_type' => $this->faker->randomElement( array_keys( Student::$document) ),
            'id_personal_number' => $this->faker->sha256,
            'marital_status' => $this->faker->boolean,
            'blood' => $this->faker->randomElement( Student::$blood ),
            'citizenship' => Country::inRandomOrder()->first()->id,
            'second_citizenship' => $this->faker->boolean ? \App\Models\Country::inRandomOrder()->first()->id : null,
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber,
        ];
    }
}
