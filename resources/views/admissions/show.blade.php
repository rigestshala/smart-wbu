<x-layout :title="$application->name . ' ' . $application->surname">
    {{-- <x-slot:action>
        <x-primary-button x-data="{}"
                          class="flex gap-2"
                          @click="window.location = '{{ route('admission.create', $application->id) }}'">
            @svg('icons/plus', 'h-6 w-6') SEND TO ADMISSION
        </x-primary-button>
    </x-slot:action> --}}
    <div class="w-full rounded-lg bg-gray-50 shadow mb-6">
        <div class="px-8 py-5">
            <div class="text-gray-500 font-semibold mb-4">
                General Information
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        Name - Surname <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                   {{ $application->name}} {{ $application->surname}}
                </div>
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        City <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                    {{ $application->city }}
                </div>
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        School/University Name <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                    {{ $application->school }}
                </div>
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        Average <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                    {{ $application->average }}
                </div>
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        Mobile No. <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                    {{ $application->phone }}
                </div>
            </div>
            <div class="flex items-center justify-start border-b border-gray-200 text-gray-600 text-sm mb-4">
                <div class="w-1/2 lg:w-1/3">
                    <div class="font-semibold text-gray-700">
                        E-mail <span class="float-right mr-2">:</span>
                    </div>
                </div>
                <div class="w-1/2 lg:w-2/3">
                    {{ $application->email }}
                </div>
            </div>
        </div>
    </div>

    {{-- TODO:: Move this query to AdmissionController --}}
    @php
        $interested_programs = \DB::table('admission_study_programs')
        ->join('study_programs', 'admission_study_programs.program_id', '=', 'study_programs.id')
        ->select('study_programs.id', 'study_programs.name')
        ->where('admission_study_programs.admission_application_id', $application->id)
        ->get();

        $interested_scholarships = \DB::table('admission_application_scholarships')
        ->join('admission_scholarship_types', 'admission_application_scholarships.scholarship_id', '=', 'admission_scholarship_types.id')
        ->select('admission_scholarship_types.id', 'admission_scholarship_types.name')
        ->where('admission_application_scholarships.admission_application_id', $application->id)
        ->get();
    @endphp
    <div class="grid lg:grid-cols-2 gap-5 mb-5">
        <div class="w-full rounded-lg bg-gray-50 shadow">
            <div class="px-8 py-5">
                <div class="text-gray-500 font-semibold mb-4">
                    Interested Study Programs
                </div>
                <ul class="list-disc ml-5">
                    @foreach ($interested_programs as $interested_program)
                        <li class="text-gray-600 text-sm mb-1">{{ $interested_program->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="w-full rounded-lg bg-gray-50 shadow">
            <div class="px-8 py-5">
                <div class="text-gray-500 font-semibold mb-4">
                    Interested Scholarships
                </div>
                <ul class="list-disc ml-5">
                    @foreach ($interested_scholarships as $interested_scholarship)
                        <li class="text-gray-600 text-sm mb-1">{{ $interested_scholarship->name }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="flex justify-end mb-4">
        <x-primary-button x-data="{}"
            class="flex gap-2"
            @click="window.location = '{{ route('admission.create', $application->id) }}'">
            @svg('icons/plus', 'h-6 w-6') SEND TO ADMISSION
        </x-primary-button>
    </div>
</x-layout>