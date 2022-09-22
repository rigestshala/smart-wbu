<x-card title="Previous University">
     <x-admissions-inputs::text-input 
        label="University Name" 
        key="university[school_name]"
        :value="optional($application->previousUniversity)->school_name">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        label="City"
        key="university[school_city]"
        :value="optional($application->previousUniversity)->school_city">
    </x-admissions-inputs::text-input>
    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-admissions-inputs::select-input 
        label="Country" key="university[school_country_id]"
        :value="optional($application->previousUniversity)->school_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-admissions-inputs::select-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/4 font-semibold text-sm mb-1 mx-2 mt-3 text-gray-600">Graduation Date</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4">
            <div class="w-full flex-1 ml-6 mr-2 mb-1">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'h-5 w-5 text-gray-500 _dark:text-gray-400')
                    </div>
                    <input datepicker datepicker-format="yyyy-mm-dd" type="text" name="university[graduation_date]"
                           class="@error('university.graduation_date') border-red-500 @enderror w-full bg-gradient-to-t from-cyan-50 to-blue-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block p-1.5 rounded-md text-sm border-gray-300"
                           placeholder="Select date" value="{{ old('university.graduation_date') ?: optional($application->previousUniversity)->graduation_date }}">
                </div>
                @if($errors->has('university.graduation_date'))
                    <small class="font-bold text-xs text-red-500">
                        {{$errors->first('university.graduation_date')}}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <x-admissions-inputs::text-input 
        label="Matriculation Number" 
        key="university[matriculation_no]"
        :value="optional($application->previousUniversity)->matriculation_no">
    </x-admissions-inputs::text-input>
    <x-admissions-inputs::text-input 
        label="Diploma No." 
        key="university[diploma_no]"
        :value="optional($application->previousUniversity)->diploma_no">
    </x-admissions-inputs::text-input>
    <x-admissions-inputs::text-input 
        type="number" min="0" step="any" label="Average" 
        key="university[average]"
        :value="optional($application->previousUniversity)->average">
    </x-admissions-inputs::text-input>
    @php
        $languageOptions = $admissionLanguages->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-admissions-inputs::select-input 
        label="Language of Study" 
        key="university[study_language_id]"
        :value="optional($application->previousUniversity)->study_language_id"
        :options="$languageOptions"
        placeholder="Select study language">
    </x-admissions-inputs::select-input>

</x-card>

