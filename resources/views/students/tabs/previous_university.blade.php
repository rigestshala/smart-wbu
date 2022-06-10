<x-card title="Previous University">
    <x-students-inputs::text-input label="University Name" key="university[school_name]"
                                   :value="optional($student->previousUniversity)->school_name"></x-students-inputs::text-input>

    <x-students-inputs::text-input label="City" key="university[school_city]"
                                   :value="optional($student->previousUniversity)->school_city"></x-students-inputs::text-input>
    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-students-inputs::select-input label="Country" key="university[school_country_id]"
                                     :value="optional($student->previousUniversity)->school_country_id"
                                     :options="$countryOptions"
                                     placeholder="Select country"></x-students-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Graduation Date</div>
        <div class="flex-1 flex flex-col md:flex-row">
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
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="university[graduation_date]"
                           class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300"
                           placeholder="Select date" value="{{ old('university.graduation_date') ?: optional($student->previousUniversity)->graduation_date }}">
                </div>
                @if($errors->has('university.graduation_date'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('university.graduation_date')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-students-inputs::text-input label="Matriculation Number" key="university[matriculation_no]"
                                   :value="optional($student->previousUniversity)->matriculation_no"></x-students-inputs::text-input>
    <x-students-inputs::text-input label="Diploma No." key="university[diploma_no]"
                                   :value="optional($student->previousUniversity)->diploma_no"></x-students-inputs::text-input>
    <x-students-inputs::text-input type="number" min="0" step="any" label="Average" key="university[average]"
                                   :value="optional($student->previousUniversity)->average"></x-students-inputs::text-input>
    @php
        $languageOptions = $studentLanguages->map( fn($c) => ['key' => $c->slang_id, 'label' => $c->slang_name ]);
    @endphp
    <x-students-inputs::select-input label="Language of Study" key="university[study_language_id]"
                                     :value="optional($student->previousUniversity)->study_language_id"
                                     :options="$languageOptions"
                                     placeholder="Select study language"></x-students-inputs::select-input>

</x-card>

