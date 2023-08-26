<x-card title="Previous University">
    <x-students-inputs::text-input 
        label="University Name" key="university[school_name]"
        :value="optional($student->previousUniversity)->school_name">
    </x-students-inputs::text-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600 flex items-center my-3">University Type</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="flex-1 mx-2">
                <div class="mt-3 bg-white flex flex-col">
                    <div>
                        <fieldset>
                            <div class="space-y-4 sm:flex sm:items-center sm:space-y-0">
                                @php
                                    $schoolType = old('university.school_type') !== null ? old('university.school_type') : optional($student->previousUniversity)->school_type;
                                @endphp
                                <span class="text-red-500 font-bold mr-2">&nbsp;&nbsp;&nbsp;</span>
                                @foreach(App\Models\StudentPreviousEducation::$school_types as $key => $label)
                                    <div class="flex items-center">
                                        <input name="university[school_type]" type="radio"
                                                value="{{ $label }}"
                                                @if($label == $student->previousUniversity?->school_type) checked @endif
                                                class="focus:ring-red-700 h-4 w-4 text-red-800 border-gray-300">
                                        <label class="ml-1 block text-sm font-medium text-gray-700 mr-5">{{ ucwords($label) }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                        @error('university.school_type')
                            <small class="font-bold text-xs text-red-500 ml-5">
                                {{$errors->first('university.school_type')}}
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-students-inputs::text-input 
        label="Faculty" 
        key="university[faculty]"
        :value="optional($student->previousUniversity)->faculty">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        label="Department" 
        key="university[department]"
        :value="optional($student->previousUniversity)->department">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        label="Program" 
        key="university[program]"
        :value="optional($student->previousUniversity)->program">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        label="City" key="university[school_city]"
        :value="optional($student->previousUniversity)->school_city">
    </x-students-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Country" key="university[school_country_id]"
        :value="optional($student->previousUniversity)->school_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-students-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Graduation Date</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="w-full flex-1 ml-7 mr-2">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'h-5 w-5 text-gray-500 _dark:text-gray-400')
                    </div>
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="university[graduation_date]"
                           class="w-full bg-gradient-to-t from-cyan-50 to-blue-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md sm:text-sm border-gray-300"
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

    <x-students-inputs::text-input 
        label="Matriculation Number" key="university[matriculation_no]"
        :value="optional($student->previousUniversity)->matriculation_no">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        label="Diploma No." key="university[diploma_no]"
        :value="optional($student->previousUniversity)->diploma_no">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        type="number" min="0" step="any" label="Average" key="university[average]"
        :value="optional($student->previousUniversity)->average">
    </x-students-inputs::text-input>

    @php
        $languageOptions = $studentLanguages->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Language of Study" key="university[study_language_id]"
        :value="optional($student->previousUniversity)->study_language_id"
        :options="$languageOptions"
        placeholder="Select study language">
    </x-students-inputs::select-input>

</x-card>

