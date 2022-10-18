<x-layout title="Students">
  <div x-data="main()" x-cloak>
      <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            {{-- <div>
              Selected: <span x-text="selectedLectureFirstHours.includes('lecture-first-hour-1')"></span>
            </div> --}}
              <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                  <tr>
                    <th scope="col" class="pl-2 pr-1 py-1.5 text-left text-sm font-semibold text-gray-900">No</th>
                    <th scope="col" class="py-1.5 pl-2 pr-1 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & No</th>
                    <template x-if="lectureHoursPerWeek > 0">
                      <th scope="col" x-bind:colspan="lectureHoursPerWeek" class="p-1.5 text-center text-sm font-semibold text-gray-900 bg-blue-100 border border-blue-200">Lecture</th>
                    </template>
                    <template x-if="seminarHoursPerWeek > 0">
                      <th scope="col" x-bind:colspan="seminarHoursPerWeek" class="p-1.5 text-center text-sm font-semibold text-gray-900 bg-red-100 border border-red-200">Seminar</th>
                    </template>
                    <template x-if="labHoursPerWeek > 0">
                      <th scope="col" x-bind:colspan="labHoursPerWeek" class="p-1.5 text-center text-sm font-semibold text-gray-900 bg-yellow-100 border border-yellow-300">Laborator</th>
                    </template>
                  </tr>
                  <tr>
                    <th scope="col" class="px-1 py-1.5 text-left text-sm font-semibold text-gray-900"></th>
                    <th scope="col" class="py-1.5 pl-2 pr-1 text-left text-sm font-semibold text-gray-900 sm:pl-6"></th>
                    <template x-if="lectureHoursPerWeek > 0">
                      <template x-for="hour in lectureHoursPerWeek">
                        <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-blue-100 border border-blue-200">
                          <div x-text="hour + ' hour'"></div>
                          <a href="#" x-on:click="toggleAllLectureFirstHours()" class="text-blue-600 text-sm hover:underline hover:text-blue-500">check all</a>
                        </th>
                      </template>
                    </template>
                    <template x-if="seminarHoursPerWeek > 0">
                      <template x-for="hour in seminarHoursPerWeek">
                        <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-red-100 border border-red-200">
                          <div x-text="hour + ' hour'"></div>
                          <a href="#" x-on:click="toggleAllLabFirstHours()" class="text-blue-600 text-sm hover:underline hover:text-blue-500">check all</a>
                        </th>
                      </template>
                    </template>
                    <template x-if="labHoursPerWeek > 0">
                      <template x-for="hour in labHoursPerWeek">
                        <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-yellow-100 border border-yellow-300">
                          <div x-text="hour  + ' hour'"></div>
                          <a href="#" x-on:click="toggleAllLabFirstHours()" class="text-blue-600 text-sm hover:underline hover:text-blue-500">check all</a>
                        </th>
                      </template>
                    </template>
                  </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                <form action="{{ route('course.attendance.store') }}" method="POST">
                  @csrf
                  @foreach($students as $key => $student)
                      <tr>
                          <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                              <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $key+1 }}</span>
                          </td>
                          <td class="whitespace-nowrap py-4 pl-1 pr-1 text-sm sm:pl-2">
                              <div class="flex items-center">
                              <div class="h-10 w-10 flex-shrink-0">
                                  <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student->photo }}" alt="">
                              </div>
                              <div class="ml-4">
                                  <div class="font-medium text-gray-900"> {{ $student->fullname }}</div>
                                  <div class="text-gray-500">{{ $student->number }}</div>
                              </div>
                              </div>
                          </td>
                          <template x-if="lectureHoursPerWeek > 0">
                            <template x-for="hour in lectureHoursPerWeek">
                              <td class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-id="['lecture-first-hour']">  
                                <input type="checkbox" name="lectureFirstHours" x-bind:value="$id('lecture-first-hour')" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                              </td>
                            </template>
                          </template>
                          <template x-if="seminarHoursPerWeek > 0">
                            <template x-for="hour in seminarHoursPerWeek">
                              <td class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-id="['seminar-first-hour']">  
                                <input type="checkbox" name="lectureFirstHours" x-bind:value="$id('seminar-first-hour')" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                              </td>
                            </template>
                          </template>
                          <template x-if="labHoursPerWeek > 0">
                            <template x-for="hour in labHoursPerWeek">
                              <td class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-id="['lab-first-hour']">  
                                <input type="checkbox" name="lectureFirstHours" x-bind:value="$id('lab-first-hour')" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                              </td>
                            </template>
                          </template>
                      </tr>
                  @endforeach
                  {{-- <button type="submit">Submit</button> --}}
                </form>
              </tbody>
              </table>
          </div>
          </div>
      </div>
      </div>
  </div>

  @section('scripts')
  <script>
    function main() {
        return {
          lectureHoursPerWeek : {{ Js::from($course->lecture_hour_per_week) }},
          seminarHoursPerWeek : {{ Js::from($course->seminar_hour_per_week) }},
          labHoursPerWeek : {{ Js::from($course->lab_hour_per_week) }},

          // selectAllLectureFirstHours : false,
          // selectedLectureFirstHours: [],
          // selectAllLectureSecondHours : false,
          // selectedLectureSecondHours: [],

          // selectAllLabFirstHours : false,
          // selectedLabFirstHours: [],
          // selectAllLabSecondHours : false,
          // selectedLabSecondHours: [],

          //Lecture hours
          // toggleAllLectureFirstHours() {
          //   this.selectAllLectureFirstHours = !this.selectAllLectureFirstHours;
          //   this.selectedLectureFirstHours = [];

          //   lectureFirstHourCheckboxes = document.querySelectorAll('input[name=lectureFirstHours]');
          //   [...lectureFirstHourCheckboxes].map((el) => {
          //     el.checked = this.selectAllLectureFirstHours;
          //     (this.selectAllLectureFirstHours) ? this.selectedLectureFirstHours.push(el.value) : this.selectedLectureFirstHours = [];
          //   })
          // },
          // toggleAllLectureSecondHours() {
          //   this.selectAllLectureSecondHours = !this.selectAllLectureSecondHours
          //   this.selectedLectureSecondHours = [];


          //   lectureSecondHourCheckboxes = document.querySelectorAll('input[name=lectureSecondHours]');
          //   [...lectureSecondHourCheckboxes].map((el) => {
          //       el.checked = this.selectAllLectureSecondHours;
          //       (this.selectAllLectureSecondHours) ? this.selectedLectureSecondHours.push(el.value) : this.selectedLectureSecondHours = [];
          //   })
          // },


          //Lab hours
          // toggleAllLabFirstHours() {
          //   this.selectAllLabFirstHours = !this.selectAllLabFirstHours
          //   this.selectedLabFirstHours = [];

          //   lectureFirstHourCheckboxes = document.querySelectorAll('input[name=labFirstHours]');
          //   [...lectureFirstHourCheckboxes].map((el) => {
          //       el.checked = this.selectAllLabFirstHours;
          //       (this.selectAllLabFirstHours) ? this.selectedLabFirstHours.push(el.value) : this.selectedLabFirstHours = [];
          //   })
          // },
          // toggleAllLabSecondHours() {
          //   this.selectAllLabSecondHours = !this.selectAllLabSecondHours
          //   this.selectedLabSecondHours = [];

          //   lectureSecondHourCheckboxes = document.querySelectorAll('input[name=labSecondHours]');
          //   [...lectureSecondHourCheckboxes].map((el) => {
          //       el.checked = this.selectAllLabSecondHours;
          //       (this.selectAllLabSecondHours) ? this.selectedLabSecondHours.push(el.value) : this.selectedLabSecondHours = [];
          //   })
          // }
        }; 
      }
  </script>
  @endsection
</x-layout>