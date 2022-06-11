<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Personnel;
use App\Models\StudentLanguageInfo;
use App\Models\StudentPreviousEducation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Personnel::factory(10)->create();
        $this->addStudents();
    }

    private function addStudents($number = 20)
    {
        collect(range(0, $number - 1))
            ->each(function () {
                $studentFactory = Student::factory()
                    ->has(
                        StudentLanguageInfo::factory()->count(rand(0, 5)), 'languageInfo')
                    ->has(
                        StudentPreviousEducation::factory()->highSchool(), 'highSchool');

                if (array_rand([true, false]))
                {
                    $studentFactory = $studentFactory->has(
                        StudentPreviousEducation::factory()->university(), 'previousUniversity');
                }

                $studentFactory->create();

            });
    }
}
