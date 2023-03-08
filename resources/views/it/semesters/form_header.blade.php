<div x-data="load()">
  @if ($errors->any())
      <div x-data="{
          open:{{ $errors->any() }},
          errors: {{ Js::from($errors->all()) }}
          }" x-cloak>
          <div x-show="open" class="rounded-lg bg-red-200 p-4 mb-2">
              <div class="flex">
                  <div class="flex-shrink-0">
                      <button @click="open=false">
                          <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                          </svg>
                      </button>
                  </div>
                  <div class="ml-3">
                      <h3 class="text-sm font-medium text-red-800">There were {{ $errors->count() }} errors with your submission</h3>
                      <div class="mt-2 text-sm text-red-700">
                      <ul role="list" class="list-disc pl-5 space-y-1">
                          <template x-for="error in errors">
                              <li x-text="error"></li>
                          </template>
                      </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  @endif
  <div class="bg-gray-200 shadow-lg rounded-lg px-4 py-6">
    <form action="{{ route('semester.index') }}" method="POST">
      @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <select name="number" x-model="selectedSemesterNumber" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
              <template x-if="!selectedSemesterNumber">
                <option selected disabled>Semester Name</option>
              </template>
              <template x-for="semester in availableSemesters">
                <option x-text="semester.name_en" x-bind:value="semester.number"></option>
              </template>
          </select>

          <div>
            <input type="hidden" name="type" x-bind:value="semesterType">
            <input type="text" x-bind:value="semesterType" name="type" placeholder="Semester Type" disabled class="mt-1 hover:cursor-not-allowed block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>

          <div>
            <input type="hidden" name="week_count" x-bind:value="weekCount">
            <input type="number" x-bind:value="weekCount" name="week_count" placeholder="Week Count" disabled class="mt-1 hover:cursor-not-allowed block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-10 gap-4 mt-4">
            <div class="sm:col-span-5 lg:col-span-2">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                      @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="start_date_bachelor" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Start Date Bachelor">
                </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
              <div class="relative w-full">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                  </div>
                  <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="end_date_bachelor" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="End Date Bachelor">
              </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
                <div class="relative w-full">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                  </div>
                  <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="start_date_master" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Start Date Master">
                </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
              <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                  @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                </div>
                <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="end_date_master" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="End Date Master">
              </div>
            </div>
            <div class="sm:col-span-10 lg:col-span-2">
              <button type="submit" class="w-full px-3 py-2.5 text-center border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-lime-600 hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500">Add Semester</button>
            </div>
        </div>
    </form>
  </div>
</div>
@push('scripts')
<script>
  function load(){
    return {
      availableSemesters: {{ Js::from($availableSemesters) }},
      selectedSemesterNumber: null,
      selectedSemesterType: null,
      fallNumber: 1,
      springNumber: 2,
      summerNumber: 3,
      additionalExamsNumber: 4,
      resitExamsNumber: 5,
      expanded: false,
      semesterType(){
        if (this.selectedSemesterNumber == this.fallNumber || this.selectedSemesterNumber == this.springNumber) {
            return 'normal';
        }else if (this.selectedSemesterNumber == this.summerNumber) {
            return 'summer';
        }else if (this.selectedSemesterNumber == this.additionalExamsNumber || this.selectedSemesterNumber == this.resitExamsNumber){
            return 'other';
        }else{
          return null;
        }
      },
      weekCount(){
        if (this.selectedSemesterNumber == this.fallNumber || this.selectedSemesterNumber == this.springNumber) {
            return 16;
        }else if (this.selectedSemesterNumber == this.summerNumber) {
            return 7;
        }else if (this.selectedSemesterNumber == this.additionalExamsNumber || this.selectedSemesterNumber == this.resitExamsNumber){
            return 1;
        }else{
          return null;
        }
      }
    }
  }
</script>
@endpush