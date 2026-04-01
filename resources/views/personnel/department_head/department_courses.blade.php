<x-layout>
<div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Semester Courses</h1>
        @can('syllabus_committee')
          <p class="text-sm text-gray-700">All syllabus courses for WBU.</p>
        @else
          <p class="text-sm text-gray-700">All semester courses in your department.</p>
        @endcan
      </div>
    </div>
    <div class="mt-2 overflow-hidden overflow-x-auto shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 text-left text-sm font-semibold text-gray-900 sm:pl-4">No</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Code</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Lecturer</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Students</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Syllabus</th>
            {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Evaluation</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th> --}}
            {{-- <th scope="col" class="hidden relative py-3.5 pl-3 pr-4 sm:pr-6 sm:table-cell">
              <span class="sr-only">Edit</span>
            </th> --}}

            @can('syllabus_committee')
              <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-gray-900">Checked</th>
            @endcan
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($semesterCourses as $course)
            <tr>
                <td class="whitespace-nowrap py-4 pl-4 text-sm text-gray-800 sm:pl-4">{{ $loop->iteration }}</td>
                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium sm:pl-6">
                  <a href="{{ route('dep_head.course.show', $course) }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">{{ $course->code }} - {{ $course->section_order }}</a>
                </td>
                
                <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->truncated_name }}</td>

                <td class="whitespace-nowrap px-3 text-sm text-gray-500">
                    <div class="font-medium text-gray-900">{{ $course->lecturer?->fullname }}</div>
                    <div class="text-gray-500">Assistant: <span class="text-gray-700">{{ $course->assistant ? $course->assistant->fullname : "----- -----"   }}</span></div>
                </td>
              <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->students->count() }}</td>
              <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                @if ($course->content_status === 'approved')
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Approved</span>
                @elseif ($course->content_status === 'waiting')
                  <a href="{{ route('dep_head.syllabus.show', $course) }}">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-yellow-400 border border-yellow-400 hover:text-yellow-600 hover:bg-yellow-200 hover:border-yellow-600 transition-colors">Waiting</span>
                  </a>
                @elseif ($course->content_status === 'rejected')
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Rejected</span>
                @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Not Submitted</span>
                @endif
              </td>

              @can('syllabus_committee')
                <td class="whitespace-nowrap py-4 pl-4 text-sm text-gray-800 sm:pl-4" 
                  x-data="{ 
                      checked: {{ Js::from($course->syllabusChecked) }},
                      saving: false,
                      async submit() {
                        this.saving = true;
                        const response = await axios.post('/api/syllabus/{{ $course->id }}/checked', { checked: this.checked });
                        const {checked, checked_by} = response.data;
                        console.log(response)
                        this.checkedBy = checked_by;
                        this.saving = false;
                      },
                      checkedBy: {{ Js::from($course->syllabusCheckedBy) }}
                    }"
                  >
                  <div class="flex flex-col gap-2 items-center">
                      <div class="flex gap-2">
                        <input type="checkbox" x-model="checked" @change="() => submit()" :disabled="saving">
                      </div>
                      <template x-if="saving">
                        <span>Saving...</span>
                      </template>
                      <template x-if="!saving">
                        <span x-text="checkedBy"></span>
                      </template>
                  </div>
                </td>
            @endcan
            </tr>
            @endforeach
        </tbody>
      </table>
    </div>
</div>
</x-layout>