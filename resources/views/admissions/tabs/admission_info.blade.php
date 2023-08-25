<x-card title="Admission Info">
    @php
        // $studyProgramOptions = $studyPrograms->map( fn($p) => ['key' => $p->id, 'label' => $p->name ]);
        $activeStudyPrograms = \App\Models\StudyProgram::active()->orderBy('type')->get();

        // Define the IDs of study programs to exclude
        $excludedStudyProgramIds = [4, 15];
    
        // Filter out the excluded study programs
        $studyProgramsToShow = $activeStudyPrograms->filter(function ($sp) use ($excludedStudyProgramIds) {
            return !in_array($sp->id, $excludedStudyProgramIds);
        });

        $studyProgramOptions = $studyProgramsToShow->map( fn($p) => ['key' => $p->id, 'label' => $p->name ]);
    @endphp
    <x-admissions-inputs::select-input 
        label="Accepted Program" 
        key="study_program_id"
        :value="$application->study_program_id"
        :options="$studyProgramOptions"
        placeholder="Select program">
    </x-admissions-inputs::select-input>
    
    <div class="flex flex-col items-center md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 my-2 text-gray-600">Graduated From Beder?</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-6">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <input id="graduated_from_beder-1" type="radio" value="true" name="graduated_from_beder" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="graduated_from_beder-1" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Yes</label>
                    </div>
                    <div class="flex items-center">
                        <input checked id="graduated_from_beder-2" type="radio" value="false" name="graduated_from_beder" class="w-4 h-4 text-red-900 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="graduated_from_beder-2" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex"></div>

    <x-admissions-inputs::textarea-input 
        key="note"
        label="Note"
        :value="$application->note">
    </x-admissions-inputs::textarea-input>
</x-card>
