<x-layout>
<div class="">
    <div class="flex items-center">
        <div class="flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Results ({{ $courses->count() }})</h1>
            <p class="mt-1 text-sm text-gray-700">{{ $semester->name_en }} / {{ $semester->academicYear->name }}</p>
        </div>
        <!-- <div class="sm:mt-0 sm:ml-16 sm:flex-none">
            <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto" onclick="window.print();">Print</button>
        </div> -->
    </div>
    <div x-data="{ 
            selectedLecturer: '{{ $lecturerId }}', 
            selectedSemester: '{{ $semester->id }}', 
            selectedProgramLevel: '{{ $programLevel }}',
            selectedDepartment: '{{ $departmentId }}' 
        }" 
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
        {{-- @cannot('department_head') --}}
        <div>
            <select x-model="selectedDepartment" 
                    @change="window.location.href = '/student/surveys/results/?semester=' + selectedSemester + '&lecturer=' + selectedLecturer + '&programLevel=' + selectedProgramLevel + '&department=' + selectedDepartment"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="">Filter by department (All)</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        {{-- @endcannot --}}
        <div>
            <select x-model="selectedProgramLevel" 
                    @change="window.location.href = '/student/surveys/results/?semester=' + selectedSemester + '&lecturer=' + selectedLecturer + '&programLevel=' + selectedProgramLevel + '&department=' + selectedDepartment"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="">Filter by program level (All)</option>
                <option value="bachelor" :selected="selectedProgramLevel === 'bachelor'">Bachelor</option>
                <option value="master" :selected="selectedProgramLevel === 'master'">Master</option>
            </select>
        </div>
        <select x-model="selectedLecturer" 
                @change="window.location.href = '/student/surveys/results/?semester=' + selectedSemester + '&lecturer=' + selectedLecturer + '&programLevel=' + selectedProgramLevel + '&department=' + selectedDepartment"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            <option value="">Filter by lecturer (All)</option>
            @foreach ($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" 
                        @if($lecturer->id == $lecturerId) selected @endif>
                    {{ $lecturer->fullName }}
                </option>
            @endforeach
        </select>

        <select x-model="selectedSemester" 
                @change="window.location.href = '/student/surveys/results/?semester=' + selectedSemester + '&lecturer=' + selectedLecturer + '&programLevel=' + selectedProgramLevel + '&department=' + selectedDepartment"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            @foreach ($semesters as $s)
                <option value="{{ $s->id }}" 
                        @if($s->id == $semester->id) selected @endif>
                    {{ $s->name_en }} / {{ $s->academicYear->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="-mx-4 mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 xl:table-cell">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 xl:table-cell">Lecturer / Assistant</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Voted</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Mean</th>
            <th scope="col" class="hidden relative py-3.5 pl-3 pr-4 sm:pr-6 sm:table-cell">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse ($courses as $course)
             @foreach($course->surveyPersonnel as $personnel)
                <tr>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                        @if ($course->personnelSurveyOveralStatistics($personnel))
                            <a href="{{ route('lecturer.survey.details', [$semester->id, $course->id, $personnel->id]) }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">{{ $course->code }} - {{ $course->section_order }}</a>
                        @else
                            <p class="text-sm font-medium text-gray-900">{{ $course->code }} - {{ $course->section_order }}</p>
                        @endif
                        <dl class="font-normal xl:hidden">
                            <dt class="sr-only">Title</dt>
                            <dd class="mt-1 truncate text-gray-700">{{ $course->truncated_name }}</dd>
                            <dt class="sr-only sm:hidden">Email</dt>
                            <dd class="mt-1 truncate text-gray-500 xl:hidden">
                                {{ $course->lecturer?->fullName }}
                                @if($course->assistant)
                                    / {{ $course->assistant->fullName }}
                                @endif
                            </dd>
                            <dd class="mt-1 truncate text-gray-700 text-xs sm:hidden">
                                voted: {{ $course->personnelSurveyOveralStatistics($personnel) ?  $course->personnelSurveyOveralStatistics($personnel)->completed_count : 0 }} / {{ $course->students->count() }} &nbsp;
                                mean: {{ $course->personnelSurveyOveralStatistics($personnel)?->mean }}
                            </dd>
                            <dd class="mt-1 truncate text-gray-700 text-xs flex gap-2 sm:hidden">
                                @if ($course->personnelSurveyOveralStatistics($personnel))
                                    <div class="relative bg-red-600 w-full h-5">
                                        <div class="absolute left-0 top-0 bg-lime-500 h-full" style="width:{{ $course->personnelSurveyOveralStatistics($personnel)?->percentage }}%"></div>
                                        <div class="absolute left-[100%] top-0 bg-red-500 h-full"></div>
                                    </div>
                                     <div>
                                        {{ $course->personnelSurveyOveralStatistics($personnel)?->percentage }} % 
                                    </div>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-yellow-300 border border-yellow-300">Uncompleted</span>
                                @endif
                            </dd>
                        </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 xl:table-cell">{{ $course->truncated_name }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 xl:table-cell">
                        {{ $personnel?->fullName }}
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">
                        {{ $course->personnelSurveyOveralStatistics($personnel) ?  $course->personnelSurveyOveralStatistics($personnel)->completed_count : 0 }} / {{ $course->students->count() }}
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->personnelSurveyOveralStatistics($personnel)?->mean }}</td>
                    <td class="hidden py-1 pl-3 pr-4 text-right text-gray-600 text-sm sm:table-cell">
                        @if ($course->personnelSurveyOveralStatistics($personnel))
                            {{ $course->personnelSurveyOveralStatistics($personnel)?->percentage }} %
                            <div class="relative bg-red-600 w-full h-5">
                                <div class="absolute left-0 top-0 bg-lime-500 h-full" style="width:{{ $course->personnelSurveyOveralStatistics($personnel)?->percentage }}%"></div>
                                <div class="absolute left-[100%] top-0 bg-red-500 h-full"></div>
                            </div>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-yellow-300 border border-yellow-300">Uncompleted</span>
                        @endif
                        {{-- <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Lindsay Walton</span></a> --}}
                    </td>
                </tr>
            @endforeach
            @empty
                <tr>
                    <td colspan="6" class="py-4 pl-4 pr-3 text-sm text-gray-500 text-center">
                        No courses found!
                    </td>
                </tr>
            @endforelse
        </tbody>
      </table>
    </div>
</div>  
</x-layout>