<div>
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
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Semester name" autocomplete="off" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>

          <div>
            <input type="text" name="name_en" value="{{ old('name_en') }}" placeholder="Semester name english" autocomplete="off" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>

          <div>
            <input type="text" name="type" value="{{ old('type') }}" placeholder="Semester type (normal, summer, other)" autocomplete="off" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>

          <div>
            <input type="number" name="week_count" value="16" placeholder="Week count" autocomplete="off" class="mt-1 block w-full py-1.5 md:py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg">
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-10 gap-4 mt-4">
            <div class="sm:col-span-5 lg:col-span-2">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                      @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                    </div>
                    <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="start_date_bachelor" value="{{ old('start_date_bachelor') }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Start date bachelor">
                </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
              <div class="relative w-full">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                  </div>
                  <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="end_date_bachelor" value="{{ old('end_date_bachelor') }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="End date bachelor">
              </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
                <div class="relative w-full">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                  </div>
                  <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="start_date_master" value="{{ old('start_date_master') }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="Start date master">
                </div>
            </div>
            <div class="sm:col-span-5 lg:col-span-2">
              <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                  @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                </div>
                <input datepicker datepicker-autohide datepicker-format="yyyy-mm-dd" name="end_date_master" value="{{ old('end_date_master') }}" type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 _dark:focus:border-blue-500" placeholder="End date master">
              </div>
            </div>
            <div class="sm:col-span-10 lg:col-span-2">
              <button type="submit" class="w-full px-3 py-2.5 text-center border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-lime-600 hover:bg-lime-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500">Add Semester</button>
            </div>
        </div>
    </form>
  </div>
</div>
