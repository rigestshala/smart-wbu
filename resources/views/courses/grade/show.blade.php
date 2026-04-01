<x-layout>
  <form action="{{ route('course.grade.update', [$course->id, $exam->id]) }}" method="POST">
    @csrf
    @method('PATCH')
    <div x-data="{ loading: false }" x-cloak class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }} - {{ ucfirst($exam->name) }}</h1>
        <p class="text-sm hidden sm:block text-gray-700">Here you can add and update student grade points.</p>
      </div>
      <div class="mt-2 sm:mt-0 sm:ml-16 sm:flex-none flex items-center gap-3">

        <a href="{{ route('course.exam.index', [$course->id, $exam->id]) }}" class="text-white bg-blue-700 hover:bg-blue-800 font-semibold rounded-lg text-sm p-2.5 text-center inline-flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
          </svg>          
          <span class="sr-only">Back button</span>
        </a>

        @if($exam->grades->count() == $courseRegistrations->count() && $exam->grades->count() > 0)
        <a href="{{ route('print.gradesListPoints', [$course->id, $exam->id]) }}" target="blank" class="text-white bg-sky-700 hover:bg-sky-800 font-semibold rounded-lg text-sm p-2.5 text-center inline-flex items-center gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
          </svg>
          List of Points         
        </a>
        @endif

        @if(false)
        <a href="{{ route('course.grade.index', $course) }}" class="text-white bg-blue-700 hover:bg-blue-800 font-semibold rounded-lg text-sm p-2.5 text-center inline-flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
          </svg>          
          <span class="sr-only">Back button</span>
        </a>
        <a href="{{ route('print.gradesListPoints', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
          @svg('icons/pdf', 'h-4 sm:h-5 w-4 sm:w-5 mr-1')
          List of Points
        </a>
        @endif
        <template x-if="loading">
          <div class="flex items-center rounded-md border border-transparent bg-yellow-500 px-4 py-2 text-sm font-medium text-white shadow-sm sm:w-auto">
            <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin _dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
              <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
            </svg>
            Saving...
          </div>
        </template>
        <button @click="loading=true" x-show="!loading" type="submit" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-8 py-2.5 text-center">Save all</button>
        {{-- <button @click="loading=true" x-show="!loading" type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 sm:w-auto">Save All</button> --}}
      </div>
    </div>
    <div class="mt-2 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  <thead class="bg-gray-50">
                      <tr>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No</th>
                        @if( !in_array($exam->type, ['final', 'midterm']) || Gate::check('department_coordinator'))
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & Email</th>
                        @endif

                        @if( in_array($exam->type, ['final', 'midterm']))
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Exam Code</th>
                        @endif
                        
                        @if( !in_array($exam->type, ['final', 'midterm']) || Gate::check('department_coordinator'))
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Course Status</th>
                        @endif
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Grade Point / {{ $exam->over_point }}</th>
                      </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($courseRegistrations as $key => $courseRegistration)
                      @php 
                        $student = $courseRegistration->student; 
                        $studentCourseGradeLetter = $student->getFinalGrades($course)->first()?->grade_letter;
                        $studentHasSufficientAttendance = $student->hasSufficientAttendance($course);
                        $studentAttendancePercent = $student->getAttendancePercent($course);
                      @endphp
                      <tr>
                          <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                              <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                          </td>

                          @if(!in_array($exam->type, ['final', 'midterm']) || Gate::check('department_coordinator'))
                            <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-6">
                                <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <img class="rounded user-image hover:cursor-pointer" src="https://smart.wbu.edu.al/content/photos/students/mid/{{ $student->photo }}" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-gray-900"> {{ $student->fullname }}</div>
                                    <div class="text-gray-500">{{ $student->email }}</div>
                                </div>
                                </div>
                            </td>
                          @endif

                          @if(in_array($exam->type, ['final', 'midterm']))
                          <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-6">
                            <div class="font-medium text-gray-900"> {{ $student->examCode->code }}</div>
                          </td>
                          @endif

                          @if(!in_array($exam->type, ['final', 'midterm']) || Gate::check('department_coordinator'))
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                              <div class="text-gray-900">{{ $student->studyProgram->truncated_name }}</div>
                              <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            @if ($courseRegistration->repeat_type === 'repeat')
                              <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">R</span>
                            @elseif ($courseRegistration->repeat_type === 'repeat-exempt')
                              <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">R-ex</span>
                            @else
                              <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Normal</span>
                            @endif  
                          </td>

                          @endif


                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            @if ($exam->type === 'final' && !$studentHasSufficientAttendance && !$courseRegistration->isRepeat && !$course->version->is_thesis)
                              <!-- Display NA with attendance percentage if the exam type is 'final', attendance is insufficient, it's not a repeat course, and not a thesis -->
                              <input type="text" hidden value="-1" name="data[{{ $student->id }}]">
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                NA (Attendance)
                              </span>
                            @elseif ($exam->type === 'final' && !$studentHasSufficientAttendance && $courseRegistration->isRepeat && $studentCourseGradeLetter === 'NA' && !$course->version->is_thesis)
                              <!-- Display NA with attendance percentage and previous grade if the exam type is 'final', attendance is insufficient, it's not a repeat course, and previous grade was NA -->
                              <input type="text" hidden value="-1" name="data[{{ $student->id }}]">
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                NA (Attendance)<br/>Previous grade was NA
                              </span>
                            @elseif ($exam->type === 'final' && (!$student->semesterPayment($course->semester->id)?->first()?->payment_status))
                              @if ($course->version->is_thesis)
                                <!-- Display P (payment problem) for thesis courses with payment problem -->
                                <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                  <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                    <circle cx="3" cy="3" r="3" />
                                  </svg>
                                  P (payment problem)
                                </span>
                                <input type="hidden" name="data[{{ $student->id }}]" value="P"/>
                              @else
                                <!-- Display NA (payment problem) for non-thesis courses with payment problem -->
                                <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                  <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                    <circle cx="3" cy="3" r="3" />
                                  </svg>
                                  NA (payment problem)
                                </span>
                                <input type="hidden" name="data[{{ $student->id }}]" value="-1"/>
                              @endif
                            @else
                              <div class="flex items-center">
                                @php
                                  $existingStudentExam = $student->examGrades->where('exam_id', $exam->id)->where('course_id', $course->id)->first();
                                @endphp
                                @can('department_coordinator')
                                  @if($existingStudentExam?->grade_point !== null)
                                  {{ $existingStudentExam?->grade_point }} / {{ $exam->over_point }} @if($existingStudentExam->student_attended === false) (NA) @endif
                                  @else
                                    No grade yet.
                                  @endif
                                  
                                @else

                                  @if($courseRegistration->repeat_type == 'repeat-exempt' && !in_array($exam->type, ['final', 'midterm']))
                                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-sky-100 px-1.5 py-0.5 text-xs font-medium text-sky-700">
                                      <svg class="h-1.5 w-1.5 fill-sky-500" viewBox="0 0 6 6" aria-hidden="true">
                                        <circle cx="3" cy="3" r="3" />
                                      </svg>
                                      Not required
                                    </span>
                                  @else
                                  <select name="data[{{ $student->id }}]" class="mt-1 mr-1 block pr-8 py-1 text-sm border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                                    <option value="-2">select</option>
                                    <option value="-1" @if ($existingStudentExam?->student_attended === false) selected @endif>NA</option>
                                    @if ($course->version->is_thesis)
                                      <option value="I" @if ($existingStudentExam?->grade_type === false && $existingStudentExam?->grade_letter === 'I') selected @endif>I</option>
                                      <option value="P" @if ($existingStudentExam?->grade_type === false && $existingStudentExam?->grade_letter === 'P') selected @endif>P</option>
                                    @endif
                                    @for ($points = $exam->over_point; $points > -1; $points--) 
                                      <option value="{{ $points }}" @if ($existingStudentExam?->grade_point == $points && $existingStudentExam?->grade_type === true && $existingStudentExam?->student_attended) selected @endif>
                                        {{ $points }}
                                      </option>
                                    @endfor
                                  </select>
                                  <div>
                                    /{{ $exam->over_point }}
                                  </div>
                                  @endif

                                @endcan
                              </div>
                            @endif
                          </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
            </div>
          </div>
      </div>
    </div>    
  </form>
</x-layout>