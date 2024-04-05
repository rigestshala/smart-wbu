<x-layout>
    <form action="{{ route('student.graduation.store', $student) }}" method="POST" class="bg-white rounded-lg shadow-lg pt-6">
        @csrf
        <div class="sm:flex sm:items-center px-4">
            <div class="sm:flex-auto">
              <a href="{{ route('student.show', $student) }}" class="text-lg font-semibold text-blue-600 hover:underline hover:text-blue-500">{{ $student->fullname }}</a>
              <p class="text-sm text-gray-700">Create or update graduation status for <span class="font-semibold">{{ $student->fullname }}</span>.</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <button type="submit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Save changes</button>
            </div>
        </div>
  
        <div class="mt-6 space-y-3 border-b border-gray-900/10 pb-12 sm:space-y-0 sm:divide-y sm:divide-gray-900/10 sm:border-t sm:pb-0">
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="graduation_date" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Graduation Date <span class="text-red-500">*</span></label>
                <div class="sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="graduation_date" id="graduation_date" value="{{ old('graduation_date') ?? $student->graduation?->graduation_date }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="graduation date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    </div>
                    @error('graduation_date')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="graduation_decision_date" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Decision Date <span class="text-red-500">*</span></label>
                <div class="relative sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="graduation_decision_date" id="graduation_decision_date" value="{{ old('graduation_decision_date') ?? $student->graduation?->graduation_decision_date }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="decision date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    </div>
                    @error('graduation_decision_date')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="graduation_decision_number" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Decision Number <span class="text-red-500">*</span></label>
                <div class="sm:col-span-2">
                    <input type="text" name="graduation_decision_number" id="graduation_decision_number" value="{{ old('graduation_decision_number') ?? $student->graduation?->graduation_decision_number }}" placeholder="decision number" autocomplete="graduation_decision_number" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('graduation_decision_number')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="thesis_name" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Thesis Name [Shqip]</label>
                <div class="sm:col-span-2">
                    <input type="text" name="thesis_name" id="thesis_name" value="{{ old('thesis_name') ?? $student->graduation?->thesis_name }}" placeholder="thesis name shqip" autocomplete="thesis_name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xl sm:text-sm sm:leading-6">
                    @error('thesis_name')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="thesis_name_en" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Thesis Name [English]</label>
                <div class="sm:col-span-2">
                    <input type="text" name="thesis_name_en" id="thesis_name_en" value="{{ old('thesis_name_en') ?? $student->graduation?->thesis_name_en }}" placeholder="thesis name english" autocomplete="thesis_name_en" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xl sm:text-sm sm:leading-6">
                    @error('thesis_name_en')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="thesis_defence_date" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Thesis Defence Date <span class="text-red-500">*</span></label>
                <div class="sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="thesis_defence_date" id="thesis_defence_date" value="{{ old('thesis_defence_date') ?? $student->graduation?->thesis_defence_date }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="thesis defence date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    </div>
                    @error('thesis_defence_date')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="graduation_diploma_no" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Diploma Number <span class="text-red-500">*</span></label>
                <div class="sm:col-span-2">
                    <div class="flex items-center gap-2">
                        <input type="text" name="graduation_diploma_no" id="graduation_diploma_no" value="{{ old('graduation_diploma_no') ?? $student->graduation?->graduation_diploma_no }}" placeholder="diploma number" autocomplete="graduation_diploma_no" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        <span class="text-xs leading-6 text-gray-900"><i>Last diploma no:</i>  0{{ $lastStudentDiplomaNo }}</span>
                    </div>
                    @error('graduation_diploma_no')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
    
            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="graduation_issue_date" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Diploma Issue Date <span class="text-red-500">*</span></label>
                <div class="sm:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="graduation_issue_date" id="graduation_issue_date" value="{{ old('graduation_issue_date') ?? $student->graduation?->graduation_issue_date }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="diploma issue date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    </div>
                    @error('graduation_issue_date')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="diploma_withdrawn" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Diploma Withdrawn?</label>
                <div class="sm:col-span-2">
                    <input type="checkbox" name="diploma_withdrawn" id="diploma_withdrawn" @if ($student->graduation?->diploma_withdrawn || old('diploma_withdrawn')) checked @endif class="rounded hover:cursor-pointer">
                </div>
            </div>

            <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-4 px-4">
                <label for="diploma_register_no" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Diploma Register Number</label>
                <div class="sm:col-span-2">
                    <input type="text" name="diploma_register_no" id="diploma_register_no" value="{{ old('diploma_register_no') ?? $student->graduation?->diploma_register_no }}" placeholder="diploma register number" autocomplete="diploma_register_no" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                    @error('diploma_register_no')
                        <div class="text-xs text-red-500 font-semibold">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </form>
</x-layout>