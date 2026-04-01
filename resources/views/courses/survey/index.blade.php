<x-layout>
    <div class="sm:flex-auto">
        <h1 class="text-lg font-semibold leading-6 text-gray-900 mb-1">Surveys</h1>
        {{-- <p class="text-sm text-gray-700">Please submit survey for each course.</p> --}}
    </div>
    @if ($allCoursesSurveyCompleted)
        <div class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 _dark:bg-gray-800 _dark:text-green-400 _dark:border-green-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">You have completed all surveys and you can continue with other actions.</span>
            </div>
        </div>
    @else
        <div class="flex items-center p-4 mb-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Please complete the survey for each course in order to continue with the other actions!</span>
            </div>
        </div>
        <div class="flex items-center p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Important!</span> Completing this surveys is completely anonymous. Your data will remain 100% private, and no identifying information will be displayed or shared.
            </div>
        </div>
    @endif
    <ul role="list" class="mt-3 grid grid-cols-1 gap-5 sm:gap-6">
        @foreach ($studentSemesterCourses as $key => $course )
            @foreach($course->surveyPersonnel as $surveyPersonnel)
            @php
                $existingSurvey = \App\Models\StudentSurvey::where('student_id', \Auth::user()->person->id)
                    ->where('course_id', $course->id)
                    ->where('personnel_id', $surveyPersonnel->id)
                    ->where('semester_id', app('currentSemester')->id)//app('currentSemester')->id)
                    ->exists();
            @endphp
            <li class="col-span-1 flex shadow rounded-md bg-white">
                <div style="background-color: {{ config('courseColors')[$key] }}" class="flex-shrink-0 flex items-center justify-center w-20 text-white text-sm font-medium rounded-l-md"> {{ $course->code }} </div>
                <div class="flex-1 flex items-center justify-between  rounded-r-md overflow-visible">
                <div class="flex-1 px-4 py-2 text-sm overflow-visible truncate">
                    @if (!$existingSurvey)
                        <a href="{{ route('survey.questions', ['course' => $course, 'personnel' => $surveyPersonnel]) }}" class="text-blue-600 hover:underline font-medium">{{ $course->name }}</a>
                    @else
                        <a href="#" class="text-gray-900 font-medium hover:text-gray-600">{{ $course->name }}</a>
                    @endif
                        <div class="flex items-center gap-1">
                        <p class="text-gray-500 font-medium">{{ $surveyPersonnel->fullName }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0 pr-2">
                    <div class="relative inline-block text-left overflow-visible py-2">
                        @if (!$existingSurvey)
                            <a href="{{ route('survey.questions', ['course' => $course, 'personnel' => $surveyPersonnel]) }}" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                                <span class="hidden sm:inline">Take survey</span> 
                                <svg class="-mr-0.5 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" />
                                </svg>                  
                            </a>
                        @else
                            <span class="inline-flex rounded-lg py-2 px-3 bg-green-100 text-green-700 ring-4 ring-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            </li>
            @endforeach
        @endforeach
    </ul>
</x-layout>