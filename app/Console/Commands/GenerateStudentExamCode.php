<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;

class GenerateStudentExamCode extends Command
{
    protected $signature = 'wbu:exam-code-generate {semester_id}';
    
    protected $description = 'Generate unique, student-memorable exam codes';

    public function handle()
    {
        $words = [
            "SUN","MOON","STAR","SKY","CLOUD","RAIN","SNOW","TREE","LEAF","ROCK",
            "RIVER","STREAM","HILL","PATH","SAND","WIND","WAVE","FLOW","FIELD","GROUND",
            "HOUSE","DOOR","WINDOW","CHAIR","TABLE","BED","BOOK","PEN","KEY","LAMP",
            "FAN","MAT","CLOTH","SHOE","BAG","CUP","PLATE","CLOCK","TAP","BELL",
            "CARD","PAPER","NOTE","WALL","ROPE","KNOB","TILE","SPOT","LINE","DOT"
        ];

        $students = Student::where('status', 'ongoing')->get();
        $semester_id = $this->argument('semester_id');

        $existingCodes = [];

        foreach ($students as $student) {
            $inserted = false;
            while (!$inserted) {
                // Generate a memorable code: WORD1-WORD2-NUMBER
                $word1 = $words[array_rand($words)];
                $word2 = $words[array_rand($words)];
                $number = rand(10, 99); // 2-digit number

                // $code = strtoupper("$word1-$word2-$number");

                $code = strtoupper(\Str::random(8));

                // Ensure uniqueness across this semester
                if (!in_array($code, $existingCodes)) {
                    \DB::beginTransaction();
                    $student->examCode()->create([
                        'semester_id' => $semester_id,
                        'code' => $code,
                    ]);
                    \DB::commit();

                    $existingCodes[] = $code;
                    $inserted = true;
                }
            }
        }

        $this->info('Student-memorable codes generated successfully.');
    }
}
