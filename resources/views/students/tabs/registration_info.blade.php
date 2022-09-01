<x-card title="Registration Info">
        @php
            $programOptions = $studyPrograms->map( fn($p) => ['key' => $p->id, 'label' => $p->name_en ]);
        @endphp
        {{-- <x-students-inputs::select-input 
            label="Accepted Program" key="study_program_id"
            :value="$student->study_program_id"
            :options="$programOptions"
            placeholder="Select program">
        </x-students-inputs::select-input> --}}

        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-bold mx-2 mt-3 text-gray-600">Accepted Program</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white flex flex-col">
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
        <x-students-inputs::text-input 
            label="Matricullation No." key="matricullation_number"
            :value="$student->matricullation_number">
        </x-students-inputs::text-input>

        <div class="flex flex-col md:flex-row border-b border-gray-200 py-2 my-1 px-2">
            <div class="w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Registration Date</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="w-full flex-1 mx-3">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500 _dark:text-gray-400" fill="currentColor"
                                 viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                      d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="reg_date"
                               class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                               placeholder="Select date" value="{{ (old('reg_date') ?: $student->reg_date)?: \Carbon\Carbon::now()  }}">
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
            <div class="w-1/4 font-bold h-6 mx-2 my-2.5 text-gray-600">Graduated From Beder?</div>
            <div class="flex-1 flex flex-col space-x-5 md:flex-row w-3/4 ml-4">
                <div class="flex items-center">
                    <input type="radio" value="true" @if($student->is_graduated_beder) checked @endif name="is_graduated_beder" class="w-4 h-4 text-red-800 bg-gray-100 border-gray-300 focus:ring-red-700 _dark:focus:ring-blue-600 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                    <label for="is_graduated_beder" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">Yes</label>
                </div>
                <div class="flex items-center">
                    <input type="radio" value="false" @if(!$student->is_graduated_beder) checked @endif name="is_graduated_beder" class="w-4 h-4 text-red-800 bg-gray-100 border-gray-300 focus:ring-red-700 _dark:focus:ring-blue-600 _dark:ring-offset-gray-800 focus:ring-2 _dark:bg-gray-700 _dark:border-gray-600">
                    <label for="is_graduated_beder" class="ml-2 text-sm font-medium text-gray-900 _dark:text-gray-300">No</label>
                </div>
                <div class="flex items-center">
                    @if($errors->has('is_graduated_beder'))
                        <small class="block font-bold text-red-500">
                            {{$errors->first('is_graduated_beder')}}
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <x-students-inputs::text-input 
            type="email" label="E-mail" key="email" disabled class="cursor-not-allowed"
            placeholder="Email"
            :value="$student->email">
        </x-students-inputs::text-input>

        <div class="flex flex-col md:flex-row items-center border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-bold h-6 mx-2 my-2.5 text-gray-600">Note from admission</div>
            <div class="flex-1 flex flex-col space-x-5 md:flex-row w-3/4 ml-4">
                {{ $student->note }}
            </div>
        </div>
</x-card>
