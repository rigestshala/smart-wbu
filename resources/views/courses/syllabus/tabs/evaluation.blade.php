<x-card>
    <template x-if="courseIsThesis">
        <div class="rounded-md bg-blue-100 py-[230px] px-4 mt-8 mx-6">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
              </div>
              <div class="ml-3">
                <h3 class="text-sm sm:text-base font-medium text-blue-800">{{ __('AttentionNeeded') }}</h3>
                <div class="text-sm sm:text-base mt-2 text-blue-700">
                  <p>{!! __('This course is a <strong><i>thesis</i></strong>, and its evaluation will be conducted automatically through a <strong>final exam</strong>.') !!}</p>
                  <p>{{ __('Please proceed to the Workload tab to finalize the evaluation system for this course.') }}</p>
                </div>
              </div>
            </div>
        </div>
    </template>
    <template x-if="!courseIsThesis">
        <div class="px-5 pt-8">
            <div class="flex p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">{{ __('Here you can determine the amount of exams, projects and other activities to be completed by students along with the corresponding percentage.') }}</span>
                </div>
            </div>
            <div class="flex flex-row justify-between items-center border-b border-gray-300 w-full pb-2">
                <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">In-term Studies</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Quantity</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Percentage</p></div>
                <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Tot. Percent.</p></div>
            </div>

            <template x-for="(component, componentKey) in evaluationComponents">
                <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                    <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="component.label"></p></div>
                    <div class="w-2/12 flex items-center">
                        <select x-model.number="component.quantity" x-bind:disabled="courseIsThesis" :name="`${componentKey}_count`" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                            <template x-for="i in component.maxQuantity+1">
                                <option x-bind:value="i-1" x-bind:selected="i-1 == component.quantity" x-text="i-1"></option>
                            </template>
                        </select>
                    </div>
                    <div class="w-2/12">
                        <input type="number" x-model.number="component.percentage" step="0.1" x-bind:disabled="courseIsThesis" x-bind:name="`${componentKey}_percent`" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <!-- <select x-model.number="component.percentage" x-bind:disabled="courseIsThesis" x-bind:name="`${componentKey}_percent`" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                            <template x-for="i in 101">
                                <option x-bind:value="i-1" x-bind:selected="i-1 == component.percentage" x-text="i-1 +'%'"></option>
                            </template>
                        </select> -->
                    </div>
                    <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="`${component.quantity * component.percentage || 0}%`"></p></div>
                </div>
            </template>
            <div class="flex flex-row justify-between items-center w-full mt-3">
                <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total</p></div>
                <div class="w-4/12 text-right">
                    <template x-if="!evaluation.isValid()">
                        <p class="text-red-600 font-bold text-xs sm:text-sm w-full">CANNOT SUBMIT IF TOTAL IS NOT 100%</p>
                    </template>
                    <template x-if="evaluation.isValid()">
                        <p class="text-green-600 font-bold text-xs sm:text-sm w-full">EVALUATION COMPONENTS ARE VALID</p>
                    </template>
                </div>
                <div class="w-2/12 flex items-center gap-2">
                    <p :class="evaluation.isValid() ? 'text-green-600 font-bold text-xs sm:text-sm w-full' : 'text-red-600 font-bold text-xs sm:text-sm w-full'" x-text="`${evaluation.total}%`"></p>
                </div>
            </div>

            {{-- 
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Midterms</p></div>
                <div class="w-2/12 flex items-center">
                    <select x-model="evaluation.midterm.quantity" x-bind:disabled="courseIsThesis" name="midterm_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 2">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.midterm.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.midterm.percentage" x-bind:disabled="courseIsThesis" name="midterm_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.midterm.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.midterm.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                <div class="w-4/12">
                    <p class="text-gray-600 text-xs sm:text-sm w-full">Quizzes</p>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.quiz.quantity" x-bind:disabled="courseIsThesis" name="quiz_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 11">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.quiz.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.quiz.percentage" x-bind:disabled="courseIsThesis" name="quiz_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.quiz.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.quiz.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Projects</p></div>
                <div class="w-2/12">
                    <select x-model="evaluation.project.quantity" x-bind:disabled="courseIsThesis" name="project_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 11">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.project.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.project.percentage" x-bind:disabled="courseIsThesis" name="project_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.project.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.project.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Term Projects</p></div>
                <div class="w-2/12">
                    <select x-model="evaluation.term_project.quantity" x-bind:disabled="courseIsThesis" name="term_project_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 11"> 
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.term_project.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.term_project.percentage" x-bind:disabled="courseIsThesis" name="term_project_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.term_project.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.term_project.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Laboratory</p></div>
                <div class="w-2/12">
                    <select x-model="evaluation.lab.quantity" x-bind:disabled="courseIsThesis" name="lab_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 2">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.lab.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.lab.percentage" x-bind:disabled="courseIsThesis" name="lab_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.lab.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.lab.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center w-full border-b border-gray-300 py-3">
                <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Class Participation</p></div>
                <div class="w-2/12">
                    <select x-model="evaluation.class_participation.quantity" x-bind:disabled="courseIsThesis" name="attendance_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 2">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.class_participation.quantity" x-text="i-1"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12">
                    <select x-model="evaluation.class_participation.percentage" x-bind:disabled="courseIsThesis" name="attendance_percent" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                        <template x-for="i in 101">
                            <option x-bind:value="i-1" x-bind:selected="i-1 == evaluation.class_participation.percentage" x-text="i-1 +'%'"></option>
                        </template>
                    </select>
                </div>
                <div class="w-2/12"><p class="text-gray-600 text-xs sm:text-sm w-full" x-text="evaluation.class_participation.tot_percent_text"></p></div>
            </div>
            <div class="flex flex-row justify-between items-center border-b border-gray-300 w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total in-term evaluation percent</p></div>
                <div class="w-2/12"></div>
                <div class="w-2/12"></div>
                <div class="w-2/12">
                    <p :class="{
                        'text-red-600 font-bold text-xs sm:text-sm w-full': !evaluation.isValid(), 
                        'text-gray-600 font-bold text-xs sm:text-sm w-full': evaluation.isValid()
                        }" x-text="evaluation.total + '%'">
                    </p>
                </div>
            </div>
            <div class="flex flex-row justify-between items-center border-b border-gray-300 w-full border-b border-gray-100 py-3">
                <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Final exam percent</p></div>
                <div class="w-2/12"></div>
                <div class="w-2/12"></div>
                <div class="w-2/12">
                    <template x-if="!evaluation.isValid()">
                        <p class="text-red-600 font-bold text-xs sm:text-sm w-full">!ERROR!</p>
                    </template>
                    <template x-if="evaluation.isValid()">
                        <p class="text-gray-600 font-bold text-xs sm:text-sm w-full" x-text="evaluation.finalExamPercent + '%'"></p>
                    </template>
                </div>
            </div>
            <div class="flex flex-row justify-between items-center w-full mt-3">
                <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total</p></div>
                <div class="w-2/12"></div>
                <div class="w-2/12"></div>
                <div class="w-2/12">
                    <template x-if="!evaluation.isValid()">
                        <p class="text-red-600 font-bold text-xs sm:text-sm w-full">!ERROR!</p>
                    </template>
                    <template x-if="evaluation.isValid()">
                        <p class="text-gray-600 font-bold text-xs sm:text-sm w-full">100%</p>
                    </template>
                </div>
            </div>
            --}}
        </div>
    </template>
</x-card>
