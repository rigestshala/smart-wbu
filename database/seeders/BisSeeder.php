<?php

namespace Database\Seeders;

use App\Models\FeeCategory;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class BisSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \DB::unprepared(file_get_contents(database_path('dumps/admission_scholarship_types.sql')));

        \App\Connectors\UserConnector::run();
        \App\Connectors\LanguageConnector::run();
        \App\Connectors\PersonnelRoleConnector::run();
        \App\Connectors\PersonnelDocumentTypeConnector::run();
        \App\Connectors\PersonnelLanguageConnector::run();
        \App\Connectors\SchoolUnitConnector::run();
        \App\Connectors\CountryConnector::run();
        \App\Connectors\StudentLanguageConnector::run();
        \App\Connectors\StudentDocumentTypeConnector::run();
        \App\Connectors\FacultyConnector::run();
        \App\Connectors\DepartmentConnector::run();
        \App\Connectors\StudyProgramConnector::run();
        \App\Connectors\StudentConnector::run();
        \App\PersonnelConnector\PersonnelConnector::run();
        \App\Connectors\PersonnelAppointmentConnector::run();
        \App\Connectors\PersonnelContactConnector::run(); //TODO: check in details this connector bcs datas are not transfered correctly.
        \App\Connectors\PersonnelLanguageInfoConnector::run();
        \App\Connectors\PersonnelTrainingInfoConnector::run();
        \App\Connectors\PersonnelEducationInfoConnector::run();
        \App\Connectors\StudyProgramLanguageConnector::run();
        \App\Connectors\CourseDefinitionConnector::run();
        \App\Connectors\CourseDefinitionVersionConnector::run();
        \App\Connectors\CurriculaDefinitionVersionConnector::run();
        \App\Connectors\CurriculaDefinitionVersionCourseConnector::run();
        \App\Models\User::withTrashed()->with('person')->orderBy('id')->each(function ($u) {
            if ($u->person) $u->update(['email' => $u->person->email, 'password' => \Hash::make('password')]);
        });
            
        \App\Connectors\AcademicYearConnector::run();

        //create three rows at fee_categories table
        $fee_categories_alb = ['shqipëtar', 'turk', 'indonezian'];
        $fee_categories_en = ['albanian', 'turk', 'indonesian'];
        foreach($fee_categories_alb as $key => $category){
            $fee_category = new \App\Models\FeeCategory();
            $fee_category->name = $category;
            $fee_category->name_en = $fee_categories_en[$key];
            $fee_category->save();
        }
        \App\Connectors\UniversityFeeConnector::run();
        \App\Connectors\SemesterConnector::run(); 
        // creates a semster row with id 67
            $semester = new \App\Models\Semester();
            $semester->id = 67;
            $semester->year_id = 11;
            $semester->name = 'Pranverë';
            $semester->name_en = 'Spring';
            $semester->start_date = date(2023-03-21);
            $semester->end_date = date(2024-12-21);
            $semester->week_count = 16;
            $semester->type = 'normal';
            $semester->save();

        \App\Connectors\CourseConnector::run();
        \App\Connectors\StudentCourseConnector::run();
        \App\Connectors\StudentAdvisorConnector::run();
        \App\Connectors\StudentAdvisorDefinedConnector::run();
        \App\Connectors\CourseExamConnector::run();
        \App\Connectors\SyllabusConnector::run();
        \App\Connectors\SyllabusOutlineConnector::run();
        \App\Connectors\SyllabusOutcomeConnector::run();
        \App\Connectors\CourseTextbookConnector::run();
        \App\Connectors\CourseReferenceConnector::run();
        \App\Connectors\AdmissionApplicationConnector::run();
        \App\Connectors\StudentSemesterRegistrationConnector::run();
        \App\Connectors\StudentCourseRegistrationConnector::run();
        \App\Connectors\SemesterCourseRegistrationConnector::run();
        \App\Connectors\StudentCourseRegistrationMessageConnector::run();
        \App\Connectors\PersonnelCourseConnector::run();
        \App\Connectors\SemesterWeekConnector::run();
        \App\Connectors\AdmissionConnector::run();
        \App\Connectors\BookLendingConnector::run();


        \DB::connection('bis')->table('admission_form')->select('admission_form_id', 'interested_program_ids')->orderBy('admission_form_id')->each(function ($a) {
            $program_ids = \Str::of($a->interested_program_ids ?? '')->split('/,/')->filter();
            if (empty($program_ids)) return;

            $application = \App\Models\AdmissionApplication::find($a->admission_form_id);
            if (!$application) return;

            $application->studyPrograms()->attach($program_ids);
        });

        \App\Models\Student::removeAllFromSearch();
        \App\Models\Student::makeAllSearchable();

        (new \App\Models\Student)->searchableUsing()
            ->index( (new \App\Models\Student)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'study_program_id',
                    'program_type',
                    'status',
                    'reg_year',
                ],
                'sortableAttributes' => [
                    'first_name',
                    'last_name',
                    'reg_year',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "study_program_id:asc",
                    "status:asc",
                    "reg_year:asc"
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);


        \App\Models\Personnel::removeAllFromSearch();
        \App\Models\Personnel::makeAllSearchable();

        (new \App\Models\Personnel)->searchableUsing()
            ->index( (new \App\Models\Personnel)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'title',
                    'employment_type',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "employment_type:asc",
                ],
            ]);


        \App\Models\Admission::removeAllFromSearch();
        \App\Models\Admission::makeAllSearchable();

        (new \App\Models\Admission)->searchableUsing()
            ->index( (new \App\Models\Admission)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'study_program_id',
                    'program_type',
                    'status',
                    'academic_year',
                ],
                'sortableAttributes' => [
                    'first_name',
                    'last_name',
                    'academic_year',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "study_program_id:asc",
                    "status:asc",
                    "academic_year:asc"
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);




        \App\Models\AdmissionApplication::removeAllFromSearch();
        \App\Models\AdmissionApplication::makeAllSearchable();

        (new \App\Models\AdmissionApplication)->searchableUsing()
            ->index( (new \App\Models\AdmissionApplication)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'status',
                ],
                'sortableAttributes' => [
                    'name',
                    'surname',
                    'email',
                    'city',
                    'school',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "name:asc",
                    "surname:asc",
                    "email:asc",
                    "city:asc",
                    "school:asc",
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);

        \DB::connection('bis')->table('personnel')
            ->select('personnel_id', 'personnel_secondary_email')
            ->whereNotNull('personnel_secondary_email')
            ->orderBy('personnel_id')
            ->each(function ($p) {\App\Models\Personnel::find($p->personnel_id)->contact()
            ->update(['personal_email' => $p->personnel_secondary_email]);});
    }
}
