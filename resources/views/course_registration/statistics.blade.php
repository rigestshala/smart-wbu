<x-layout>
<div>
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Course Registration Statistics</h1>
        <p class="mt-1 text-sm text-gray-700">For {{ app('currentSemester')->name_en }} semester </p>
      </div>
      {{-- <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Print</button>
      </div> --}}
    </div>
    <div class="-mx-4 mt-2 flex flex-col sm:-mx-6 md:mx-0 bg-white rounded-md shadow">
      <table class="min-w-full divide-y divide-gray-300">
        <thead>
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 md:pl-0">Proces</th>
            <th scope="col" class="hidden py-3.5 px-3 text-center text-sm font-semibold text-gray-900 sm:table-cell">Bachelor</th>
            <th scope="col" class="hidden py-3.5 px-3 text-center text-sm font-semibold text-gray-900 sm:table-cell">Master</th>
            <th scope="col" class="py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-900 sm:pr-6 md:pr-0">Overall</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Ongoing students</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">Bachelor: {{ $bachelorStudentsCount }},  &nbsp; Master: {{ $masterStudentsCount }}</div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">{{ $bachelorStudentsCount }}</td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">{{ $masterStudentsCount }}</td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">{{ $bachelorStudentsCount + $masterStudentsCount }}</td>
          </tr>
           <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Registration completed</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">
                Bachelor: 
                <a href="{{ route('course_registration.completed', 'bachelor') }}" class="text-blue-500 hover:underline">
                  {{ $bachelorCompleted }}
                </a>,  &nbsp; 
                Master: 
                <a href="{{ route('course_registration.completed', 'master') }}" class="text-blue-500 hover:underline">
                  {{ $masterCompleted }}
                </a>
              </div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.completed', 'bachelor') }}" class="text-blue-500 hover:underline">
                {{ $bachelorCompleted }}
              </a>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.completed', 'master') }}" class="text-blue-500 hover:underline">
                {{ $masterCompleted }}
              </a>
            </td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">
              <a href="{{ route('course_registration.completed') }}" class="text-blue-500 hover:underline">
                {{ $bachelorCompleted + $masterCompleted }}
              </a>
            </td>
          </tr>
          
          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Waiting for advisor approval</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">
                Bachelor: 
                <a href="{{ route('course_registration.waiting', 'bachelor') }}" class="text-blue-500 hover:underline">
                  {{ $bachelorWaitingApproval }}
                </a>,  &nbsp; 
                Master: 
                <a href="{{ route('course_registration.waiting', 'master') }}" class="text-blue-500 hover:underline">
                  {{ $masterWaitingApproval }}
                </a>
              </div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.waiting', 'bachelor') }}" class="text-blue-500 hover:underline">
                {{ $bachelorWaitingApproval }}
              </a>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.waiting', 'master') }}" class="text-blue-500 hover:underline">
                {{ $masterWaitingApproval }}
              </a>
            </td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">
              <a href="{{ route('course_registration.waiting') }}" class="text-blue-500 hover:underline">
                {{ $bachelorWaitingApproval + $masterWaitingApproval }}
              </a>
            </td>
          </tr>
          
          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Rejected by advisor</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">
                Bachelor: 
                <a href="{{ route('course_registration.rejected', 'bachelor') }}" class="text-blue-500 hover:underline">
                  {{ $bachelorRejected }}
                </a>,  &nbsp; 
                Master: 
                <a href="{{ route('course_registration.rejected', 'master') }}" class="text-blue-500 hover:underline">
                  {{ $masterRejected }}
                </a>
              </div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.rejected', 'bachelor') }}" class="text-blue-500 hover:underline">
                {{ $bachelorRejected }} 
              </a>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.rejected', 'master') }}" class="text-blue-500 hover:underline">
                {{ $masterRejected }}
              </a>
            </td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">
              <a href="{{ route('course_registration.rejected') }}" class="text-blue-500 hover:underline">
                {{ $bachelorRejected + $masterRejected }}
              </a>
            </td>
          </tr>
          
          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Not registered yet</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">
                Bachelor: 
                <a href="{{ route('course_registration.not_registered', 'bachelor') }}" class="text-blue-500 hover:underline">
                  {{ $notRegisteredBachelor }}
                </a>,  &nbsp; 
                Master: 
                <a href="{{ route('course_registration.not_registered', 'master') }}" class="text-blue-500 hover:underline">
                  {{ $notRegisteredMaster }}
                </a>
              </div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.not_registered', 'bachelor') }}" class="text-blue-500 hover:underline">
                {{ $notRegisteredBachelor }}
              </a>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.not_registered', 'master') }}" class="text-blue-500 hover:underline">
                {{ $notRegisteredMaster }}
              </a>
            </td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">
              <a href="{{ route('course_registration.not_registered') }}" class="text-blue-500 hover:underline">
                {{ $notRegisteredBachelor + $notRegisteredMaster}}
              </a>
            </td>
          </tr>

          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Waiting on add & drop</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">
                Bachelor: 
                <a href="{{ route('course_registration.waiting_on_add_and_drop', 'bachelor') }}" class="text-blue-500 hover:underline">
                  {{ $bachelorWaitingOnAddAndDrop }}
                </a>,  &nbsp; 
                Master: 
                <a href="{{ route('course_registration.waiting_on_add_and_drop', 'master') }}" class="text-blue-500 hover:underline">
                  {{ $masterWaitingOnAddAndDrop }}
                </a>
              </div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.waiting_on_add_and_drop', 'bachelor') }}" class="text-blue-500 hover:underline">
                {{ $bachelorWaitingOnAddAndDrop }}
              </a>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">
              <a href="{{ route('course_registration.waiting_on_add_and_drop', 'master') }}" class="text-blue-500 hover:underline">
                {{ $masterWaitingOnAddAndDrop }}
              </a>
            </td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">
              <a href="{{ route('course_registration.waiting_on_add_and_drop') }}" class="text-blue-500 hover:underline">
                {{ $bachelorWaitingOnAddAndDrop + $masterWaitingOnAddAndDrop}}
              </a>
            </td>
          </tr>

          <tr class="border-b border-gray-200">
            <td class="py-4 pl-4 pr-3 text-sm sm:pl-6 md:pl-0">
              <div class="font-medium text-gray-900">Percent</div>
              <div class="mt-0.5 text-gray-700 sm:hidden">Bachelor: {{ $bachelorPercent }} %,  &nbsp; Master: {{ $masterPercent }} %</div>
            </td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">{{ $bachelorPercent }} %</td>
            <td class="hidden py-4 px-3 text-center text-sm text-gray-700 sm:table-cell">{{ $masterPercent }} %</td>
            <td class="py-4 pl-3 pr-4 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">{{ $overallPercent }} %</td>
          </tr>
        </tbody>
        {{-- <tfoot>
          <tr>
            <th scope="row" colspan="3" class="hidden pl-6 pr-3 pt-6 text-right text-sm font-normal text-gray-700 sm:table-cell md:pl-0">Total</th>
            <th scope="row" class="pl-4 pr-3 pt-6 text-left text-sm font-normal text-gray-700 sm:hidden">Total</th>
            <td class="pl-3 pr-4 pt-6 text-right text-sm text-gray-700 sm:pr-6 md:pr-0">Percent</td>
          </tr>
          <tr>
            <th scope="row" colspan="3" class="hidden pl-6 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell md:pl-0">Percent</th>
            <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Percent</th>
            <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-6 md:pr-0">0 %</td>
          </tr>
        </tfoot> --}}
      </table>
    </div>
</div>
</x-layout>
