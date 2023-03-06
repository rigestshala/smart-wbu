<div x-data="load()">
  <div class="bg-lime-100 shadow-lg rounded-lg px-4 py-6">
    <form action="{{ route('semester.index') }}" method="POST">
      @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <select id="location" name="name_en" x-model="selectedSemesterName" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
              <template x-if="!selectedSemesterName">
                <option selected disabled>Select Name</option>
              </template>
              <template x-for="semester in availableSemesters">
                <option x-text="semester.name_en" x-bind:value="semester.name_en"></option>
              </template>
          </select>
          <select id="location" name="type" x-model="selectedSemesterType" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
              <template x-if="!selectedSemesterType">
                <option selected disabled>Select Type</option>
              </template>
              <template x-for="semester in availableSemesters">
                <option x-text="semester.type" x-bind:value="semester.type"></option>
              </template>
          </select>
          <div>
            <input type="number" name="week_count" placeholder="Week Count" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div>
                <div class="relative w-full">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                  </div>
                  <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="start_date" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Select start date">
                </div>
                @error('start_date')
                    <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                @enderror
            </div>
            <div>
              <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                  <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                </div>
                <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="end_date" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Select end date">
              </div>
              @error('end_date')
                    <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
              @enderror
            </div>
            <div>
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
      selectedSemesterName: null,
      selectedSemesterType: null,
    }
  }
</script>
@endpush