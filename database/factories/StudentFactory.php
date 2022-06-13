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
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'father_name' => $this->faker->firstName(),
            'gender' => $this->faker->boolean,
            'photo' =>$this->faker->sha256,
            'birthdate' => $this->faker->date,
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
            'personal_email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber,

            'father_phone' => $this->faker->phoneNumber,
            'father_profession' => $this->faker->jobTitle,
            'father_current_occupation' => $this->faker->jobTitle,
            'mother_phone' => $this->faker->phoneNumber,
            'mother_profession' => $this->faker->jobTitle,
            'mother_current_occupation' => $this->faker->jobTitle,
            'home_phone' => $this->faker->phoneNumber,

            'address' => $this->faker->address,
            'address_city' => $this->faker->city,
            'address_district' => $this->faker->city,
            'address_municipality' => $this->faker->city,
            'address_country_id' => Country::inRandomOrder()->first()->id,
            'family_address' => $this->faker->address,
            'family_address_city' => $this->faker->city,
            'family_address_district' => $this->faker->city,
            'family_address_municipality' => $this->faker->city,
            'family_address_country_id' => Country::inRandomOrder()->first()->id,
        ];
    }
}
//
//$studentFields = [
//
//    "high_school" => [
//        "school_name" => null,
//        "school_city" => null,
//        "graduation_date" => null,
//        "matriculation_no" => null,
//        "diploma_no" => null,
//        "average" => null,
//        "average_vkm" => null,
//    ],
//    "university" => [
//        "school_name" => null,
//        "school_city" => null,
//        "graduation_date" => null,
//        "matriculation_no" => null,
//        "diploma_no" => null,
//        "average" => null,
//    ],
//]
