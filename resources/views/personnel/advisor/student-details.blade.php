<x-layout>
    <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none xl:order-last">
        <article>
          <div>
            <div>
              <img class="h-32 w-full rounded-2xl object-cover lg:h-48" src="{{ asset('gray-bg.jpg') }}" alt="">
            </div>
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
              <div class="-mt-12 sm:-mt-16 sm:flex sm:items-end sm:space-x-5">
                <div class="flex">
                  <img class="h-24 w-24 rounded-full ring-4 ring-white sm:h-32 sm:w-32 user-image hover:cursor-pointer" src="https://bis.beder.edu.al/content/photos/students/mid/{{ $student->photo }}" alt="">
                </div>
                <div class="mt-6 sm:flex-1 sm:min-w-0 sm:flex sm:items-center sm:justify-end sm:space-x-6 sm:pb-1">
                  <div class="sm:hidden 2xl:block mt-6 min-w-0 flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 truncate">
                     {{ $student->fullname }}
                    </h1>
                  </div>
                  <div class="mt-6 flex flex-col justify-stretch space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4">
                    <a href="mailto: {{ $student->email }}" type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" x-description="Heroicon name: solid/mail" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        <span>Message</span>
                    </a>
                    <a href="tel:{{ $student->phone }}" type="button" class="inline-flex justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" x-description="Heroicon name: solid/phone" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                        </svg>
                        <span>Call</span>
                    </a>
                  </div>
                </div>
              </div>
              <div class="hidden sm:block 2xl:hidden mt-6 min-w-0 flex-1">
                <h1 class="text-2xl font-bold text-gray-900 truncate">
                  Ricardo Cooper
                </h1>
              </div>
            </div>
          </div>

          <!-- Tabs -->
        <div x-data="{ selected: 'profile' }" x-cloak>
            <div  class="mt-6 sm:mt-2 2xl:mt-5">
                <div class="border-b border-gray-200">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a href="#profile" x-on:click="selected = 'profile'"
                            x-bind:class="selected === 'profile' ? 
                                'border-pink-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' : 
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'">
                            Profile
                        </a>
                    
                        <a href="#failedCourses" x-on:click="selected = 'failedCourses'" 
                             x-bind:class="selected === 'failedCourses' ? 
                                'border-pink-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' : 
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'">
                            Failed Courses
                        </a>
                    
                        <a href="#transcript" x-on:click="selected = 'transcript'"
                            x-bind:class="selected === 'transcript' ? 
                                'border-pink-500 text-gray-900 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm' : 
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'">
                            Transcript
                        </a>
                    </nav>
                </div>
                </div>
            </div>

            <!-- profile -->
            <div x-show="selected === 'profile'" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Phone
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->phone }}
                        </dd>
                        </div>
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Email
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                        {{ $student->email }}
                        </dd>
                        </div>

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                            Student Number
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->number }}
                            </dd>
                        </div>
                        
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">
                            Registration Date
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->reg_date->format('d F Y') }}
                            </dd>
                        </div>
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Department
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->studyProgram->department->name }}
                        </dd>
                        </div>
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Program
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                        {{ $student->studyProgram->name }}
                        </dd>
                        </div>
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Academic Advisor
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->advisor->personnel->fullname }}
                        </dd>
                        </div>
                    
                        <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">
                            Birthday
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $student->birthdate->format('d F Y') }}
                        </dd>
                        </div>
                    
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">
                        About
                        </dt>
                        <dd class="mt-1 max-w-prose text-sm text-gray-900 space-y-5">
                        
                            <p>Tincidunt quam neque in cursus viverra orci, dapibus nec tristique. Nullam ut sit dolor consectetur urna, dui cras nec sed. Cursus risus congue arcu aenean posuere aliquam.</p>
                            <p>Et vivamus lorem pulvinar nascetur non. Pulvinar a sed platea rhoncus ac mauris amet. Urna, sem pretium sit pretium urna, senectus vitae. Scelerisque fermentum, cursus felis dui suspendisse velit pharetra. Augue et duis cursus maecenas eget quam lectus. Accumsan vitae nascetur pharetra rhoncus praesent dictum risus suspendisse.</p>
            
                        </dd>
                    </div>
                    </dl>
                </div>
            </div>


            <div x-show="selected === 'failedCourses'" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-gray-100 py-1">
                        <div class="mx-auto max-w-7xl">
                            <div class="px-4 sm:px-0">
                                <div class="mt-2 flex flex-col">
                                <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                                        <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gray-50">
                                            <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Title</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                <span class="sr-only">Edit</span>
                                            </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Lindsay Walton</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Front-end Developer</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">lindsay.walton@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Lindsay Walton</span></a>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Courtney Henry</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Designer</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">courtney.henry@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Admin</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Courtney Henry</span></a>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Tom Cook</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Director, Product Development</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">tom.cook@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Tom Cook</span></a>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Whitney Francis</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Copywriter</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">whitney.francis@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Admin</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Whitney Francis</span></a>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Leonard Krasner</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Senior Designer</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">leonard.krasner@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Owner</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Leonard Krasner</span></a>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Floyd Miles</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Principal Designer</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">floy.dmiles@example.com</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Floyd Miles</span></a>
                                                </td>
                                            </tr>
                                            
                                        </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div x-show="selected === 'transcript'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="mt-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-gray-100 py-2">
                        <div class="mx-auto max-w-7xl">
                          
                      <div class="px-4 sm:px-0">
                        <div class="mt-1 flex flex-col">
                          <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                              <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                                <table class="min-w-full">
                                    <thead class="bg-white">
                                        <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Title</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Edit</span>
                                        </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                    
                                      <tr class="border-t border-gray-200">
                                        <th colspan="5" scope="colgroup" class="bg-gray-50 px-4 py-2 text-left text-sm font-semibold text-gray-900 sm:px-6">2021-2022 / Fall</th>
                                      </tr>
                                      
                                        <tr class="border-t border-gray-300">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Lindsay Walton</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Front-end Developer</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">lindsay.walton@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Lindsay Walton</span></a>
                                          </td>
                                        </tr>
                                      
                                        <tr class="border-t border-gray-200">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Courtney Henry</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Designer</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">courtney.henry@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Admin</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Courtney Henry</span></a>
                                          </td>
                                        </tr>
                                      
                                    
                                      <tr class="border-t border-gray-200">
                                        <th colspan="5" scope="colgroup" class="bg-gray-50 px-4 py-2 text-left text-sm font-semibold text-gray-900 sm:px-6">Transcript Totals</th>
                                      </tr>
                                      
                                        <tr class="border-t border-gray-300">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Tom Cook</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Director, Product Development</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">tom.cook@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Tom Cook</span></a>
                                          </td>
                                        </tr>
                                      
                                        <tr class="border-t border-gray-200">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Whitney Francis</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Copywriter</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">whitney.francis@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Admin</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Whitney Francis</span></a>
                                          </td>
                                        </tr>
                                      
                                        <tr class="border-t border-gray-200">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Leonard Krasner</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Senior Designer</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">leonard.krasner@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Owner</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Leonard Krasner</span></a>
                                          </td>
                                        </tr>
                                      
                                        <tr class="border-t border-gray-200">
                                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">Floyd Miles</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Principal Designer</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">floy.dmiles@example.com</td>
                                          <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Member</td>
                                          <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Floyd Miles</span></a>
                                          </td>
                                        </tr>
                                    
                                    </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    
                        </div>
                      </div>
                </div>
            </div>
        </div>

          <!-- Random students list -->
          <div class="mt-8 max-w-5xl mx-auto px-4 pb-12 sm:px-6 lg:px-8">
            <h2 class="text-sm font-medium text-gray-500">Other students</h2>
            <div class="mt-1 grid grid-cols-1 gap-4 sm:grid-cols-2">
              @foreach ($randomStudents as $student)
                <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-pink-500">
                  <div class="flex-shrink-0">
                    <img class="h-10 w-10 rounded-full" src="https://bis.beder.edu.al/content/photos/students/orig/{{ $student->photo }}" alt="">
                  </div>
                  <div class="flex-1 min-w-0">
                    <a href="{{ route('advisor.student.details', $student->id) }}" class="focus:outline-none">
                      <span class="absolute inset-0" aria-hidden="true"></span>
                      <p class="text-sm font-medium text-gray-900">
                       {{ $student->fullname }}
                      </p>
                      <p class="text-sm text-gray-500 truncate">
                       {{ $student->studyProgram->name }}
                      </p>
                    </a>
                  </div>
                </div>
              @endforeach

            </div>
          </div>
        </article>
      </main>
</x-layout>