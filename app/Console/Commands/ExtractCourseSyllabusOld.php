<?php

namespace App\Console\Commands;

use App\Services\OpenAIService;
use Illuminate\Console\Command;

class ExtractCourseSyllabusOld extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analyze:extract-course-syllabus-old {folder : Path to the JSON folder} {--courseCode= : Course code} {--showSyllabus}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract course syllabus';


    protected $showSyllabus = false;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $courseCode = $this->option('courseCode');
        $this->showSyllabus = $this->option('showSyllabus') ?? false;

        
        $folderPath = $this->argument('folder');

        // if (!file_exists($filePath)) {
        //     $this->error("The file does not exist at path: {$filePath}");
        //     return 1;
        // }

        if (!is_dir($folderPath)) {
            $this->error("The folder does not exist at path: {$folderPath}");
            return 1;
        }

        // $this->info('Starting import process...');

        $courseSyllabi = [];


        try {
            $files = glob($folderPath . '/*.json');

            // dd($files);
            foreach ($files as $file) {
                try {
                    $data = json_decode(file_get_contents($file), true); // Get first sheet
                    

                    $programData = $data['data']['studyprogram'];
                    $oldProgramId = $programData['id'];
                    $semesters = collect($programData['childs'])->pluck('childs')->flatten(1)->sortBy('index');

                    
                    $years = $data['data']['studyprogram']['childs'];
                    foreach($years as $year){
                        $semesters = $year['childs'];
                        foreach($semesters as $semesterKey => $semester){
                            $courses = $semester['childs'];
                            foreach($courses as $course){
                                if($course['courseinfo']['refcode'] === $courseCode){
                                    if(!isset($courseSyllabi[$programData['name']])) {
                                        $courseSyllabi[$programData['name']] = [];
                                    }

                                    $courseSyllabi[$programData['name']][] = $course;
                                }
                            }
                        }
                    }
                }
                catch(\Exception $e){
                    $this->error("Failed to parse file: {$file}");
                    continue;
                }
            }
        }
        catch(\Exception $e){
            $this->error("Failed to read file: {$file}");
            return 1;
        }

        if(count($courseSyllabi) == 0){
            $this->error("No course syllabi found for course code: {$courseCode}");
            return 1;
        }

        // if(count($courseSyllabi) > 1){
        //     $this->error("Multiple course syllabi found for course code: {$courseCode}");
        //     return 1;
        // }

        $courseSyllabus = [collect($courseSyllabi)->first()];

        
        

        foreach($courseSyllabi as $programName => $syllabi){
            foreach($syllabi as $key => $courseSyllabus) {
                $dash = str_repeat("=", 100);
                // $this->info("\n");
                // $this->info($dash);
                // $this->info("Course Syllabus '{$programName}' for {$courseSyllabus['courseinfo']['refcode']} - {$key}");
                $evaluation = $courseSyllabus['courseevaluation'];
                $syllabus = $courseSyllabus['courseinfo']['syllabus'];
    
                if(false) {
                $this->info("\nCourse Info:\n");

                $this->table([
                    'Name',
                    'Compulsory?',
                    'Language',
                    'LectureHours',
                    'SeminarHours',
                    'LabHours',
                    'ProjectsHours',
                    'PracticeHoursInCourse',
                    'DiplomaHours',
                    'Credits',
                    'ECTS',
                ], 
                [[
                        $courseSyllabus['courseinfo']['name'] ?? '',
                        $courseSyllabus['courseinfo']['coursetype'] ?? null,
                        $courseSyllabus['courseinfo']['courselanguage'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['LectureHours']['value'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['SeminarHours']['value'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['LabHours']['value'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['ProjectsHours']['value'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['PracticeHoursInCourse']['value'] ?? null,
                        $courseSyllabus['courseinfo']['workload']['list']['DiplomeHours']['value'] ?? null,
                        $courseSyllabus['courseinfo']['credits']['credits'] ?? null,
                        $courseSyllabus['courseinfo']['credits']['ects'] ?? null,
                ]]);


                $this->info("\nEvaluation Components:\n");

                }

                $evaluation['components'] = collect($evaluation['components'])->map(function($component){
                    if($component['category_type'] == ''){
                        if($component['category_name'] == 'Participation'){
                            $component['category_type'] = 'attendance';
                        }
                    }
                    return $component;
                });

                if(false){
                    $this->table([
                        'Component Name',
                        'Category Type',
                        'Category Name',
                        'Weight',
                    ],
                    collect($evaluation['components'])->map(function($component){
                        return [
                            $component['component_name'],
                            $component['category_type'],
                            $component['category_name'],
                            $component['weight'],
                        ];
                    })->toArray());


                    // $this->info("\nUPDATING EVALUATION COMPONENTS:\n");

                }
                $evalCompMap = [
                    'assignmentproject' => 'assignment',
                    'attendance' => 'attendance',
                    'exam' => 'exam',
                    'finalexam' => 'final',
                    'lab' => 'lab',
                    'midtermexam' => 'midterm',
                    // 'modulegrade' => 'modulegrade',
                    'other' => 'other',
                    'seminarsaggregated' => 'seminars',
                ];

                // Count each evaluation component
                $evalCompCount = collect($evaluation['components'])->map(function($component) use ($evalCompMap) {
                    return $evalCompMap[$component['category_type']];
                })->countBy();

                // check if same component has different percentages, if so, skip
                try{
                    $evalCompPercentage = collect($evaluation['components'])->groupBy('category_type')->map(function($components){
                        if($components->pluck('weight')->unique()->count() > 1){
                            throw new \Exception("Multiple evaluation components found for course code: {$courseSyllabus['courseinfo']['refcode']}");
                        }
                        return $components->pluck('weight')->unique();
                    });
                }
                catch(\Exception $e){
                    // dd($evaluation['components']);
                    $this->error($e->getMessage());
                    $this->error("Failed to parse evaluation components for course code: {$courseSyllabus['courseinfo']['refcode']}");
                    // return;
                }


                // if($evalCompPercentage->count() > 1){
                //     $this->error("Multiple evaluation components found for course code: {$courseSyllabus['courseinfo']['refcode']}");
                //     return;
                // }

                \DB::table('courses')
                    ->where('semester_id', 15)
                    ->where('code', $courseSyllabus['courseinfo']['refcode'])
                    ->update([
                        'assignment_count' => $evalCompCount['assignmentproject'] ?? 0,
                        'attendance_count' => $evalCompCount['attendance'] ?? 0,
                        'quiz_count' => $evalCompCount['exam'] ?? 0,
                        'final_count' => $evalCompCount['finalexam'] ?? 0,
                        'lab_count' => $evalCompCount['lab'] ?? 0,
                        'midterm_count' => $evalCompCount['midtermexam'] ?? 0,
                        'other_count' => $evalCompCount['other'] ?? 0,
                        'seminars_count' => $evalCompCount['seminarsaggregated'] ?? 0,


                        'assignment_percent' => isset($evalCompPercentage['assignmentproject']) ? $evalCompPercentage['assignmentproject'][0] : 0,
                        'attendance_percent' => isset($evalCompPercentage['attendance']) ? $evalCompPercentage['attendance'][0] : 0,
                        'quiz_percent' => isset($evalCompPercentage['exam']) ? $evalCompPercentage['exam'][0] : 0,
                        'final_percent' => isset($evalCompPercentage['finalexam']) ? $evalCompPercentage['finalexam'][0] : 0,
                        'lab_percent' => isset($evalCompPercentage['lab']) ? $evalCompPercentage['lab'][0] : 0,
                        'midterm_percent' => isset($evalCompPercentage['midtermexam']) ? $evalCompPercentage['midtermexam'][0] : 0,
                        'other_percent' => $evalCompPercentage['other'][0] ?? 0,
                        'seminars_percent' => $evalCompPercentage['seminarsaggregated'][0] ?? 0,
                    ]);
                
                if(false){
                        $this->info("\nLecturers:\n");
        
                        $this->table([
                            'Lecturer',
                        ], 
        
                        collect($courseSyllabus['courseinfo']['lecturers'])->map(function($lecturer){
                            return array_map(function($lec){
                                return $lec['email'];
                            }, $lecturer);
                        })->unique());
                    
                }

                if($this->showSyllabus || true){
                    // $this->info("\nSyllabus:\n");

                    // array:12 [ // app/Console/Commands/ExtractAllCourseSyllabi.php:168
                    //     0 => "basicconcepts"
                    //     1 => "courseauditor"
                    //     2 => "courseoutline"
                    //     3 => "courseliterature"
                    //     4 => "courseobjectives"
                    //     5 => "learningoutcomes"
                    //     6 => "coursedescription"
                    //     7 => "courseprerequisites"
                    //     8 => "attendancerequirement"
                    //     9 => "laboratorydescription"
                    //     10 => "evaluationcomponents"
                    //     11 => "coursecodeethics"
                    //   ]

                    $COURSE = \App\Models\Course::firstWhere([
                        'code' => $courseSyllabus['courseinfo']['refcode'],
                        'semester_id' => 15,
                    ]);

                    if($COURSE == null){
                        $this->error("Course not found: {$courseSyllabus['courseinfo']['refcode']}");
                        return;
                    }

                    if($COURSE->syllabuses()->count() > 0){
                        $this->error("Course already has a syllabus: {$courseSyllabus['courseinfo']['refcode']}");
                        return;
                    }

                    $this->info("Updating syllabus for course: {$courseSyllabus['courseinfo']['refcode']}\n");

                    ////////
                    $_syllabus = $courseSyllabus['courseinfo']['syllabus'];

            
                    if($_syllabus['basicconcepts']['type'] == 'list'){
                        $basicConcepts = collect($_syllabus['basicconcepts']['value'])->join('\n');
                    }
                    else{
                        $basicConcepts = $_syllabus['basicconcepts']['value'];
                    }

                    $basicConcepts = (new OpenAIService)->chat([
                        ['role' => 'system', 'content' => "Please remove the HTML entities from the text and make it appropriate for a word document. Do not modify the content."],
                        ['role' => 'user', 'content' => $basicConcepts],
                    ]);

                    $courseAuditor = $_syllabus['courseauditor'];

                    $courseOutline = $_syllabus['courseoutline']['value'];

                    $courseLiterature = collect($_syllabus['courseliterature']['value']['textbook']['childs'])->map(function($textbook, $index){
                        return [
                            'textbook' => $textbook['title'],
                            'order' => $index,
                        ];
                    });

                    $courseRecommendedLiterature = collect($_syllabus['courseliterature']['value']['additional']['childs'])->map(function($textbook, $index){
                        return [
                            'textbook' => $textbook['title'],
                            'order' => $index,
                        ];
                    });

                    if($_syllabus['courseobjectives']['type'] == 'list'){
                        $courseObjectives = collect($_syllabus['courseobjectives']['value']['childs'])->join('\n');
                    }
                    else{
                        $courseObjectives = $_syllabus['courseobjectives']['value'];
                    }

                    $courseObjectives = (new \App\Services\OpenAIService())->chat([
                        ['role' => 'system', 'content' => "Please remove the HTML entities from the text and make it appropriate for a word document. Do not modify the content."],
                        ['role' => 'user', 'content' => $courseObjectives],
                    ]);



                    if($_syllabus['learningoutcomes']['type'] == 'list'){
                        $learningOutcomes = collect($_syllabus['learningoutcomes']['value'])->map(function($outcome, $index){
                            return [
                                'order' => $index,
                                'outcome' => $outcome,
                            ];
                        });
                    }
                    else{
                        $learningOutcomes = [
                            [
                                'order' => 1,
                                'outcome' => $_syllabus['learningoutcomes']['value'],
                            ]
                        ];
                    }

                    $learningOutcomes = collect($learningOutcomes)->map(function($outcome, $index){
                        return [
                            'order' => $index,
                            'outcome' => $outcome['outcome'],
                            // (new \App\Services\OpenAIService())->chat([
                            //     ['role' => 'system', 'content' => "Please remove the HTML entities from the text and make it appropriate for a word document. Remove any numbers, or bullets in the beginning of the sentences."],
                            //     ['role' => 'user', 'content' => $outcome['outcome']],
                            // ]),
                        ];
                    });

                    // dd($learningOutcomes);

                    
                    if($_syllabus['coursedescription']['type'] == 'list'){
                        $courseDescription = collect($_syllabus['coursedescription']['value']['childs'])->join('\n');
                    }
                    else{
                        $courseDescription = $_syllabus['coursedescription']['value'];
                    }

                    $courseDescription = (new \App\Services\OpenAIService())->chat([
                        ['role' => 'system', 'content' => "Please remove the HTML entities from the text and make it appropriate for a word document. Do not modify the content."],
                        ['role' => 'user', 'content' => $courseDescription],
                    ]);
                    
                    $coursePrerequisites = $_syllabus['courseprerequisites'];
                    $attendanceRequirement = $_syllabus['attendancerequirement'];
                    $laboratoryDescription = $_syllabus['laboratorydescription'];
                    $evaluationComponents = $_syllabus['evaluationcomponents'];
                    $courseCodeEthics = $_syllabus['coursecodeethics'];
                    // $lecturerNotes = $_syllabus['lecturernotes'];

                    /////
                    $textbooks = $courseLiterature;
                    $otherTextbookFields = ["course_id" => $COURSE->id, "semester_id" => 15];
                    $textbookData = [];
            
                    if ($textbooks) {
                        foreach ($textbooks as $key => $textbook) {
                            $textbookData[] = array_merge($textbook, $otherTextbookFields);
                        }
                    }
            
                    $references = $courseRecommendedLiterature;
                    $otherReferenceFields = ["course_id" => $COURSE->id, "semester_id" => 15];
                    $referenceData = [];
            
                    if ($references) {
                        foreach ($references as $key => $reference) {
                            $referenceData[] = array_merge($reference, $otherReferenceFields);
                        }
                    }
            
                    $outcomesAlb = $learningOutcomes;
                    $otherOutcomeAlbFields = ["syllabus_id" => $COURSE->syllabusAlb ? $COURSE->syllabusAlb->id : null];
                    $outcomesAlbData = [];
            
                    if ($outcomesAlb) {
                        foreach ($outcomesAlb as $key => $outcome) {
                            $outcomesAlbData[] = array_merge($outcome, $otherOutcomeAlbFields);
                        }
                    }
            
                    $outcomesEn = $learningOutcomes;
                    $otherOutcomeEnFields = ["syllabus_id" => $COURSE->syllabusEn ? $COURSE->syllabusEn->id : null];
                    $outcomesEnData = [];
            
                    if ($outcomesEn) {
                        foreach ($outcomesEn as $key => $outcome) {
                            $outcomesEnData[] = array_merge($outcome, $otherOutcomeEnFields);
                        }
                    }
            
                    // $outlinesAlb = $courseOutline;
                    // foreach ($outlinesAlb as $outlineAlb) {
                    //     $outline = $COURSE->syllabusAlb?->outlines->where('id', $outlineAlb['id'])->first();
                    //     if ($outline) {
                    //         $outline->update([
                    //             'text' => $outlineAlb['text']
                    //         ]);
                    //     }
                    // }
            
                    // $outlinesEn = $courseOutline;
                    // foreach ($outlinesEn as $outlineEn) {
                    //     $outline = $COURSE->syllabusEn?->outlines->where('id', $outlineEn['id'])->first();
                    //     if ($outline) {
                    //         $outline->update([
                    //             'text' => $outlineEn['text']
                    //         ]);
                    //     }
                    // }
            
                    //update or create syllabus Albanian data
                    $courseDescAlb = (new OpenAIService)->translate($courseDescription, 'Albanian');
                    $courseObjectivesAlb = (new OpenAIService)->translate($courseObjectives, 'Albanian');
                    $coreConceptsAlb = (new OpenAIService)->translate($basicConcepts, 'Albanian');
                    // $lecturerNotesAlb = $additionalNotes;

                    $otherSyllabusAlbFields = [
                        'id' =>  $COURSE->syllabusAlb ? $COURSE->syllabusAlb->id : null,
                        "semester_id" => 15,
                        "course_id" => $COURSE->id,
                        "lang_id" => 1,
                        "is_locked" => false,
                    ];
            
                    $syllabusAlbData = [];
                    $syllabusAlbData[] = array_merge(
                        $otherSyllabusAlbFields,
                        ['course_desc' => $courseDescAlb],
                        ['course_objective' => $courseObjectivesAlb],
                        ['basic_concepts' => $coreConceptsAlb],
                        // $lecturerNotesAlb,
                    );

                    // dd($syllabusAlbData);
            
                    $COURSE->syllabusAlb()->updateOrCreate(\Arr::only($syllabusAlbData[0], 'id'), $syllabusAlbData[0]);
            
            
                    //update or create syllabus English data
                    $courseDescEn = $courseDescription;
                    $courseObjectivesEn = $courseObjectives;
                    $coreConceptsEn = $basicConcepts;
                    // $lecturerNotesEn = $additionalNotes;
                    $otherSyllabusEnFields = [
                        'id' => $COURSE->syllabusEn ? $COURSE->syllabusEn->id : null,
                        "semester_id" => 15,
                        "course_id" => $COURSE->id,
                        "lang_id" => 2,
                        "is_locked" => false,
                    ];
            
                    $syllabusEnData = [];
                    $syllabusEnData[] = array_merge(
                        $otherSyllabusEnFields,
                        ['course_desc' => $courseDescEn],
                        ['course_objective' => $courseObjectivesEn],
                        ['basic_concepts' => $coreConceptsEn],
                        // $lecturerNotesEn,
                    );
            
                    $COURSE->syllabusEn()->updateOrCreate(\Arr::only($syllabusEnData[0], 'id'), $syllabusEnData[0]);
            
                    $COURSE->refresh();

                    $this->updateRelationship($COURSE, $textbookData, 'textbooks');
                    $this->updateRelationship($COURSE, $referenceData, 'references');

                    // dd($courseOutline);
                    $outlinesAlb = collect($courseOutline)->map(function ($outline) use ($COURSE) {
                        // print_r($outline);
                        // print("\n");
                        $outlineId = \DB::table('syllabus_outlines')->insert([
                            'id' => \Str::uuid(),
                            'syllabus_id' => $COURSE->syllabusAlb->id,
                            'text' => (new OpenAIService)->translate($outline['title'], 'Albanian'),
                            'order' => $outline['week'],
                        ]);
                        return ['id' => $outlineId];
                    });

                    $outlinesEn = collect($courseOutline)->map(function ($outline) use ($COURSE) {
                        $outlineId = \DB::table('syllabus_outlines')->insert([
                            'id' => \Str::uuid(),
                            'syllabus_id' => $COURSE->syllabusEn->id,
                            'text' => (new OpenAIService)->translate($outline['title'], 'English'),
                            'order' => $outline['week'],
                        ]);
                        return ['id' => $outlineId];
                    });
                    

                    $outcomesAlb = collect($outcomesAlb)->map(function ($outcome) use ($COURSE) {
                        $outlineId = \DB::table('syllabus_outcomes')->insert([
                            'id' => \Str::uuid(),
                            'syllabus_id' => $COURSE->syllabusAlb->id,
                            'text' => (new OpenAIService)->translate($outcome['outcome'], 'Albanian'),
                            'order' => $outcome['order'] + 1,
                        ]);
                        return ['id' => $outlineId];
                    });

                    $outcomesEn = collect($outcomesEn)->map(function ($outcome) use ($COURSE) {
                        $outlineId = \DB::table('syllabus_outcomes')->insert([
                            'id' => \Str::uuid(),
                            'syllabus_id' => $COURSE->syllabusEn->id,
                            'text' => $outcome['outcome'],
                            'order' => $outcome['order'] + 1,
                        ]);
                        return ['id' => $outlineId];
                    });



                    return;

                    ////////
                    if(false) {

                        $_syllabus = $courseSyllabus['courseinfo']['syllabus'];
    
                        $basicConcepts = $_syllabus['basicconcepts'];
                        $courseAuditor = $_syllabus['courseauditor'];
                        $courseOutline = $_syllabus['courseoutline'];
                        $courseLiterature = $_syllabus['courseliterature'];
                        $courseObjectives = $_syllabus['courseobjectives'];
                        $learningOutcomes = $_syllabus['learningoutcomes'];
                        $courseDescription = $_syllabus['coursedescription'];
                        $coursePrerequisites = $_syllabus['courseprerequisites'];
                        $attendanceRequirement = $_syllabus['attendancerequirement'];
                        $laboratoryDescription = $_syllabus['laboratorydescription'];
                        $evaluationComponents = $_syllabus['evaluationcomponents'];
                        $courseCodeEthics = $_syllabus['coursecodeethics'];
    
                        if(count($basicConcepts['value']) > 1)  {
                            $basicConcepts['value'][0] = collect($basicConcepts['value'])->join('\n');
                        }
    
                        $courseSyllabusData = [
                            [
                                'Basic Concepts',
                                null,
                                isset($basicConcepts['value'][0]) ? $basicConcepts['value'][0] : null,
                            ],
                            [
                                'Course Auditor',
                                null,
                                isset($courseAuditor['value'][0]['title']) ? $courseAuditor['value'][0]['title'] : null,
                            ],
    
                            ...collect($courseOutline['value'])->map(function($outline){
                                return [
                                    'Course Outline',
                                    'Week ' . $outline['week'],
                                    isset($outline['title']) ? $outline['title'] : null,
                                ];
                            })->toArray(),
    
                            ...collect($courseLiterature['list'])->map(function($literature, $index){
                                return [
                                    'Course Literature',
                                    'Order ' . $index,
                                    $literature ?? null,
                                ];
                            })->toArray(),
    
                            [
                                'Course Objectives',
                                null,
                                isset($courseObjectives['value']) ? $courseObjectives['value'] : null,
                            ],
    
                            ...collect($learningOutcomes['value'])->map(function($outcome, $index){
                                return [
                                    'Learning Outcomes',
                                    'Order ' . $index,
                                    $outcome ?? null,
                                ];
                            })->toArray(),
    
                            [
                                'Course Description',
                                null,
                                isset($courseDescription['value']) ? $courseDescription['value'] : null,
                            ],
    
                            [
                                'Course Prerequisites',
                                null,
                                isset($coursePrerequisites['value']) ? $coursePrerequisites['value'] : null,
                            ],
    
                            [
                                'Code of Ethics',
                                null,
                                isset($courseCodeEthics['value']) ? $courseCodeEthics['value'] : null,
                            ],
                        ];
                        $this->table([
                            'Type',
                            'Order',
                            'Content',
                        ],
                        $courseSyllabusData); // collect($_syllabus)->map(function($syllabus){
                        //     return [
                        //         $syllabus['type'],
                        //         $syllabus['order'],
                        //         $syllabus['content'],
                        //     ];
                        // })->toArray());
                    }
                }
            }
        }
        return Command::SUCCESS;
    }


    private function updateRelationship($model, $data, string $relationshipName)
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
