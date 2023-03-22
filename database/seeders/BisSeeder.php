<?php

namespace Database\Seeders;

use Illuminate\Filesystem\Filesystem;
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
        \App\Connectors\StudentDocumentConnector::run();
        \App\Connectors\StudentDocumentTypeConnector::run();
        \App\Connectors\FacultyConnector::run();
        \App\Connectors\DepartmentConnector::run();
        \App\Connectors\StudyProgramConnector::run();
        \App\Connectors\StudentConnector::run(1000);
        \App\Connectors\PersonnelConnector::run();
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

        $passHash = \Hash::make('password');
        \App\Models\User::withTrashed()->with('person')->orderBy('id')->each(function ($u) use ($passHash) {
            if ($u->person) $u->update(['email' => $u->person->email, 'password' => $passHash]);
        });

        \App\Connectors\AcademicYearConnector::run();

        //create three rows at fee_categories table
        $fee_categories_alb = ['shqiptar', 'turk', 'indonezian'];
        $fee_categories_en = ['albanian', 'turk', 'indonesian'];
        foreach($fee_categories_alb as $key => $category){
            $fee_category = new \App\Models\FeeCategory();
            $fee_category->name = $category;
            $fee_category->name_en = $fee_categories_en[$key];
            $fee_category->save();
        }
        \App\Connectors\UniversityFeeConnector::run();
        \App\Connectors\SemesterConnector::run(); 
        \App\Connectors\CourseConnector::run(500);
        \App\Connectors\StudentCourseConnector::run();
        \App\Connectors\StudentAdvisorConnector::run();
        \App\Connectors\StudentAdvisorDefinedConnector::run();
        \App\Connectors\SyllabusConnector::run();
        \App\Connectors\SyllabusOutlineConnector::run(3000);
        \App\Connectors\SyllabusOutcomeConnector::run();
        \App\Connectors\CourseTextbookConnector::run();
        \App\Connectors\CourseReferenceConnector::run(200);
        \App\Connectors\AdmissionApplicationConnector::run();
        \App\Connectors\StudentSemesterRegistrationConnector::run();
        \App\Connectors\StudentCourseRegistrationConnector::run();
        \App\Models\StudentCourseRegistration::where('add_drop_status', 'approved')->update(['add_drop_updated_by'=> 'advisor']);
        \App\Connectors\SemesterCourseRegistrationConnector::run();
        \App\Connectors\StudentCourseRegistrationMessageConnector::run();
        \App\Connectors\PersonnelCourseConnector::run();
        \App\Connectors\SemesterWeekConnector::run();
        \App\Connectors\AdmissionConnector::run(1000);
        \App\Connectors\BookLendingConnector::run();
        \App\Connectors\ExamSessionConnector::run();
        \App\Connectors\CourseExamSessionConnector::run();
        \App\Connectors\CourseExamConnector::run();
        \App\Connectors\StudentFinanceStatusConnector::run();
    


        \DB::connection('bis')->table('admission_form')->select('admission_form_id', 'interested_program_ids')->orderBy('admission_form_id')->each(function ($a) {
            $program_ids = \Str::of($a->interested_program_ids ?? '')->split('/,/')->filter();
            if (empty($program_ids)) return;

            $application = \App\Models\AdmissionApplication::find($a->admission_form_id);
            if (!$application) return;

            $application->studyPrograms()->attach($program_ids);
        });

        \DB::connection('bis')->table('personnel')
            ->select('personnel_id', 'personnel_secondary_email')
            ->whereNotNull('personnel_secondary_email')
            ->where('deletedflag', 0)
            ->orderBy('personnel_id')
            ->each(function ($p) {
                \App\Models\Personnel::find($p->personnel_id)->contact()
                    ->update(['personal_email' => $p->personnel_secondary_email]);
            });
    }
}
