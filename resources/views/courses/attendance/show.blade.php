<x-layout>
  <div x-data="main()" x-cloak> 
    <form action="{{ route('course.attendance.store', [$course->id, $week->id]) }}" method="POST">
    @csrf
    @method('PATCH')
      <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }}</h1>
          <p class="mt-1 mb-2 text-sm text-gray-700">
            Attendance between 
            <span class="font-semibold"> {{ $week->start_date->format('d.m.Y') }} </span>
            and 
            <span class="font-semibold">{{ $week->end_date->format('d.m.Y') }} ({{ $week->order }}. week).</span>
          </p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
          <button type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 sm:w-auto">Save All</button>
        </div>
      </div>
      <div class="flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                      <th scope="col" class="pl-2 pr-1 py-1.5 text-left text-sm font-semibold text-gray-900"></th>
                      <th scope="col" class="py-1.5 pl-2 pr-1 text-left text-sm font-semibold text-gray-900"></th>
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
                      <th scope="col" class="pl-2 pr-1 py-1.5 text-left text-sm font-semibold text-gray-900">No</th>
                      <th scope="col" class="py-1.5 pl-2 pr-1 text-left text-sm font-semibold text-gray-900">Name & Email</th>
                      <template x-if="lectureHoursPerWeek > 0">
                        <template x-for="hour in lectureHoursPerWeek">
                          <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-blue-100 border border-blue-200">
                            <div x-text="hour + ' hour'"></div>
                            <a x-on:click="toggleAllHours('lecture', hour)" class="hover:cursor-pointer text-blue-600 text-sm hover:underline select-none hover:text-blue-500">check all</a>
                          </th>
                        </template>
                      </template>
                      <template x-if="seminarHoursPerWeek > 0">
                        <template x-for="hour in seminarHoursPerWeek">
                          <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-red-100 border border-red-200">
                            <div x-text="hour + ' hour'"></div>
                            <a x-on:click="toggleAllHours('seminar', hour)" class="hover:cursor-pointer text-blue-600 text-sm hover:underline select-none hover:text-blue-500">check all</a>
                          </th>
                        </template>
                      </template>
                      <template x-if="labHoursPerWeek > 0">
                        <template x-for="hour in labHoursPerWeek">
                          <th scope="col" class="p-0.5 text-center text-xs font-semibold text-gray-900 bg-yellow-100 border border-yellow-300">
                            <div x-text="hour  + ' hour'"></div>
                            <a x-on:click="toggleAllHours('lab', hour)" class="hover:cursor-pointer text-blue-600 text-sm hover:underline select-none hover:text-blue-500">check all</a>
                          </th>
                        </template>
                      </template>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <template x-for="(student, key) in students">
                        <tr>
                            <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex text-xs font-semibold leading-5 text-gray-800" x-text="key+1"></span>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-1 pr-1 text-sm sm:pl-2">
                                <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <img class="rounded" x-bind:src="`https://bis.beder.edu.al/content/photos/students/thumb/${student.photo}`" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-gray-900" x-text="student.fullname"></div>
                                    <div class="text-gray-500" x-text="student.email"></div>
                                </div>
                                </div>
                            </td>
                            <template x-if="lectureHoursPerWeek > 0">
                              <template x-for="(hour, order) in lectureHoursPerWeek">
                                <td @click="selectedHours['lecture'][hour][student.id] = !selectedHours['lecture'][hour][student.id]" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-blue-100 border border-white': selectedHours['lecture'][hour][student.id]}">  
                                  <input type="checkbox" x-model="selectedHours['lecture'][hour][student.id]" x-bind:name=`data[${student.id}][lecture][${order+1}]` class="test w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                </td>
                              </template>
                            </template>
                            <template x-if="seminarHoursPerWeek > 0">
                              <template x-for="(hour, order) in seminarHoursPerWeek">
                                <td @click="selectedHours['seminar'][hour][student.id] = !selectedHours['seminar'][hour][student.id]" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-red-100 border border-white': selectedHours['seminar'][hour][student.id]}">  
                                  <input type="checkbox" checked x-model="selectedHours['seminar'][hour][student.id]" x-bind:name=`data[${student.id}][seminar][${order+1}]` class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                </td>
                              </template>
                            </template>
                            <template x-if="labHoursPerWeek > 0">
                              <template x-for="(hour, order) in labHoursPerWeek">
                                <td @click="selectedHours['lab'][hour][student.id] = !selectedHours['lab'][hour][student.id]" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-yellow-100 border border-gray-200': selectedHours['lab'][hour][student.id]}">  
                                  <input type="checkbox" x-model="selectedHours['lab'][hour][student.id]" x-bind:name=`data[${student.id}][lab][${order+1}]` class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                </td>
                              </template>
                            </template>
                        </tr>
                    </template>
                </tbody>
                </table>
            </div>
            </div>
        </div>
      </div>
    </form>
  </div>

  @section('scripts')
  <script>
    function main() {
        return {
          lectureHoursPerWeek : {{ Js::from($course->lecture_hour_per_week) }},
          seminarHoursPerWeek : {{ Js::from($course->seminar_hour_per_week) }},
          labHoursPerWeek : {{ Js::from($course->lab_hour_per_week) }},
          students: {{ Js::from($students) }},

          selectedHours: {},
          
          init(){
            this.selectedHours['lecture'] = Object.fromEntries([... new Array(this.lectureHoursPerWeek)]
                .map((val, key) => [
                  key + 1,
                  Object.fromEntries(Object.values(this.students).map(s => [s.id, false]))
                ])
              ),
            this.selectedHours['seminar'] = Object.fromEntries([... new Array(this.seminarHoursPerWeek)]
                .map((val, key) => [
                  key + 1,
                  Object.fromEntries(Object.values(this.students).map(s => [s.id, false]))
                ])
              ),
            this.selectedHours['lab'] = Object.fromEntries([... new Array(this.labHoursPerWeek)]
                .map((val, key) => [
                  key + 1,
                  Object.fromEntries(Object.values(this.students).map(s => [s.id, false]))
                ])
              ),
              console.log(this.selectedHours);
          },

          toggleAllHours(type, hour)
          {
            const val = Object.values(this.selectedHours[type][hour]).reduce((res, el) => res && el);
            for(studentId in this.selectedHours[type][hour]){
              this.selectedHours[type][hour][studentId] = !val;
            }
          },
        }; 
      }
  </script>
  @endsection
</x-layout>