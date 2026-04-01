<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ImportRegistrationsFromExcel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:registrations-from-excel {--folder= : Excel file folder path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import registrations from Excel files';




    protected $studyProgramMap = [
        "Stomatologji" => 2,
        "Bachelor ne Tenik Dentar (Anglisht)" => 14,
        "Bachelor ne Tenik Dentar (Shqip)" => 13,
        "Farmaci (anglisht)" => 3,
        "Mjekësi (anglisht)" => 1,
        "" => 0,

        'Infermieri me profil "Infermieristikë në Kirurgji" në gjuhën shqipe' => 33,
        "Nanoteknologji" => 36,
        "Shkenca Kompjuterike" => 38,
        "Menaxhim Spitalor" => 35,

        "Fizioterapi  ( Anglisht)" => 18,
        'Fizioterapi (anglisht)' => 18,
        "Infermieri (Anglisht)" => 20,
        'Infermieri (anglisht)' => 20,
        "Teknik Imazherie  (Anglisht)" => 22,
        "Teknik Laboratori (Anglisht)" => 24,
        "Infermieri  (Shqip)" => 19,
        "Siguri Kibernetike" => 4,
        "Bioteknologji" => 11,
        "Biznes dhe Teknologji" => 8,
        "Ekonomiks dhe Data Science" => 10,
        "Inxhinieri Biomjekesore" => 12,
        "Inxhinieri Software" => 6,
        "Shkenca Kompjuterike dhe Inteligjence Artificiale" => 5,
        "Siguri Kibernetike" => 4,
        "Bioteknologji" => 11,
        "Biznes dhe Teknologji" => 8,
        "Inxhinieri Biomjekesore " => 12,
        "Inxhinieri Software" => 6,
        "Shkenca Kompjuterike dhe IA" => 5,
        "Stomatologji" => 2,
        "Teknik Dentar Anglisht" => 14,
        "Teknik Dentar Shqip" => 13,

        "Farmaci" => 3,
        "Fizioterapi -Anglisht" => 17,
        "Infermieri-Anglisht" => 20,
        "Infermieri -Shqip " => 19,
        "Teknik Imazherie-Anglisht " => 22,
        "Teknik Laboratori-Anglisht  " => 24,

        'Bioteknologji' => 11,
        'Biznes dhe Teknologji' => 8,
        'Fizioterapi  ( Anglisht)' => 17,
        'Infermieri me profil "Infermieristikë në Kirurgji" në gjuhën shqipe' => 33,
        'Inxhinieri Software' => 6,
        'Master i Shkencave në Menaxhim Spitalor' => 35,
        'Master i Shkencave në Nanoteknologji' => 36,
        'Master i Shkencave në Shkenca Kompjuterike me profil "Inteligjencë Artificiale dhe Analizë të Dhënash"' => 38,
        'Mjekësi' => 1,
        'Shkenca Kompjuterike dhe IA' => 5,
        'Stomatologji' => 2,
        'Teknik Dentar (shqip)' => 13,
        'Teknik Imazherie (anglisht)' => 22,
        'Teknik Laboratori (anglisht)' => 24,
        'Ekonomiks dhe Shkencë të Dhënash' => 10,
        'Inxhinieri Biomjekësore' => 12,

    ];
    
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $folderPath = $this->option('folder');

        $files = glob($folderPath . '/*.xlsx');

        $studentData = [];

        $count = 0;
        foreach ($files as $file) {
            $this->info("Processing: {$file}");

            $spreadsheet = IOFactory::load($file);

            foreach($spreadsheet->getSheetNames() as $sheetName){
                $sheet = $spreadsheet->getSheetByName($sheetName);
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                $startRow = 2;
                $endRow = $highestRow;

                $startCol = Coordinate::columnIndexFromString('A');
                $endCol = Coordinate::columnIndexFromString($highestColumn);


                $valueMap = [
                    'Programi' => 'study_program',
                    'Emër' => 'first_name',
                    'Emri' => 'first_name',
                    'Atësia' => 'father_name',
                    'Atësi' => 'father_name',
                    'Mbiemër' => 'last_name',
                    'Datëlindja' => 'birth_date',
                    'Gjinia' => 'gender',
                    'Gjendja civile' => 'marital_status',
                    'Vendlindja Qyteti/ fshati, bashkia/komuna, rrethi' => 'birthplace_city',
                    // 'Vendlindja' => 'birthplace_city',
                    'Shtetësia' => 'citizenship',
                    'Data dhe numri i Çertifikatës së mbrojtjes së gjuhës shqipe (për studentët e huaj)' => 'personal_id',
                    'Adresa e vendbanimit në RSH' => 'address',
                    'Adresa' => 'address',
                    'Telefon' => 'phone',
                    'E-mail' => 'email',
                    'Gjuha e huaj e mbrojtur (testimi, niveli i gjuhës së huaj të mbrojtur për studentët që ndjekin studime në një program studimi të miratuar në gjuhë të huaj' => 'foreign_language',
                    'Emri i shkollës së mesme ku ka kryer studimet parauniversitare (për te gjithë studentët)' => 'high_school',
                    'Emri i shkollës së mesme ' => 'high_school',
                    'ID e matures shteterore/ Nr. I regjistrit të veçantë' => 'high_school_matricula',
                    'Lloji I dokumentit të Identifikimit' => 'id_document_type',
                    'Numri personal' => 'id_personal_number',
                    'Data e regjistrimit' => 'reg_date',
                    'Lloji i regjistrimit' => 'reg_type',
                    'Mesatarja sipas VKM-se' => 'high_school_average',
                    'Viti I mbarimit te gjimnazit' => 'high_school_year',
                    'Perqindja e Bursës' => 'scholarship_percent',
                    'Lloji I bursës' => 'scholarship_type',
                    'Tarifa vjetore e programit' => 'program_fee',
                    'currency' => 'currency',
                    'Tarifa vjetore e studentit' => 'student_fee',
                    'profesioni I babait' => 'father_profession',
                    'nr.tel babait' => 'father_phone',
                    'memesia' => 'mother_name',
                    'profesioni I mamit' => 'mother_profession',
                    'nr.tel mamit' => 'mother_phone',
                    'WBU ID' => 'number',
                    "Student ID" => "number",
                    'Kodi I Finances' => 'ext_erp_id',
                ];

                $columnMap= [];

                for($indexCol = $startCol; $indexCol <= $endCol; $indexCol++){
                    $header = $sheet->getCellByColumnAndRow($indexCol, 1)->getValue();
                    if(isset($valueMap[$header])){
                        // $valueMap[$header]  = $header;
                        $column = Coordinate::stringFromColumnIndex($indexCol);
                        $columnMap[$valueMap[$header]] = $column;
                    }
                }

                for ($row = $startRow; $row <= $endRow; $row++) {

                    $_studentData = [];
                    foreach($columnMap as $key => $column){

                        $_studentData[$key] = trim($sheet->getCell("{$column}$row")->getValue());
                    }
                    $studentData[] = $_studentData;
                }
            }
        }
        

        // handle study program
        // handle scholarship type (lowercase, then search eksel or inst)
        // dd(collect($studentData)->pluck('program_fee')->unique()->toArray()); //->pluck('marital_status')->unique()->toArray());

        collect($studentData)
        ->filter(function ($studentData) {
            return \Str::startsWith($studentData['number'], 'WBU');
        })
        ->each(function ($studentData) {

            $birthplaceCountry = 3;

            if(isset($studentData['birthplace_city']) && strlen($studentData['birthplace_city']) == 3){
                $birthplaceCountry = \App\Models\Country::where('iso_code', $studentData['birthplace_city'][0] . $studentData['birthplace_city'][1])->first()->id;
            }

            // $studyProgramId = $this->studyProgramMap[$studentData['study_program']];

            // $studyProgram = \App\Models\StudyProgram::find($studyProgramId);

            // $programFee = $studentData['program_fee'] ?? null;
            

            // if($programFee === '' || $programFee === null){
            //     $programFee = $studyProgram->fee->fee;
            // }

            // $_scholarshipPercent = $studentData['scholarship_percent'] ?? 0;
            // $scholarshipPercent = ((float)str_replace("%", "", $_scholarshipPercent)) * 100;

            $studentExists = \App\Models\Student::firstWhere('number', $studentData['number']);

            if($studentExists){
                $studentMail = $studentExists->email ?? $studentData['email'];
            }
            else{
                $studentMail = $studentData['email'];
            }

            if(!isset($studentData['first_name']) || !isset($studentData['last_name'])){
                return;
            }
            $newStudentData = [
                'number' => $studentData['number'],
                'first_name' => $studentData['first_name'],
                'last_name' => $studentData['last_name'],
                'birthdate' => \Carbon\Carbon::parse($studentData['birth_date'])->format('Y-m-d'),
                'gender' => $studentData['gender'] == 'F' ? 0 : 1,
                'marital_status' => $studentData['marital_status'],
                // 'birthplace_city' => $studentData['birthplace_city'] ?? null,
                'citizenship' => $studentData['citizenship'] === 'Kosovare' ? 129 : 3,
                'birthplace_country_id' => $birthplaceCountry,
                'personal_id' => $studentData['personal_id'],
                'address' => $studentData['address'],
                'phone' => $studentData['phone'],
                'email' => $studentMail,
                'marital_status' => false, //$studentData['marital_status'],
                // 'foreign_language' => $studentData['foreign_language'],
                // 'high_school' => $studentData['high_school'],
                // 'high_school_matricula' => $studentData['high_school_matricula'],
                'id_document_type' => $studentData['id_document_type'] === 'ID' ? 'id' : 'passport',
                'id_personal_number' => $studentData['id_personal_number'],
                'reg_date' => \Carbon\Carbon::parse($studentData['reg_date'])->format('Y-m-d'),
                // 'reg_type' => $studentData['reg_type'],
                // 'high_school_average' => $studentData['high_school_average'],
                // 'high_school_year' => $studentData['high_school_year'],
                // 'scholarship_percent' => $scholarshipPercent ,
                // 'scholarship_type' => strpos($studentData['scholarship_type'], 'ekse') !== false ? 1 : (strpos($studentData['scholarship_type'], 'inst') !== false ? 2 : null),
                // 'program_fee' => $programFee,
                // 'currency' => $studentData['currency'],
                // 'student_fee' => $studentData['student_fee'],
                // 'father_profession' => $studentData['father_profession'],
                // 'father_phone' => $studentData['father_phone'],
                'father_name' => $studentData['father_name'],
                // 'mother_name' => $studentData['mother_name'],
                // 'mother_profession' => $studentData['mother_profession'],
                // 'mother_phone' => $studentData['mother_phone'],
                // 'discount_percent' => 0,
                // 'ext_erp_id' => $studentData['ext_erp_id'] ?? null,
                // 'scholarship_amount' => (float)$studentData['program_fee'] * (1 - ($scholarshipPercent / 100)),
                // 'study_program_id' => $studyProgram->id,
                // 'is_alumni' => false,
                // 'status' => 'ongoing',
            ];
            // if($programFee === null) {
                // dd($newStudentData);
            // }

            $this->info("Processing student " . $studentData['number']);

            $student = \App\Models\Student::updateOrCreate([
                'number' => $studentData['number'],
                // 'first_name' => $studentData['first_name'],
                // 'last_name' => $studentData['last_name'],
            ], $newStudentData);

            // if($studentData['foreign_language']){
            //     $student->languageInfo()->create([
            //         'level' => explode(' ', $studentData['foreign_language'])[1],
            //         'language_id' => 2,
            //         'exam_type' => explode(' ', $studentData['foreign_language'])[0],
            //     ]);
            // }

            if($studentData['high_school']){
                $student->highSchool()->create([
                    'education_type' => 'high school',
                    'school_type' => 'public',
                    'school_name' => $studentData['high_school'],
                    'average' => $studentData['high_school_average'] == '' ? null : $studentData['high_school_average'],
                    'average_vkm' => $studentData['high_school_average'] == '' ? null : $studentData['high_school_average'],
                    'graduation_date' => "{$studentData['high_school_year']}-08-01",
                    'matricula' => $studentData['high_school_matricula'] ?? null,
                    'school_country_id' => 3,
                ]);
            }

            // $randpass = \Hash::make(\Str::random(12));
            // $student->user()->create([
            //     'email' => $student->email,
            //     'password' => $randpass,
            //     'person_id' => $student->id,
            //     'person_type' => 'App\Models\Student',
            //     'last_login' => \Carbon\Carbon::now(),
            //     'notified_email' => true,
            // ]);
        });

        return Command::SUCCESS;
    }
}
