<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use \rigestshala\LaravelPdf\Facades\Pdf;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Models\AcademicYear;
use App\Models\Personnel;
use App\Models\PersonnelCourse;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command takes as first param "id" of academic year and as second optional param filename.
    If second param exists, it will generate a file with lecturer hours data for the given academic year,
    otherwise it will generate a table in console.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {


        $studentNumbers  = [
            '223070036',
            '223070026',
            '223070063',
            '223090036',
            '211020002',
            '221080047',
            '221080016',
            '211080013',
            '211080005',
            '211080009',
            '221080014',
            '211080010',
            '211080002',
            '211080008',
            '221080046',
            '221080002',
            '221080045',
            '221080007',
            '221080009',
            '211080006',
            '221080011',
            '223090029',
            '223090030',
            '223090014',
            '223090010',
            '223090015',
            '213090002',
            '213090007',
            '213090001',
            '213090011',
            '213090008',
            '213090009',
            '221010021',
            '211010020',
            '211010007',
            '211010008',
            '211010001',
            '211010011',
            '211010030',
            '211010010',
            '211010016',
            '211010047',
            '211010017',
            '221020009',
            '221020013',
            '221020008',
            '221020007',
            '221020012',
            '221020011',
            '211020003',
            '211080012',
            '211020011',
            '211020005',
            '223070028',
            '223070052',
            '223070030',
            '223070049',
            '223070055',
            '223070047',
            '223070031',
            '223070074',
            '223070051',
            '223070018',
            '223070034',
            '213070016',
            '213070037',
            '213070013',
            '213070003',
            '213070006',
            '213070008',
            '213070033',
            '213070041',
            '213070004',
            '213070029',
            '221010023',
            '221010008',
            '211010040',
            '211010026',
            '211010003',
            '223070089',
            '223070032',
            '223070039',
            '223070059',
            '223070078',
            '223070017',
            '213070027',
            '213070022',
            '213070049',
            '221030001',
            '221030012',
            '221030007',
            '221030010',
            '221030004',
            '211030004',
            '211030006',
            '211030001',
            '211030002',
            '211030005',
            '211030009'];
        
            $studentIds = [];
        
            foreach ($studentNumbers as $number) {
                $student = \App\Models\Student::where('number', $number)->first();
        
                $url = 'https://bis.beder.edu.al/transcript-info-json?code=12jkdfioay8199epdjdsnufvdoiafu8wehugbncoi91r0913uyr09jIDAKJSHFlksdfjias892u31j9eo2idisklhfo819uedqincohd&student_no=' . $student->number;
        
                $client = new Client();
                $response = $client->get($url);
                $jsonData = $response->getBody();
        
                $data = json_decode($jsonData, true);
        
                $targetYear = '2022-2023';
                $filteredSemesters = [];
        
                foreach ($data['transcript']['semesters'] as $semester) {
                    if ($semester['year'] === $targetYear) {
                        $filteredSemesters[] = $semester;
                    }
                }
                $registrationDate = $student->reg_date;
        
                $registrationDate = Carbon::parse($registrationDate);
                $currentDate = Carbon::now();
        
                $yearOfStudies = $currentDate->diffInYears($registrationDate) + 1;
        
                $fileName = strtolower($number. '_' . $student->fullname . '.pdf');
                $fileName = str_replace(' ', '_', $fileName);
        
                $mpdf = Pdf::loadView('print.student_affairs.student_progress_report', compact('data', 'filteredSemesters', 'student', 'yearOfStudies', 'fileName'));
        
        
                $path = storage_path("app\\test\\{$fileName}");
                $mpdf->save($path);
            }

        // $versionIds = \DB::table('curricula_definition_version_courses')
        //     ->select('course_definition_version_id')
        //     ->distinct('course_definition_version_id')
        //     ->pluck('course_definition_version_id')
        //     ->filter()
        //     ->toArray();

        //     foreach($versionIds as $vid)
        //     {
        //         $cdvcs = \App\Models\CurriculaDefinitionVersionCourse::where('course_definition_version_id', $vid)->get();
        //         $curriculums = [];
        //         foreach($cdvcs as $cdvc)
        //         {
        //             $curriculums[] = $cdvc->curriculum;
        //         }

        //         $studyProgramTypes = collect($curriculums)->map(fn($c) => $c->studyProgram?->type)->unique();
        //         $this->info($studyProgramTypes->join(', '));

        //         abort(501, '#error-1231232 Contact IT');
        //         if($studyProgramTypes->count() > 1) dd($cdvcs);
        //     }

        dd('done');

        return Command::SUCCESS;
    }
}
