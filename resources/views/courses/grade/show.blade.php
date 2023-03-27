<x-layout>
  <form action="{{ route('course.grade.update', [$course->id, $exam->id]) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }} - {{ $exam->order }}. {{ ucfirst($exam->type) }}</h1>
        {{-- <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p> --}}
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none flex items-center gap-3">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">List of Points</button>
        <button type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 sm:w-auto">Save All</button>
      </div>
    </div>
    <div class="mt-4 flex flex-col">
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
                      @foreach($course->students->sortBy('fullname') as $key => $student)
                          <tr>
                              <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                  <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $key+1 }}</span>
                              </td>
                              <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-6">
                                  <div class="flex items-center">
                                  <div class="h-10 w-10 flex-shrink-0">
                                      <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student->photo }}" alt="">
                                  </div>
                                  <div class="ml-4">
                                      <div class="font-medium text-gray-900"> {{ $student->first_name }} {{ $student->last_name }}</div>
                                      <div class="text-gray-500">{{ $student->email }}</div>
                                  </div>
                                  </div>
                              </td>
                              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                  <div class="text-gray-900">{{ $student->studyProgram->name }}</div>
                                  <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                              </td>
                              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">normal</td>
                              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @php
                                  $existingStudentExam = $student->examGrades->where('exam_id', $exam->id)->where('course_id', $course->id)->first()
                                @endphp
                                <div class="flex items-center">
                                  <select name="data[{{ $student->id }}]" class="mt-1 mr-1 block pr-8 py-1 text-sm border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                                    <option selected disabled>select</option>
                                    <option value="-1" @if ($existingStudentExam?->student_attended === false) selected @endif>NA</option>

                                      @for ($points = $exam->over_point; $points > -1; $points--) 
                                        <option value="{{ $points }}" @if ($existingStudentExam?->grade_point == $points && $existingStudentExam?->student_attended === true) selected @endif>
                                          {{ $points }}
                                        </option>
                                      @endfor

                                  </select>
                                  <div>
                                    /{{ $exam->over_point }}
                                  </div>
                                </div>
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