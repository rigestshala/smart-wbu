<div class="px-4 sm:px-0">
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Title</th>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Appointment</th>
                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Employment type</th>
                  <th scope="col" class="py-3.5 text-left text-sm font-semibold text-gray-900"></th>
                  <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white">
                  @foreach($personnel as $p)
                      <tr>
                      <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $p->title }}</td>
                      <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                          <div class="flex items-center">
                          <div class="h-10 w-10 flex-shrink-0">
                              @if ($p->photo)
                                {{-- <img src="/photo/personnel/{{ $p->photo }}.mid" class="rounded h-12 w-10" alt="photo"> --}}
                                <img src="https://bis.beder.edu.al/content/photos/personnel/mid/{{ $p->photo }}" class="rounded h-12 w-10 user-image hover:cursor-pointer" alt="photo">  
                              @else
                                    @svg('icons/avatar', 'h-11 w-10 rounded text-gray-50 bg-blue-200')
                              @endif
                          </div>
                          <div class="ml-4">
                              <div class="font-medium text-gray-900">{{ $p->fullname }}</div>
                              <div class="text-gray-500">{{ $p->email }}</div>
                          </div>
                          </div>
                      </td>
                      <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          @if ($p->hasActiveAppointment)
                              <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">Active</span>
                          @else
                              <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">Inactive</span>
                          @endif
                      </td>
                      <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                          @if ($p->employment_type)
                              <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">Full time</span>
                          @else
                              <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs font-semibold leading-5 text-yellow-800">Part time</span>
                          @endif
                      </td>
                      <td class="whitespace-nowrap text-sm text-gray-500">
                        <a href="{{ route('personnel.coursesOverYears', $p->id) }}" target="blank" class="text-blue-600 hover:text-blue-900 hover:underline">View courses</a>
                      </td>
                      <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                          <a href="{{ route('personnel.show', $p->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                      </td>
                      </tr>
                  @endforeach
              </tbody>
            </table>
            @if ($personnel->total() == 0)
             <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">
              <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
              <span class="sr-only">Info</span>
              <div>
                <span class="font-medium">Warning alert!</span> No personnel found with this combination of query. Change a few things up and try again.
              </div>
            </div>
            @endif
            @if($personnel->total() > 20)
            <div class="p-5">
                {{ $personnel->links() }}
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
</div>