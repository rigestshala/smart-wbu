<x-layout>
  <div x-data="main()" x-cloak>
    <div class="px-4 sm:px-0">
        <div class="sm:flex sm:items-center">
          <div class="sm:flex-auto">
            <h1 class="text-lg font-semibold leading-6 text-gray-900">Grades Finalization</h1>
            <p class="mt-1 text-sm text-gray-700">{{ $semester->name }} ({{ $semester->academicYear->name }})</p>
          </div>
          <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none flex gap-4">
            <select x-model="code" x-on:change="handleCodeChange" name="code" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
              <option value="">All Codes</option>
              @foreach($codes as $code)
                <option value="{{ $code }}">{{ $code }}</option>
              @endforeach
            </select>
            <select x-model="semester" x-on:change="handleSemesterChange" name="semester" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
              @foreach ($threeLastSemesters as $semester)
                <option value="{{ $semester->id }}"> {{ $semester->name }} ({{ $semester->academicYear->name }})</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="mt-2 flow-root">
          <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
              <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                  <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Course Code</th>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900" style="max-width: 20%;">Course Name</th>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Lecturer / Assistant</th>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No. Students</th>
                      <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Printed List</th>
                      <th scope="col" class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900">Status</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($allSemesterCourses as $course)
                      @php
                        $ready = $course->lecturerHasFinishedGrades && $course->grades_finalized; //$courseData['isReady'];
                        // $course = $courseData['course'];
                      @endphp
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                          @if (!$ready)
                            <span class="text-gray-800">{{ $course->code }}-{{ $course->section_order }}</span>
                          @else
                            <a href="{{ route('course.grade.overall', $course->id) }}" class="text-indigo-600 hover:text-indigo-700 hover:underline">{{ $course->code }}-{{ $course->section_order }}</a>
                          @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" style="max-width: 20%;">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          {{ $course->lecturer?->fullname }} 
                          @if ($course->assistant)
                            / {{ $course->assistant->fullname }}
                          @endif 
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          {{ $course->students->count() }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          @if ($course->grades_finalized && !$course->is_sealed)
                              {{-- <a href="{{ route('course.unblock', $course->id) }}" class="rounded-full bg-primary-darker px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">Unblock</a> --}}
                              <button type="button" x-on:click="unblockCourse({{ $course->id }})" class="rounded-full bg-primary-darker px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-600">Unblock</a>
                          @else
                            ---
                          @endif
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                          @if ($course->is_sealed)
                            <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                              <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                                <circle cx="3" cy="3" r="3" />
                              </svg>
                              Sealed/OK
                            </span>
                          @else
                            @if (!$course->lecturerHasFinishedGrades)
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                missing grades!
                              </span>
                            @elseif (!$course->lecturerHasStartedGrades)
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                <svg class="h-1.5 w-1.5 fill-red-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                no grades exists!
                              </span>
                            @elseif ($course->lecturerHasFinishedGrades && !$course->grades_finalized)
                              <span class="inline-flex items-center gap-x-1.5 rounded-md bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">
                                <svg class="h-1.5 w-1.5 fill-yellow-500" viewBox="0 0 6 6" aria-hidden="true">
                                  <circle cx="3" cy="3" r="3" />
                                </svg>
                                ready to finalize
                              </span>
                            @else
                              <a href="{{ route('course.grade.overall', $course->id) }}" class="text-indigo-600 hover:text-indigo-900">can be finalized<span class="sr-only">, Lindsay Walton</span></a>
                            @endif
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
      </div>

      <div class="mt-10">
        {{ $allSemesterCourses->links() }}
      </div>

    <script>
      function main() {
        return {
          semester: {{ Js::from($semesterId) }},
          code: {{ Js::from(request()->input('code')) }},
          handleSemesterChange() {
            const newUrl = `/student_affairs/semester/${this.semester}/grades`;
            window.location.href = newUrl;
          },
          handleCodeChange() {
            const newUrl = `/student_affairs/semester/${this.semester}/grades?code=${this.code}`;
            window.location.href = newUrl;
          },
          unblockCourse(courseId) {
            axios.post(`/student_affairs/course/${courseId}/unblock`)
              .then((response) => {
                location.reload();
                Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        title: response.data.title,
                        icon: response.data.type,
                    })
              })
              .catch((error) => {
                console.error(error);
              });
          }, 
        };
      }
    </script>
  </div>
</x-layout>