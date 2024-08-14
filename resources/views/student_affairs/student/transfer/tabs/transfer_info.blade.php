<x-card title="Transfer Info">
    <div class="space-y-6 sm:space-y-3">

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:pt-3">
            <label for="transfer-type" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Transfer Type </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <select id="transfer-type" name="transfer_type" autocomplete="off" class="max-w-lg block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:max-w-xs sm:text-sm border-gray-300 rounded-md">
                    <option value="1" @selected($student->transfer?->transfer_type == 1)>Transfer From Other University</option>
                    <option value="2" @selected($student->transfer?->transfer_type == 2)>Internal Transfer (Program Change)</option>
                </select>
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="program-from" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Program From (Internal Transfer) </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <select id="program-from" name="from_program_id" autocomplete="off" class="block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                <option value="{{ null }}">Select</option>
                @foreach ($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected($student->transfer?->from_program_id == $program->id)>{{ $program->name }}</option>
                @endforeach
                </select>
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="program-to" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Program To (Internal Transfer) </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <select id="program-to" name="to_program_id" autocomplete="off" class="block focus:ring-indigo-500 focus:border-indigo-500 w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                <option value="{{ null }}">Select</option>
                @foreach ($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected($student->transfer?->to_program_id == $program->id)>{{ $program->name }}</option>
                @endforeach
                </select>
            </div>
        </div>


        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="old-mat-number" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Old Matricullation No. </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="matricullation_no" value="{{ $student->transfer?->matricullation_no }}" id="old-mat-number" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="from-university" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> From University </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="from_university" value="{{ $student->transfer?->from_university }}" id="from-university" autocomplete="off" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="from-faculty" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> From Faculty </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="from_faculty" value="{{ $student->transfer?->from_faculty }}" id="from-faculty" autocomplete="off" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="from-department" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> From Department </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="from_department" value="{{ $student->transfer?->from_department }}" id="from-department" autocomplete="off" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="from-program" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> From Program </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="from_program" value="{{ $student->transfer?->from_program }}" id="from-program" autocomplete="off" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="transfer-date" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"> Transfer Date </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        @svg('icons/calendar-icon', 'w-5 h-5 text-gray-400')
                    </div>
                    <input name="transfer_date" value="{{ $student->transfer?->transfer_date ?? now() }}" id="transfer-date" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" class="pl-10 max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md">
                </div>                
            </div>
        </div>

        <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-3">
            <label for="old-student-number" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">  Old Student Number </label>
            <div class="mt-1 sm:mt-0 sm:col-span-2">
                <input type="text" name="old_student_no" value="{{ $student->transfer?->old_student_no }}" id="old-student-number" autocomplete="off" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:max-w-xs sm:text-sm border-gray-300 rounded-md">
            </div>
        </div>
    </div>
</x-card>