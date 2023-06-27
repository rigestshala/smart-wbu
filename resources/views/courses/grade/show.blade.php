<x-layout>
  <form action="{{ route('course.grade.update', [$course->id, $exam->id]) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }} - {{ $exam->order }}. {{ ucfirst($exam->type) }}</h1>
        <p class="text-sm hidden sm:block text-gray-700">Here you can add and update student grade points.</p>
      </div>
      <div class="mt-2 sm:mt-0 sm:ml-16 sm:flex-none flex items-center gap-3">
        <a href="{{ route('print.gradesListPoints', [$course->id, $exam->id]) }}" target="blank" class="inline-flex items-center justify-center rounded-md border border-transparent bg-slate-500 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-600 sm:w-auto">
          @svg('icons/pdf', 'h-4 sm:h-5 w-4 sm:w-5 mr-1')
          List of Points
        </a>
        <button type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 sm:w-auto">Save All</button>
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
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & Email</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Course Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Grade Point / {{ $exam->over_point }}</th>
                      </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($course->studentRegistrations()->with('student')->get()->sortBy('student.fullname') as $key => $courseRegistration)
                      @php $student = $courseRegistration->student; @endphp
                      <tr>
                          <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                              <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                          </td>
                          <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-6">
                              <div class="flex items-center">
                              <div class="h-10 w-10 flex-shrink-0">
                                  <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student->photo }}" alt="">
                              </div>
                              <div class="ml-4">
                                  <div class="font-medium text-gray-900"> {{ $student->fullname }}</div>
                                  <div class="text-gray-500">{{ $student->email }}</div>
                              </div>
                              </div>
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                              <div class="text-gray-900">{{ $student->studyProgram->name }}</div>
                              <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{-- TODO: fix this --}}
                            @if ($courseRegistration->isRepeat && $courseRegistration->isAttended)
                              <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">Repeated</span>
                            @elseif ($courseRegistration->isRepeat && !$courseRegistration->isAttended)
                              <span class="inline-flex items-center rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">Repeated (NA)</span>
                            @else
                              <span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Normal</span>
                            @endif  
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">

                            @if ($exam->type === 'final' && !$student->hasSufficientAttendance($course) && !$courseRegistration->isRepeat && !$course->version->is_thesis)
                              <input type="text" hidden value="-1" name="data[{{ $student->id }}]">
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                NA (Attendance: {{ $student->generateAttendancePercent($course) }}%)
                              </span>
                            @elseif ($exam->type === 'final' && !$student->hasSufficientAttendance($course) && !$courseRegistration->isRepeat && !$courseRegistration->isAttended && !$course->version->is_thesis)
                              <input type="text" hidden value="-1" name="data[{{ $student->id }}]">
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                NA (Attendance: {{ $student->generateAttendancePercent($course) }}%)<br/>Previous grade was NA
                              </span>
                            @elseif ($exam->type === 'final' && ( $student->financeStatus->status === false ))
                              @if ($course->version->is_thesis)
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                P (payment problem)
                              </span>
                                <input type="hidden" name="data[{{ $student->id }}]" value="P"/>
                              @else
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
                                <select name="data[{{ $student->id }}]" class="mt-1 mr-1 block pr-8 py-1 text-sm border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                                  <option selected disabled>select</option>
                                  <option value="-1" @if ($existingStudentExam?->student_attended === false) selected @endif>NA</option>
                                  @if ($course->version->is_thesis)
                                    <option value="I" @if ($existingStudentExam?->grade_type === false && $existingStudentExam?->grade_letter === 'I') selected @endif>I</option>
                                    <option value="I" @if ($existingStudentExam?->grade_type === false && $existingStudentExam?->grade_letter === 'P') selected @endif>P</option>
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