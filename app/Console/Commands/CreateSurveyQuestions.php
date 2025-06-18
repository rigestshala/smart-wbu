<?php

namespace App\Console\Commands;

use App\Models\Semester;
use App\Models\SurveyQuestion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateSurveyQuestions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'survey:create-questions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy survey questions from the previous normal type semester to the current semester';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $currentSemesterId = Semester::find(81)->id; //app('currentSemester')->id;
        $previousSemester = Semester::find(79);
        // $previousSemester = Semester::where('type', 'normal')
        //     ->where('id', '<', $currentSemesterId)
        //     ->orderBy('id', 'desc')
        //     ->first();

        if (!$previousSemester) {
            $this->error('No previous normal type semester found.');
            return Command::FAILURE;
        }

        $questions = SurveyQuestion::where('semester_id', $previousSemester->id)->get();

        if ($questions->isEmpty()) {
            $this->info('No survey questions found in the previous semester.');
            return Command::SUCCESS;
        }

        DB::transaction(function () use ($questions, $currentSemesterId) {
            foreach ($questions as $question) {
                SurveyQuestion::create([
                    'semester_id' => $currentSemesterId,
                    'lang_id' => $question->lang_id,
                    'order' => $question->order,
                    'text' => $question->text,
                ]);
            }
        });

        $this->info('Survey questions successfully copied from semester ID ' . $previousSemester->id . ' to semester ID ' . $currentSemesterId);
        return Command::SUCCESS;
    }
}
