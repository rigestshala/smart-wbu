<x-layout>
  <div x-data="main()" x-cloak> 
    <div class="flex-none lg:flex lg:items-center">
      <div class="lg:flex-auto -mx-2">
        <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }}</h1>
        <p class="mb-2 text-sm text-gray-700">
          From
          <span class="font-semibold"> {{ $week->start_date->format('d-m-Y') }} </span>
          to 
          <span class="font-semibold">{{ $week->end_date->format('d-m-Y') }} <span class="hidden sm:inline">({{ $week->order }}. week)</span>.</span>
        </p>
      </div>
      {{-- Quick Links --}}
      <div class="flex flex-row-reverse sm:flex-row items-center gap-4 sm:gap-0">
        <div x-data="{ isOpen: false }" class="text-right mr-0 sm:mr-4 mb-1.5 sm:-mb-0.5">
          <div class="relative inline-block">
            <div>
              <button @click="isOpen = !isOpen" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
               <span class="hidden sm:block">Quick</span> links
                <svg x-show="!isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
                <svg x-show="isOpen" class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M12.707 8.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4z" clip-rule="evenodd" />
                </svg>
              </button>
            </div>
          
            <!-- Dropdown menu -->
            <div x-show="isOpen" @click.away="isOpen = false" class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
              <div class="py-1" role="none">
                <a href="{{ route('course.syllabus.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-0">Syllabus</a>
                <a href="{{ route('course.evaluation.show', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-1">Evaluation</a>
                <a href="{{ route('course.students', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Students</a>
                <a href="{{ route('course.exam.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Exams</a>
                <a href="{{ route('course.grade.index', $course->id) }}" class="text-gray-700 text-left hover:bg-gray-200 hover:text-gray-900 block px-4 py-2 text-sm" role="menuitem" tabindex="-1" id="menu-item-2">Grades</a>
              </div>
            </div>
          </div>
        </div>
        @if ($uniqueStudyPrograms->count() > 1)
          <div class="-mx-2 sm:mr-4 mb-3 sm:mb-1.5 sm:mt-0 sm:flex-none">
            <div class="">
                <select id="program" x-model="program" x-on:change="showStudentsByProgram" name="program" class="sm:w-[300px] mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="null">Filter by program (All)</option>
                    @foreach ($uniqueStudyPrograms as $program)
                        <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
          </div>
        @endif
      </div>
      <div class="-mx-2 mb-4 lg:mb-0 lg:mt-0 lg:flex-none flex justify-between space-x-5">
        <div class="flex items-center space-x-2">
          @if(in_array($week->id-1, $weekIds))
            <a href="{{ route('course.attendance.show', [$course->id, $week->id-1]) }}" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-0.5 h-5 w-5">
                <path fill-rule="evenodd" d="M13.28 3.97a.75.75 0 010 1.06L6.31 12l6.97 6.97a.75.75 0 11-1.06 1.06l-7.5-7.5a.75.75 0 010-1.06l7.5-7.5a.75.75 0 011.06 0zm6 0a.75.75 0 010 1.06L12.31 12l6.97 6.97a.75.75 0 11-1.06 1.06l-7.5-7.5a.75.75 0 010-1.06l7.5-7.5a.75.75 0 011.06 0z" clip-rule="evenodd" />
              </svg>
              Prev week
            </a>
          @else
            <button disabled class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-300 px-3 py-2 text-sm font-semibold text-white shadow-sm cursor-not-allowed">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-ml-0.5 h-5 w-5">
                <path fill-rule="evenodd" d="M13.28 3.97a.75.75 0 010 1.06L6.31 12l6.97 6.97a.75.75 0 11-1.06 1.06l-7.5-7.5a.75.75 0 010-1.06l7.5-7.5a.75.75 0 011.06 0zm6 0a.75.75 0 010 1.06L12.31 12l6.97 6.97a.75.75 0 11-1.06 1.06l-7.5-7.5a.75.75 0 010-1.06l7.5-7.5a.75.75 0 011.06 0z" clip-rule="evenodd" />
              </svg>
              Prev week
            </button>
          @endif
          @if(in_array($week->id+1, $weekIds))
              <a href="{{ route('course.attendance.show', [$course->id, $week->id+1]) }}" class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                  Next week
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-mr-0.5 h-5 w-5">
                      <path fill-rule="evenodd" d="M4.72 3.97a.75.75 0 011.06 0l7.5 7.5a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 01-1.06-1.06L11.69 12 4.72 5.03a.75.75 0 010-1.06zm6 0a.75.75 0 011.06 0l7.5 7.5a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 11-1.06-1.06L17.69 12l-6.97-6.97a.75.75 0 010-1.06z" clip-rule="evenodd" />
                  </svg>
              </a>
          @else
              <button disabled class="inline-flex items-center gap-x-1.5 rounded-md bg-blue-300 px-3 py-2 text-sm font-semibold text-white shadow-sm cursor-not-allowed">
                  Next week
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="-mr-0.5 h-5 w-5">
                      <path fill-rule="evenodd" d="M4.72 3.97a.75.75 0 011.06 0l7.5 7.5a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 01-1.06-1.06L11.69 12 4.72 5.03a.75.75 0 010-1.06zm6 0a.75.75 0 011.06 0l7.5 7.5a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 11-1.06-1.06L17.69 12l-6.97-6.97a.75.75 0 010-1.06z" clip-rule="evenodd" />
                  </svg>
              </button>
          @endif

        </div>
        <button x-on:click="() => submit()" type="button" x-bind:class="loading ? 'bg-yellow-500' : 'bg-lime-500 hover:bg-lime-600'" x-bind:disabled="loading" class="inline-flex items-center gap-x-1.5 rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm ">
          <template x-if="loading">
            <div class="flex items-center">
              <svg aria-hidden="true" class="inline w-4 h-4 mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
              </svg>
              Saving...
            </div>
          </template>
          <template x-if="!loading">
            <div class="flex items-center">
              @svg('icons/bookmark', '-ml-0.5 h-4 w-4')
              <span class="ml-1.5">Save all</span>
            </div>
          </template>
        </button>
      </div>
    </div>
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle md:px-4 lg:px-6">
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
                        <th scope="col" class="py-1.5 pl-2 pr-1 text-left text-sm font-semibold text-gray-900">Name & Program</th>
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
                      <template x-if="studentsWithAttendance.length === 0">
                        <tr>
                          <td colspan="20">
                            <div class="rounded-md bg-yellow-50 p-4">
                              <div class="flex">
                                <div class="flex-shrink-0">
                                  <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                  </svg>
                                </div>
                                <div class="ml-3">
                                  <h3 class="text-sm font-medium text-yellow-800">No students found.</h3>
                                  <div class="mt-2 text-sm text-yellow-700">
                                    <p>No student has completed course registration in this week.</p>
                                  </div>
                                </div>
                              </div>
                            </div>                        
                          </td>
                        </tr>
                      </template>
                      <template x-for="(student, key) in studentsWithAttendance">
                          <tr>
                              <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                  <span class="inline-flex text-xs font-semibold leading-5 text-gray-800" x-text="key+1"></span>
                              </td>
                              <td class="whitespace-nowrap py-4 pl-1 pr-1 text-sm sm:pl-2">
                                <div class="flex items-center">
                                  <div class="h-10 w-10 flex-shrink-0">
                                      <img class="rounded" x-bind:src="`https://bis.beder.edu.al/content/photos/students/mid/${student.data.photo}`" alt="">
                                  </div>
                                  <div class="ml-4">
                                      <div class="font-medium text-gray-900" x-text="student.data.fullname"></div>
                                      <div class="text-gray-500" x-text="truncateText(student.studyProgramName, 40)"></div>
                                  </div>
                                </div>
                              </td>
                              <template x-if="lectureHoursPerWeek > 0">
                                <template x-for="hour in lectureHoursPerWeek">
                                  <td x-on:click="() => student.attendance.toggle('lecture', hour)" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-blue-100 border border-white': student.attendance.lecture[hour]}">  
                                    <input type="checkbox" x-model="student.attendance.lecture[hour]" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                  </td>
                                </template>
                              </template>
                              <template x-if="seminarHoursPerWeek > 0">
                                <template x-for="hour in seminarHoursPerWeek">
                                  <td x-on:click="() => student.attendance.toggle('seminar', hour)" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-red-100 border border-white': student.attendance.seminar[hour]}">  
                                    <input type="checkbox" x-model="student.attendance.seminar[hour]" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                  </td>
                                </template>
                              </template>
                              <template x-if="labHoursPerWeek > 0">
                                <template x-for="hour in labHoursPerWeek">
                                  <td x-on:click="() => student.attendance.toggle('lab', hour)" class="text-center whitespace-nowrap px-3 py-4 text-sm text-gray-500 hover:cursor-pointer" x-bind:class="{'bg-yellow-100 border border-gray-200': student.attendance.lab[hour]}">  
                                    <input type="checkbox" x-model="student.attendance.lab[hour]" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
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
  </div>

  @section('scripts')
  <script>
    class Student{
      constructor(id, data, attendance = new Attendance(), studyProgramName = ''){
        this.id = id;
        this.data = data;
        this.attendance = attendance;
        this.studyProgramName = studyProgramName;
      }
      withoutData(){
        return {id: this.id, attendance: this.attendance, studyProgramName: this.studyProgramName};
      }
    }

    class AttendanceList{
      constructor(attendances){
        console.log(attendances)
        this.lecture =  attendances?.lecture ?? {};
        this.seminar =  attendances?.seminar ?? {};
        this.lab =  attendances?.lab ?? {};
      }

      toggle(type, hour)
      {
        if(!['lecture', 'seminar', 'lab'].includes(type)) throw new Error(`Invalid type ${type}.`)
        this[type][hour] = !this[type][hour]
      }
    }


    function main() {
        return {
          lectureHoursPerWeek : {{ Js::from($course->lecture_hour_per_week) }},
          seminarHoursPerWeek : {{ Js::from($course->seminar_hour_per_week) }},
          labHoursPerWeek : {{ Js::from($course->lab_hour_per_week) }},
          course: {{ Js::from($course) }},
          week: {{ Js::from($week) }},
          students: {{ Js::from($students) }},
          studentsWithAttendance: {},
          program: {{ $studyProgram ? $studyProgram->id : 'null' }},
          loading: false,
          init(){
            let oldAttendance = {{ Js::from($attendances) }};

            this.lectureHoursPerWeek = Math.ceil(this.lectureHoursPerWeek)
            this.seminarHoursPerWeek = Math.ceil(this.seminarHoursPerWeek)
            this.labHoursPerWeek = Math.ceil(this.labHoursPerWeek)
            this.studentsWithAttendance =  this.students.map(s => {

              const defaultLectures = {}
              const defaultSeminars = {}
              const defaultLabs = {}

              for(let i = 1; i<= Math.ceil(this.lectureHoursPerWeek); i++)
              {
                defaultLectures[i] = false;
              }
              for(let i = 1; i<= Math.ceil(this.seminarHoursPerWeek); i++)
              {
                defaultSeminars[i] = false;
              }
              for(let i = 1; i<= Math.ceil(this.labHoursPerWeek); i++)
              {
                defaultLabs[i] = false;
              }

              const defaultAttendances = {lecture: defaultLectures, seminar: defaultSeminars, lab: defaultLabs};

              const attendances = oldAttendance.find(std => std.student_id === s.id)?.details.reduce((collector, v) => {
                if(v.hour_type === 1) collector.lecture[v.hour_order] = true;
                if(v.hour_type === 2) collector.seminar[v.hour_order] = true;
                if(v.hour_type === 3) collector.lab[v.hour_order] = true;

                return collector;
              }, defaultAttendances) ?? defaultAttendances;

              return new Student(s.id, s, new AttendanceList(attendances), s.study_program.name);
            })
          },
          showStudentsByProgram() {
              const newUrl = this.program === 'null'
                  ? `/course/${this.course.id}/week/${this.week.id}/attendance/show`
                  : `/course/${this.course.id}/week/${this.week.id}/attendance/show/${this.program}`;
              window.location.href = newUrl;
          },
          submit(){
            this.loading = true;
            axios.post('{{ route('course.attendance.store', [$course->id, $week->id]) }}', {
              data: this.studentsWithAttendance
                .map(s => s.withoutData())
              })
              .then(response => {
                  this.loading = false;
                  Swal.fire({
                      toast: true,
                      icon: 'success',
                      position: 'top-end',
                      timer: 2000,
                      background: '#e6ffe6',
                      timerProgressBar: true,
                      showConfirmButton: false,
                      title: response.data.message,
                  })
              })
              .catch(err => console.error(err))
          },
          toggleAllHours(type, hour) {
              const allChecked = this.studentsWithAttendance.every(student => student.attendance[type][hour]);

              this.studentsWithAttendance.forEach(student => {
                  student.attendance[type][hour] = !allChecked;
              });
          },
          truncateText(text, maxLength) {
            return text.length > maxLength ? text.slice(0, maxLength) + '...' : text;
          }
        }; 
      }
  </script>
  @endsection
</x-layout>