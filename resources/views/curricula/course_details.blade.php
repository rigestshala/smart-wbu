<x-layout>
<!-- This example requires Tailwind CSS v2.0+ -->
<div>
    {{-- <div>
      <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $course->name }}</h3>
      <p class="mt-1 max-w-2xl text-sm text-gray-500">Personal details and application.</p>
    </div> --}}

 
 
 
    <!-- This example requires Tailwind CSS v2.0+ -->
{{-- <div class="">
    <div class="mt-4 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Emri i Lëndës</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Kodi</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Tipi</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Semestri</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Leksione</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Seminare</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Lab</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Kredite</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                <tr>
                  <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $course->name }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">{{ $course->code }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">{{ $course->type }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->semester_order }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->lecture_hour_per_week }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->seminar_hour_per_week }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->lab_hour_per_week }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->credit }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $course->ects }}</td>
                </tr>
  
                <!-- More transactions... -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div> --}}

  





   
    <!-- This example requires Tailwind CSS v2.0+ -->
{{-- <div>
    <div class="mt-4 mx-2">
      <dl class="sm:divide-y sm:divide-gray-200">
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Lektori dhe orari i konsultimeve</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">Denard Veshi, PhD</dd>
        </div>
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Asistenti dhe orari i konsultimeve</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">Backend Developer</dd>
        </div>
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Gjuha e kursit</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">margotfoster@example.com</dd>
        </div>
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Niveli i lëndës</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">2</dd>
        </div>
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Përshkrimi</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $course->syllabusAlb->course_desc }}</dd>
        </div>
        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
          <dt class="text-sm font-medium text-gray-500">Objektivat</dt>
          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $course->syllabusAlb->course_objective }}</dd>
        </div>
      </dl>
    </div>
  </div>
</div> --}}


<div class="h-full flex bg-white shadow rounded-lg"  x-data="{ selected: 'general' }" x-cloak>
    <div class="flex flex-col min-w-0 flex-1 overflow-hidden">
      <div class="flex-1 relative z-0 flex overflow-hidden">
        <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none xl:order-last">
          <article>
            <!-- Profile header -->
            {{-- <div>
              <div>
                <img class="h-32 w-full object-cover lg:h-48" src="https://images.unsplash.com/photo-1444628838545-ac4016a5418a?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="">
              </div>
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                  <div class="flex">
                    <img class="h-24 w-24 rounded-full ring-4 ring-white sm:h-32 sm:w-32" src="https://images.unsplash.com/photo-1463453091185-61582044d556?ixlib=rb-=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=8&w=1024&h=1024&q=80" alt="">
                  </div>
                  <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                    <div class="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                      <h1 class="text-2xl font-bold text-gray-900 truncate">Ricardo Cooper</h1>
                    </div>
                    <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                      <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <!-- Heroicon name: solid/mail -->
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                          <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                          <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                        <span>Message</span>
                      </button>
                      <button type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <!-- Heroicon name: solid/phone -->
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                          <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                        </svg>
                        <span>Call</span>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                  <h1 class="text-2xl font-bold text-gray-900 truncate">Ricardo Cooper</h1>
                </div>
              </div>
            </div> --}}
  
            <!-- Tabs -->
            <div class="mt-6 sm:mt-2 2xl:mt-5">
              <div class="border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4">
                  <nav class="-mb-px flex space-x-5" aria-label="Tabs">
                    <a href="#" x-on:click="selected = 'general'"
                        x-bind:class="selected === 'general' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page"> 
                     General 
                    </a>
  
                    <a href="#" x-on:click="selected = 'program'" 
                        x-bind:class="selected === 'program' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page">
                        Program
                    </a>
                    
                    <a href="#" x-on:click="selected = 'outcome'" 
                        x-bind:class="selected === 'outcome' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page">
                        Outcome
                    </a>

                    <a href="#" x-on:click="selected = 'evaluation'" 
                        x-bind:class="selected === 'evaluation' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page">
                        Evaluation
                    </a>

                    <a href="#" x-on:click="selected = 'workload'" 
                        x-bind:class="selected === 'workload' ? 'border-red-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' :
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'"
                        aria-current="page">
                        Workload
                    </a>
                  </nav>
                </div>
              </div>
            </div>
  
            <!-- Description list -->
            <div x-show="selected === 'general'" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 pb-10 max-w-7xl mx-auto px-4">
                  <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Kodi</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->code }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Emri</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->name }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Semestri</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->semester_order }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Leksione</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->lecture_hour_per_week }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Seminare</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->seminar_hour_per_week }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Lab</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->lab_hour_per_week }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">Kredite</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->credit }}</dd>
                      </div>
      
                      <div class="sm:col-span-1">
                      <dt class="text-sm font-medium text-gray-500">ECTS</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ $course->ects }}</dd>
                      </div>
      
                      <div class="sm:col-span-2">
                      <dt class="text-sm font-medium text-gray-500">Përshkrimi</dt>
                      <dd class="mt-1 text-sm text-gray-900 bg-blue-100 rounded-lg p-3 space-y-5">
                        <p>{{ optional($course->syllabusAlb)->course_desc }}</p>
                      </dd>
                      </div>
                      <div class="sm:col-span-2">
                      <dt class="text-sm font-medium text-gray-500">Objektivat</dt>
                      <dd class="mt-1 text-sm text-gray-900 bg-blue-100 rounded-lg p-3 space-y-5">
                              <p>{{ optional($course->syllabusAlb)->course_objective }}</p>
                      </dd>
                      </div>
                  </dl>
                </div>
            </div>

            <div x-show="selected === 'program'" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-90"
              x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-7xl mx-auto px-4">
                  <div>
                    <div class="mt-5 mb-6 border-gray-200">
                      <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-4 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Java</dt>
                            <dd class="mt-1 text-sm text-center text-gray-900 sm:mt-0 sm:col-span-3">Tema</dd>
                        </div>
                        @foreach ($course->syllabusAlb?->outlines ?: [] as $key => $outline)
                        <div class="py-2 sm:py-3 sm:grid sm:grid-cols-4 sm:gap-4">
                          <dt class="text-sm font-medium text-gray-500 bg-slate-200 rounded-lg shadow p-4">{{ $key+1 }}</dt>
                          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-3 bg-blue-100 rounded-lg shadow p-4">{{ $outline->text }}</dd>
                        </div>
                        @endforeach
                      </dl>
                    </div>
                  </div>
                </div>
            </div>
            <div x-show="selected === 'outcome'" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-90"
              x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-7xl mx-auto px-4">
                  <div>
                    <div class="mt-5 mb-6 border-gray-200">
                      <dl class="sm:divide-y sm:divide-gray-200">
                        @foreach ($course->syllabusAlb?->outcomes ?: [] as $key => $outcome)
                        <div class="py-2 sm:py-3 sm:grid sm:grid-cols-4 sm:gap-4">
                          <dt class="text-sm font-medium text-gray-500 bg-slate-200 rounded-lg shadow p-4">{{ $key+1 }}</dt>
                          <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-3 bg-blue-100 rounded-lg shadow p-4">{{ $outcome->text }}</dd>
                        </div>
                        @endforeach
                      </dl>
                    </div>
                  </div>
                </div>
            </div>
            <div x-show="selected === 'evaluation'" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-90"
              x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-7xl mx-auto px-4">
                  <div class="mt-5 border-gray-200">
                    <dl class="divide-y divide-gray-200">
                      <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500"></dt>
                        <dd class="mt-1 flex text-sm  text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow text-sm font-medium text-gray-500">Quantity</span>
                          <span class="flex-grow text-sm font-medium text-gray-500">Percentage</span>
                          <span class="ml-4 flex-shrink-0 text-sm font-medium text-gray-500">
                            Tot. Percent.
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Midterms</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->midterm_count }}</span>
                          <span class="flex-grow">{{ $course->midterm_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->midterm_count * $course->midterm_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Quizzes</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->quiz_count }}</span>
                          <span class="flex-grow">{{ $course->quiz_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->quiz_count * $course->quiz_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Projects</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->project_count }}</span>
                          <span class="flex-grow">{{ $course->project_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->project_count * $course->project_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Term Projects</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->term_project_count }}</span>
                          <span class="flex-grow">{{ $course->term_project_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->term_project_count * $course->term_project_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Laboratory</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->lab_count }}</span>
                          <span class="flex-grow">{{ $course->lab_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->lab_count * $course->lab_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Class Participation</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->attendance_count }}</span>
                          <span class="flex-grow">{{ $course->attendance_percent }}%</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->attendance_count * $course->attendance_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-blue-100 rounded-lg px-2 mb-2">
                        <dt class="text-sm font-medium text-gray-500">Total in-term evaluation percent</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ 100 - $course->final_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-red-100 rounded-lg px-2 mb-2">
                        <dt class="text-sm font-medium text-gray-500">Final exam percent</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->final_percent }}%
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-lime-100 rounded-lg px-2">
                        <dt class="text-sm font-medium text-gray-500">Total in-term evaluation percent</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->final_percent + (100 - $course->final_percent) }}%
                          </span>
                        </dd>
                      </div>
                    </dl>
                  </div>
                </div>
            </div>

            <div x-show="selected === 'workload'" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-90"
              x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-7xl mx-auto px-4">
                  <div class="mt-5 border-gray-200">
                    <dl class="divide-y divide-gray-200">
                      <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500"></dt>
                        <dd class="mt-1 flex text-sm  text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow text-sm font-medium text-gray-500">Quantity</span>
                          <span class="flex-grow text-sm font-medium text-gray-500">Duration (hours)</span>
                          <span class="ml-4 flex-shrink-0 text-sm font-medium text-gray-500">
                            Total (hours)
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Course Duration (Including the exam weeks)</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">16</span>
                          <span class="flex-grow">{{ $course->duration_hours }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ 16 * $course->duration_hours }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Hours for off-the-classroom study</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->off_classrom_study_count }}</span>
                          <span class="flex-grow">{{ $course->off_classrom_study_hour }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->off_classrom_study_count * $course->off_classrom_study_hour }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Duties - Assignments</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->assignment_count }}</span>
                          <span class="flex-grow">{{ $course->assignment_hour }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->assignment_count * $course->assignment_hour }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Midterms</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->midterm_count }}</span>
                          <span class="flex-grow">{{ $course->midterm_hour }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->midterm_count * $course->midterm_hour }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Final examination</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">1</span>
                          <span class="flex-grow">{{ $course->final_hour }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->final_hour }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Other</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow">{{ $course->other_count }}</span>
                          <span class="flex-grow">{{ $course->other_hour }}</span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->other_count * $course->other_hour }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-blue-100 rounded-lg px-2 mb-2">
                        <dt class="text-sm font-medium text-gray-500">Total Work Load</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->total_workload }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-red-100 rounded-lg px-2 mb-2">
                        <dt class="text-sm font-medium text-gray-500">Total Work Load / 25(hours)</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ $course->total_workload / 25 }}
                          </span>
                        </dd>
                      </div>
                      <div class="py-4 sm:grid sm:py-5 sm:grid-cols-3 sm:gap-4 bg-lime-100 rounded-lg px-2">
                        <dt class="text-sm font-medium text-gray-500">ECTS</dt>
                        <dd class="mt-1 flex text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                          <span class="flex-grow"></span>
                          <span class="flex-grow"></span>
                          <span class="ml-4 flex-shrink-0">
                            {{ round($course->total_workload / 25) }}
                          </span>
                        </dd>
                      </div>
                    </dl>
                  </div>
                </div>
            </div>
          </article>
        </main>
        
      </div>
    </div>
  </div>
  
</x-layout>