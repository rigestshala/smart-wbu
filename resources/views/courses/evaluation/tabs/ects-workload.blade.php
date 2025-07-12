<x-card>
   <div class="px-5 pt-8">
        <div class="flex p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">{{ __('1 ECTS is equivalent to 25 hours spent by the student. Here you should approximate the hours spent by the student for each of the activities to be evaluated. The total number of hours spent on the subject, if divided by 25, must be equal to the number of ECTS that the subject has.') }}</span>
            </div>
        </div>
       <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full pb-2">
           <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Activities</p></div>
           <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Quantity</p></div>
           <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Duration (hours)</p></div>
           <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Total (hours)</p></div>
       </div>
       <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Course Duration (Including the exam weeks)</p></div>
           <div class="w-2/12">
               <input type="number" x-model="workload.course.quantity" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12">
            <input type="number" x-model="workload.course.duration" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.course.hours"></p></div>
       </div>

       <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Hours for off-the-classroom study</p></div>
           <div class="w-2/12">
            <input type="number" x-model="workload.class_study.quantity" x-bind:value="workload.class_study.quantity" name="off_classroom_study_count" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12">
               <select x-model="workload.class_study.duration" name="off_classroom_study_hour" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 51">
                       <option x-bind:value="i-1" x-bind:selected="i-1 == workload.class_study.duration" x-text="i-1"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.class_study.hours"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Duties - Assignments</p></div>
           <div class="w-2/12">
            <input type="number" x-model="workload.duty.quantity" x-bind:value="workload.duty.quantity" name="assignment_count" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12">
               <select x-model="workload.duty.duration" name="assignment_hour" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 51">
                       <option x-bind:value="i-1" x-bind:selected="i-1 == workload.duty.duration" x-text="i-1"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.duty.hours"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Midterms</p></div>
           <div class="w-2/12">
            <input type="number" value="1" x-model="workload.midterm.quantity" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12">
               <select x-model="workload.midterm.duration" name="midterm_hour" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 51">
                       <option x-bind:value="i-1" x-bind:selected="i-1 == workload.midterm.duration" x-text="i-1"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.midterm.hours"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Final examination</p></div>
           <div class="w-2/12">
            <input type="number" value="1" x-model="workload.final_examination.quantity" disabled class="bg-gray-200 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5 cursor-not-allowed">
           </div>
           <div class="w-2/12">
               <select x-model="workload.final_examination.duration" name="final_hour" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 50">
                       <option x-bind:value="i" x-bind:selected="i == workload.final_examination.duration" x-text="i"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.final_examination.hours"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center w-full border-b border-gray-300 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Other</p></div>
           <div class="w-2/12">
               <select x-model="workload.other.quantity" name="other_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 51">
                       <option x-bind:value="i-1" x-bind:selected="i-1 == workload.other.quantity" x-text="i-1"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12">
               <select x-model="workload.other.duration" name="other_hour" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                   <template x-for="i in 51">
                       <option x-bind:value="i-1" x-bind:selected="i-1 == workload.other.duration" x-text="i-1"></option>
                   </template>
               </select>
           </div>
           <div class="w-2/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="workload.other.hours"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full border-b border-gray-300 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total Work Load</p></div>
           <div class="w-2/12"></div>
           <div class="w-2/12"></div>
           <div class="w-2/12"><p class="text-gray-600 font-bold text-xs sm:text-sm w-full" x-text="workload.total"></p></div>
       </div>
       <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full border-b border-gray-300 py-3">
           <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total Work Load / 25(hours)</p></div>
           <div class="w-2/12"></div>
           <div class="w-2/12"></div>
           <div class="w-2/12">
                <p :class="{'text-gray-600 font-bold text-xs sm:text-sm w-full': workload.isValid(),
                            'text-red-600 font-bold text-xs sm:text-sm w-full': !workload.isValid()}" 
                            x-text="workload.roundedTotalHours +' ('+workload.totalOverHours+')'">
                </p>
            </div>
       </div>
       <div class="flex flex-row justify-between items-center w-full mt-3">
           <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">ECTS</p></div>
           <div class="w-2/12"></div>
           <div class="w-2/12"></div>
           <div class="w-2/12"><p class="text-gray-600 font-bold text-xs sm:text-sm w-full" x-text="course_ects"></p></div>
       </div>
   </div>
</x-card>
