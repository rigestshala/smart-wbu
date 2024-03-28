<x-card title="Registration Info">
        @php
            $activeStudyPrograms = \App\Models\StudyProgram::active()->orderBy('type')->get();

            // Define the IDs of study programs to exclude
            $excludedStudyProgramIds = [4, 15];
        
            // Filter out the excluded study programs
            $studyProgramsToShow = $activeStudyPrograms->filter(function ($sp) use ($excludedStudyProgramIds) {
                return !in_array($sp->id, $excludedStudyProgramIds);
            });

            $programOptions = $studyProgramsToShow->map( fn($p) => ['key' => $p->id, 'label' => $p->name ]);
   
        @endphp
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">Accepted Program</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white flex">
                        <span class="text-red-500 font-bold mr-2">*</span>
                        <div class="w-full">
                            <x-select
                                id="study_program_id"
                                name="study_program_id"
                                :options="$programOptions ?? []"
                                :value="$student->study_program_id"
                                disabled
                                class="cursor-not-allowed"
                            ></x-select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-students-inputs::text-input 
            label="Matriculation No." key="matriculation_number"
            :value="$student->matriculation_number">
        </x-students-inputs::text-input>

        @if (request()->routeIs('student.edit'))
        <x-students-inputs::text-input 
            label="Matriculation Register No." key="matriculation_register_no"
            :value="$student->matriculation_register_no">
        </x-students-inputs::text-input>
        @endif

        <div class="flex flex-col md:flex-row border-b border-gray-200 py-2 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Registration Date</div>
            <div class="flex flex-col md:flex-row w-3/4 ml-7 mr-3 mb-1">
                <span class="text-red-500 font-bold mr-2">*</span>
                <div class="w-full">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                           @svg('icons/calendar-icon', 'h-5 w-5 text-gray-500 _dark:text-gray-400')
                        </div>
                        <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="reg_date"
                               class="w-full bg-gradient-to-t from-cyan-50 to-blue-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300"
                               placeholder="Select date"
                               value="{{ (old('reg_date') ?: $student->reg_date) ?: (app()->environment('local') ? \Carbon\Carbon::now()->subHours(7) : \Carbon\Carbon::now()->addHours(2) ) }}">
                    </div>
                    @if($errors->has('reg_date'))
                        <small class="font-bold text-red-500">
                            {{$errors->first('reg_date')}}
                        </small>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 my-2.5 text-gray-600">Graduated From Beder?</div>
            <div class="flex-1 flex flex-col space-x-5 md:flex-row w-3/4 ml-7">
                <div class="flex items-center">
                    <input type="radio" value="true" @if(Route::currentRouteName() == 'student.create' ? $admission->graduated_from_beder : $student->graduated_from_beder) checked @endif name="graduated_from_beder" class="w-4 h-4 text-red-800 bg-gray-100 border-gray-300 focus:ring-red-700 _dark:focus:ring-blue-600 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                    <label for="graduated_from_beder" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                </div>
                <div class="flex items-center">
                    <input type="radio" value="false" @if(Route::currentRouteName() == 'student.create' ? !$admission->graduated_from_beder : !$student->graduated_from_beder) checked @endif name="graduated_from_beder" class="w-4 h-4 text-red-800 bg-gray-100 border-gray-300 focus:ring-red-700 _dark:focus:ring-blue-600 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                    <label for="graduated_from_beder" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
                </div>
                <div class="flex items-center">
                    @error('graduated_from_beder')
                        <small class="block font-bold text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <x-students-inputs::text-input 
            type="email" label="E-mail" key="email" disabled class="cursor-not-allowed"
            placeholder="Email"
            :value="$student->email">
        </x-students-inputs::text-input>

        <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 my-2.5 text-gray-600">Note from admission</div>
            <div class="flex-1 flex flex-col text-sm space-x-5 md:flex-row w-3/4 ml-4">
                {{ $student->note }}
            </div>
        </div>
</x-card>
