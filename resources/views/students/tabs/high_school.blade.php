<x-card title="High School">
    <x-students-inputs::text-input label="High School Name" key="high_school[school_name]"
                                   :value="optional($student->highSchool)->school_name"></x-students-inputs::text-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">High School Type</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex flex-col">
                    <div>
                        <fieldset class="mt-4">
                            <div class="space-y-4 sm:flex sm:items-center sm:space-y-0 sm:space-x-10">
                                @php
                                    $schoolType = old('high_school.school_type') !== null ? old('high_school.school_type') : optional($student->highSchool)->school_type;
                                @endphp

                                @foreach(App\Models\StudentPreviousEducation::$school_types as $key => $label)
                                    <div class="flex items-center">
                                        <input name="high_school[school_type]" type="radio"
                                               value="{{ $key }}"
                                               @if( $key == $schoolType )
                                                checked
                                               @endif
                                               class="focus:ring-red-700 h-4 w-4 text-red-800 border-gray-300">
                                        <label class="ml-3 block text-sm font-medium text-gray-700">{{ ucwords($label) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-students-inputs::text-input label="City" key="high_school[school_city]"
                                   :value="optional($student->highSchool)->school_city"></x-students-inputs::text-input>
    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-students-inputs::select-input label="Country" key="high_school[school_country_id]"
                                     :value="optional($student->highSchool)->school_country_id"
                                     :options="$countryOptions"
                                     placeholder="Select country"></x-students-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Graduation Date</div>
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
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="high_school[graduation_date]"
                           class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300"
                           placeholder="Select date" value="{{ old('high_school.graduation_date') ?: optional($student->highSchool)->graduation_date }}">
                </div>
                @if($errors->has('high_school.graduation_date'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('high_school.graduation_date')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-students-inputs::text-input label="ID No. of State Maturity" key="high_school[matriculation_no]"
                                   :value="optional($student->highSchool)->matriculation_no"></x-students-inputs::text-input>
    <x-students-inputs::text-input label="Diploma No." key="high_school[diploma_no]"
                                   :value="optional($student->highSchool)->diploma_no"></x-students-inputs::text-input>
    <x-students-inputs::text-input type="number" min="0" step="any" label="Average" key="high_school[average]"
                                   :value="optional($student->highSchool)->average"></x-students-inputs::text-input>
    <x-students-inputs::text-input type="number" min="0" step="any" label="Average (VKM)" key="high_school[average_vkm]"
                                   :value="optional($student->highSchool)->average_vkm"></x-students-inputs::text-input>
    @php
        $languageOptions = $studentLanguages->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-students-inputs::select-input label="Language of Study" key="high_school[study_language_id]"
                                     :value="optional($student->highSchool)->study_language_id"
                                     :options="$languageOptions"
                                     placeholder="Select study language"></x-students-inputs::select-input>

</x-card>
