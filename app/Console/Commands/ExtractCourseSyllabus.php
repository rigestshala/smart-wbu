<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;

class ExtractCourseSyllabus extends Command
{
    protected $signature = 'analyze:extract-course-syllabus {--courseCode= : Course code (optional, processes all if omitted)} {--semesterId=15 : Semester ID}';

    protected $description = 'Extract course syllabus data from public/old-curricula (en/sq folders)';

    public function handle()
    {
        $courseCode = $this->option('courseCode');
        $semesterId = (int) $this->option('semesterId');
        $basePath = public_path('old-curricula');

        $enPath = $basePath . '/en';
        $sqPath = $basePath . '/sq';

        if (!is_dir($enPath) || !is_dir($sqPath)) {
            $this->error("Missing en/ or sq/ folder in: {$basePath}");
            return 1;
        }

        $enFiles = glob($enPath . '/*.json');
        $processed = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($enFiles as $enFile) {
            $filename = basename($enFile);
            $sqFile = $sqPath . '/' . $filename;

            try {
                $enContents = file_get_contents($enFile);
                if (empty($enContents)) {
                    continue;
                }

                $enData = json_decode($enContents, true);
                if (!$enData || !isset($enData['data']['courseinfo'])) {
                    continue;
                }

                $sqContents = file_exists($sqFile) ? file_get_contents($sqFile) : null;
                $sqData = ($sqContents && !empty($sqContents)) ? json_decode($sqContents, true) : null;

                $enCourseInfo = $enData['data']['courseinfo'];
                $sqCourseInfo = ($sqData && isset($sqData['data']['courseinfo'])) ? $sqData['data']['courseinfo'] : null;
                $refcode = $enCourseInfo['refcode'];

                // Detect language prefix (e.g., EN-CSE101 or AL-CSE101)
                $langPrefix = null;
                $lookupCode = $refcode;
                if (preg_match('/^(EN|AL)-(.+)$/i', $refcode, $prefixMatch)) {
                    $langPrefix = strtoupper($prefixMatch[1]); // 'EN' or 'AL'
                    $lookupCode = $prefixMatch[2];
                }

                if ($courseCode && $refcode !== $courseCode && $lookupCode !== $courseCode) {
                    continue;
                }

                // Find the course, matching by language in course_definition_versions if prefix exists
                if ($langPrefix) {
                    $targetLanguage = $langPrefix === 'EN' ? 'english' : 'albanian';
                    $COURSE = Course::where('code', $lookupCode)
                        ->where('semester_id', $semesterId)
                        ->whereHas('version', fn($q) => $q->where('language', $targetLanguage))
                        ->first();
                } else {
                    $COURSE = Course::firstWhere([
                        'code' => $refcode,
                        'semester_id' => $semesterId,
                    ]);
                }

                if (!$COURSE) {
                    $this->warn("Course not found: {$refcode} (file: {$filename})");
                    $skipped++;
                    continue;
                }

                if ($COURSE->syllabuses()->count() > 0) {
                    $this->warn("Course already has a syllabus: {$refcode}");
                    $skipped++;
                    continue;
                }

                $this->info("Processing: {$refcode} → {$COURSE->code} (file: {$filename})");

                // Update evaluation component counts and percentages
                $this->updateEvaluationComponents($COURSE, $enCourseInfo, $semesterId);

                // Extract syllabus data from both languages
                $enSyllabus = $enCourseInfo['syllabus'];
                $sqSyllabus = $sqCourseInfo ? $sqCourseInfo['syllabus'] : null;

                // English syllabus
                $enDescription = $this->extractValue($enSyllabus['coursedescription']);
                $enObjectives = $this->extractValue($enSyllabus['courseobjectives']);
                $enBasicConcepts = $this->extractValue($enSyllabus['basicconcepts']);

                // Albanian syllabus
                $sqDescription = $sqSyllabus ? $this->extractValue($sqSyllabus['coursedescription']) : '';
                $sqObjectives = $sqSyllabus ? $this->extractValue($sqSyllabus['courseobjectives']) : '';
                $sqBasicConcepts = $sqSyllabus ? $this->extractValue($sqSyllabus['basicconcepts']) : '';

                // Create Albanian syllabus (lang_id = 1)
                $COURSE->syllabusAlb()->updateOrCreate(
                    ['course_id' => $COURSE->id, 'lang_id' => 1],
                    [
                        'semester_id' => $semesterId,
                        'lang_id' => 1,
                        'is_locked' => false,
                        'course_desc' => $sqDescription ?: $enDescription,
                        'course_objective' => $sqObjectives ?: $enObjectives,
                        'basic_concepts' => $sqBasicConcepts ?: $enBasicConcepts,
                    ]
                );

                // Create English syllabus (lang_id = 2)
                $COURSE->syllabusEn()->updateOrCreate(
                    ['course_id' => $COURSE->id, 'lang_id' => 2],
                    [
                        'semester_id' => $semesterId,
                        'lang_id' => 2,
                        'is_locked' => false,
                        'course_desc' => $enDescription,
                        'course_objective' => $enObjectives,
                        'basic_concepts' => $enBasicConcepts,
                    ]
                );

                $COURSE->refresh();

                // Textbooks and references (from English data)
                $this->importTextbooks($COURSE, $enSyllabus, $semesterId);
                $this->importReferences($COURSE, $enSyllabus, $semesterId);

                // Outlines
                $enOutlines = $enSyllabus['courseoutline']['value'] ?? [];
                $sqOutlines = $sqSyllabus ? ($sqSyllabus['courseoutline']['value'] ?? []) : [];

                $this->importOutlines($COURSE, $enOutlines, $sqOutlines);

                // Outcomes
                $enOutcomes = $this->extractListValue($enSyllabus['learningoutcomes']);
                $sqOutcomes = $sqSyllabus ? $this->extractListValue($sqSyllabus['learningoutcomes']) : [];

                $this->importOutcomes($COURSE, $enOutcomes, $sqOutcomes);

                $processed++;
            } catch (\Exception $e) {
                $this->error("Failed to process {$filename}: {$e->getMessage()}");
                $errors++;
            }
        }

        $this->info("\nDone. Processed: {$processed}, Skipped: {$skipped}, Errors: {$errors}");
        return Command::SUCCESS;
    }

    private function extractValue(array $field): string
    {
        if (!isset($field['value'])) {
            return '';
        }

        if ($field['type'] === 'list') {
            if (is_array($field['value'])) {
                // Could be an array of strings or have 'childs' key
                if (isset($field['value']['childs'])) {
                    return $this->stripHtml(collect($field['value']['childs'])->join("\n"));
                }
                return $this->stripHtml(collect($field['value'])->join("\n"));
            }
        }

        return is_string($field['value']) ? $this->stripHtml($field['value']) : '';
    }

    private function stripHtml(string $text): string
    {
        // Convert <br>, <br/>, <br /> and </p> to newlines before stripping
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = preg_replace('/<\/p>/i', "\n", $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Collapse multiple blank lines into one
        $text = preg_replace("/\n{3,}/", "\n\n", $text);
        return trim($text);
    }

    private function extractListValue(array $field): array
    {
        if (!isset($field['value'])) {
            return [];
        }

        if ($field['type'] === 'list' && is_array($field['value'])) {
            return $field['value'];
        }

        if (is_string($field['value']) && !empty($field['value'])) {
            return [$field['value']];
        }

        return [];
    }

    private function updateEvaluationComponents(Course $course, array $courseInfo, int $semesterId): void
    {
        $components = $courseInfo['syllabus']['evaluationcomponents']['components'] ?? [];

        $evalCompMap = [
            'assignmentproject' => 'assignment',
            'attendance' => 'attendance',
            'exam' => 'exam',
            'finalexam' => 'final',
            'lab' => 'lab',
            'midtermexam' => 'midterm',
            'other' => 'other',
            'seminarsaggregated' => 'seminars',
        ];

        // Handle "Participation" mapping
        $components = collect($components)->map(function ($component) {
            if ($component['category_type'] == '' && $component['category_name'] == 'Participation') {
                $component['category_type'] = 'attendance';
            }
            return $component;
        });

        $evalCompCount = $components->map(function ($component) use ($evalCompMap) {
            return $evalCompMap[$component['category_type']] ?? null;
        })->filter()->countBy();

        $evalCompPercentage = $components->groupBy('category_type')->map(function ($group) {
            return $group->first()['percentage'];
        });

        \DB::table('courses')
            ->where('semester_id', $semesterId)
            ->where('id', $course->id)
            ->update([
                'assignment_count' => $evalCompCount['assignment'] ?? 0,
                'attendance_count' => $evalCompCount['attendance'] ?? 0,
                'quiz_count' => $evalCompCount['exam'] ?? 0,
                'final_count' => $evalCompCount['final'] ?? 0,
                'lab_count' => $evalCompCount['lab'] ?? 0,
                'midterm_count' => $evalCompCount['midterm'] ?? 0,
                'other_count' => $evalCompCount['other'] ?? 0,
                'seminars_count' => $evalCompCount['seminars'] ?? 0,

                'assignment_percent' => $evalCompPercentage['assignmentproject'] ?? 0,
                'attendance_percent' => $evalCompPercentage['attendance'] ?? 0,
                'quiz_percent' => $evalCompPercentage['exam'] ?? 0,
                'final_percent' => $evalCompPercentage['finalexam'] ?? 0,
                'lab_percent' => $evalCompPercentage['lab'] ?? 0,
                'midterm_percent' => $evalCompPercentage['midtermexam'] ?? 0,
                'other_percent' => $evalCompPercentage['other'] ?? 0,
                'seminars_percent' => $evalCompPercentage['seminarsaggregated'] ?? 0,
            ]);
    }

    private function importTextbooks(Course $course, array $syllabus, int $semesterId): void
    {
        $textbooks = collect($syllabus['courseliterature']['value']['textbook']['childs'] ?? [])
            ->map(function ($textbook, $index) use ($course, $semesterId) {
                return [
                    'textbook' => $this->stripHtml($textbook['title']),
                    'order' => $index,
                    'course_id' => $course->id,
                    'semester_id' => $semesterId,
                ];
            })->toArray();

        $this->updateRelationship($course, $textbooks, 'textbooks');
    }

    private function importReferences(Course $course, array $syllabus, int $semesterId): void
    {
        $references = collect($syllabus['courseliterature']['value']['additional']['childs'] ?? [])
            ->map(function ($ref, $index) use ($course, $semesterId) {
                return [
                    'textbook' => $this->stripHtml($ref['title']),
                    'order' => $index,
                    'course_id' => $course->id,
                    'semester_id' => $semesterId,
                ];
            })->toArray();

        $this->updateRelationship($course, $references, 'references');
    }

    private function importOutlines(Course $course, array $enOutlines, array $sqOutlines): void
    {
        // Index sq outlines by week for matching
        $sqOutlinesByWeek = collect($sqOutlines)->keyBy('week');

        // Albanian outlines
        foreach ($enOutlines as $outline) {
            $sqOutline = $sqOutlinesByWeek->get($outline['week']);
            $sqText = $sqOutline['title'] ?? $outline['title'];

            \DB::table('syllabus_outlines')->insert([
                'id' => \Str::uuid(),
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => $this->stripHtml($sqText),
                'order' => $outline['week'],
            ]);
        }

        // English outlines
        foreach ($enOutlines as $outline) {
            \DB::table('syllabus_outlines')->insert([
                'id' => \Str::uuid(),
                'syllabus_id' => $course->syllabusEn->id,
                'text' => $this->stripHtml($outline['title']),
                'order' => $outline['week'],
            ]);
        }
    }

    private function importOutcomes(Course $course, array $enOutcomes, array $sqOutcomes): void
    {
        // Albanian outcomes
        foreach ($enOutcomes as $index => $enOutcome) {
            $sqText = $sqOutcomes[$index] ?? $enOutcome;
            \DB::table('syllabus_outcomes')->insert([
                'id' => \Str::uuid(),
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => $this->stripHtml(is_string($sqText) ? $sqText : ($sqText['outcome'] ?? $enOutcome)),
                'order' => $index + 1,
            ]);
        }

        // English outcomes
        foreach ($enOutcomes as $index => $outcome) {
            \DB::table('syllabus_outcomes')->insert([
                'id' => \Str::uuid(),
                'syllabus_id' => $course->syllabusEn->id,
                'text' => $this->stripHtml(is_string($outcome) ? $outcome : ($outcome['outcome'] ?? '')),
                'order' => $index + 1,
            ]);
        }
    }

    private function updateRelationship($model, $data, string $relationshipName): void
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $model->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');

        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);
        $model->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();

        foreach ($relationshipData as $rel) {
            $model->{$relationshipName}()->updateOrCreate(\Arr::only($rel, 'id'), $rel);
        }
    }
}