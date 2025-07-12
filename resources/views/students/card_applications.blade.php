<x-layout>

<div x-data="commandPalette()" 
  @keydown.window.escape="isOpen = false" 
  @click.away="isOpen = false"
  @keydown.window="handleKeydown($event)" 
  class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 md:p-20"
  x-show="isOpen" 
  role="dialog" 
  aria-modal="true">

  <!-- Background overlay -->
  <div x-show="isOpen" 
      class="fixed inset-0 bg-gray-500 bg-opacity-25 transition-opacity" 
      aria-hidden="true"
      x-transition:enter="ease-out duration-300"
      x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-100"
      x-transition:leave="ease-in duration-200"
      x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0">
  </div>

  <!-- Command palette -->
  <div x-show="isOpen"
    class="mx-auto max-w-2xl transform divide-y divide-gray-500 divide-opacity-10 overflow-hidden rounded-xl bg-white bg-opacity-80 shadow-2xl ring-1 ring-black ring-opacity-5 backdrop-blur backdrop-filter transition-all"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95">

    <div class="relative">
      <!-- Search icon -->
      <svg class="pointer-events-none absolute top-3.5 left-4 h-5 w-5 text-gray-900 text-opacity-40" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
      </svg>
      <!-- Search input -->
      <input type="text" class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-gray-900 placeholder-gray-500 focus:ring-0 sm:text-sm" placeholder="Search..." @keydown.enter="isOpen = false">
    </div>

    <!-- Recent searches -->
    <ul class="max-h-80 scroll-py-2 divide-y divide-gray-500 divide-opacity-10 overflow-y-auto">
      <li class="p-2">
        <h2 class="mt-4 mb-2 px-3 text-xs font-semibold text-gray-900">Recent searches</h2>
        <ul class="text-sm text-gray-700">
          <li class="group flex cursor-default select-none items-center rounded-md px-3 py-2">
            <svg class="h-6 w-6 flex-none text-gray-900 text-opacity-40" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            <span class="ml-3 flex-auto truncate">Workflow Inc. / Website Redesign</span>
          </li>
        </ul>
      </li>
    </ul>

    <!-- Quick actions -->
    <ul class="max-h-96 overflow-y-auto p-2 text-sm text-gray-700">
      <li class="group flex cursor-default select-none items-center rounded-md px-3 py-2">
        <svg class="h-6 w-6 flex-none text-gray-900 text-opacity-40" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <span class="ml-3 flex-auto truncate">Add new file...</span>
        <span class="ml-3 flex-none text-xs font-semibold text-gray-500"><kbd class="font-sans">⌘</kbd><kbd class="font-sans">N</kbd></span>
      </li>
    </ul>

    <!-- Empty state -->
    <div class="py-14 px-6 text-center sm:px-14">
      <svg class="mx-auto h-6 w-6 text-gray-900 text-opacity-40" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
      </svg>
      <p class="mt-4 text-sm text-gray-900">We couldn't find any projects with that term. Please try again.</p>
    </div>
  </div>
</div>

<script>
function commandPalette() {
  let shiftPressedTime = 0;

  return {
    isOpen: false,

    // Function to handle key presses
    handleKeydown(event) {
      if (event.key === 'Shift') {
        const now = new Date().getTime();
        // Check if two Shift presses occur within 500 milliseconds
        if (now - shiftPressedTime < 500) {
          this.isOpen = true;
        }
        shiftPressedTime = now;
      }
    }
  }
}
</script>






  <div x-data="{ open: @json($open) }" x-cloak>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">
          Card applications
          @if ($isActive)
            <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Active</span>
          @else
            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-yellow-300 border border-yellow-300">Inactive</span>
          @endif
        </h1>        
        <p class="text-sm text-gray-700">From <span class="font-medium italic">{{ $dates['start_date'] }}</span> to <span class="font-medium italic">{{ $dates['end_date'] }}</span></p>
      </div>
      <div class="sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" @click="open = true" class="inline-flex items-center justify-center rounded-md border border-transparent bg-lime-500 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-lime-400 focus:ring-offset-2 sm:w-auto">Set Dates</button>
        <a href="{{ route('export.card.applications') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Export</a>
      </div>
    </div>
    <div class="mt-2 flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                  <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Nr</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Name</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Personal No</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Birthplace</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</th>
                  <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                  <th scope="col" class="relative whitespace-nowrap py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Details</span>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($cardApplications as $application)
                <tr>
                  <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $loop->iteration }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">{{ $application->student->first_name }} {{ $application->student->father_name }} {{ $application->student->last_name }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">{{ $application->student->email }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $application->student->id_personal_number }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $application->student->birthplaceCountry->name }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $application->student->phone }}</td>
                  <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $application->student->studyProgram->truncated_name }}</td>
                  <td class="relative whitespace-nowrap py-2 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Details<span class="sr-only">, AAPS0L</span></a>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="8" class="whitespace-nowrap py-2 text-sm text-gray-500 text-center">No applications found.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal with Alpine.js -->
    <div
      x-show="open"
      class="fixed z-10 inset-0 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div
          x-show="open"
          x-transition:enter="ease-out duration-300"
          x-transition:enter-start="opacity-0"
          x-transition:enter-end="opacity-100"
          x-transition:leave="ease-in duration-200"
          x-transition:leave-start="opacity-100"
          x-transition:leave-end="opacity-0"
          class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
          aria-hidden="true"
        ></div>

        <!-- Trick the browser to center the modal -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div
          x-show="open"
          x-transition:enter="ease-out duration-300"
          x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave="ease-in duration-200"
          x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full sm:p-6"
        >
          <div>
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
              <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-5">
              <form action="{{ route('updateCardApplicationDates') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="start-date" class="block text-sm text-left font-medium leading-6 text-gray-900">
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="start_date" id="start-date" value="{{ old('start_date', $dates['start_date']) }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="Start Date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                    </div>
                    @error('start_date')
                        <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="end-date" class="block text-sm text-left font-medium leading-6 text-gray-900">
                        End Date <span class="text-red-500">*</span>
                    </label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            @svg('icons/calendar-icon', 'w-5 h-5 text-gray-500 dark:text-gray-400')
                        </div>
                        <input name="end_date" id="end-date" value="{{ old('end_date', $dates['end_date']) }}" datepicker datepicker-format="yyyy-mm-dd" type="text" autocomplete="off" placeholder="End Date" class="pl-10 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" required>
                    </div>
                    @error('end_date')
                        <span class="text-xs text-red-500 font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-5 sm:mt-8 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3">
                    <button type="submit" class="inline-flex w-full justify-center rounded-md bg-lime-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-lime-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-lime-600 sm:col-start-2">Submit</button>
                    <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
