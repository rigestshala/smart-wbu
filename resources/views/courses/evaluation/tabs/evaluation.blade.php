<x-card>
    <div class="px-5 pt-4">
        <template x-if="!courseIsThesis">
            <div class="flex p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                  <span class="font-medium">{{ __('Here you can determine the amount of exams, projects and other activities to be completed by students along with the corresponding percentage.') }}</span>
                </div>
            </div>
        </template>
        <template x-if="courseIsThesis">
            <div class="flex p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                  <span class="font-medium">Kjo lëndë është tezë dhe vlerësimi përkatës është i detyruar të jetë me një provim final.</span>
                </div>
            </div>
        </template>
        <div class="flex flex-row justify-between items-center border-b border-gray-300 w-full pb-2">
            <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">In-term Studies</p></div>
            <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Quantity</p></div>
            <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Percentage</p></div>
            <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Tot. Percent.</p></div>
        </div>
        <div class="flex flex-row justify-between items-center w-full border-b border-gray-100 py-3">
            <div class="w-4/12"><p class="text-gray-600 text-xs sm:text-sm w-full">Midterms</p></div>
            <div class="w-2/12 flex items-center">
                <select x-model="evaluation.midterm.quantity" x-bind:disabled="courseIsThesis" name="midterm_count" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5">
                    <template x-for="i in 11">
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
                    <template x-for="i in 11">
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
    </div>
</x-card>
