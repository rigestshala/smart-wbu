<div x-data="{ showModal: false, applicant: {}, interestedPrograms: {}, interestedScholarships: {} }" class="px-4 sm:px-0">
    <div class="-mx-4 sm:mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 rounded md:rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Id</th>
                <th scope="col" class="hidden py-3.5 px-3 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name & Email</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 xl:table-cell">School</th>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Average</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Status</th>
                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                <span class="sr-only">Edit</span>
                </th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($applications as $application)
                    <tr>
                        <td class="w-full max-w-0 py-4 px-3 text-sm text-gray-900 sm:w-auto sm:max-w-none">
                            <span class="font-medium">{{ $application->id }}</span>
                            <dl class="font-normal lg:hidden">
                                <dt class="sr-only">Name & Surname</dt>
                                <dd class="mt-1 truncate text-gray-700">
                                    {{ $application->name }} {{ $application->surname }}
                                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-1.5 py-0.5 text-xs font-medium text-green-700">
                                        <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                                          <circle cx="3" cy="3" r="3" />
                                        </svg>
                                        Badge
                                    </span>
                                </dd>
                                <dt class="sr-only sm:hidden">Email</dt>
                                <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $application->email }}</dd>
                            </dl>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-2 text-sm lg:table-cell">
                            <div class="flex items-center">
                                <div class="">
                                    <div class="font-medium text-gray-900">
                                        {{ $application->name }} {{ $application->surname }}
                                        @if ($application->created_at < \Carbon\Carbon::now() && $application->created_at > \Carbon\Carbon::now()->subDays(2))
                                            <span class="bg-green-100 text-green-800 text-xs font-medium ml-2 px-2 py-0.5 rounded border border-green-400">New</span>
                                        @endif
                                    </div>
                                    <div class="text-gray-500">{{ $application->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 xl:table-cell">
                            <div class="text-gray-900">
                                @if (strlen($application->school) > 40)
                                    {{ substr($application->school, 0, 40) . '...' }}
                                @else
                                    {{ $application->school }}
                                @endif
                            </div>
                            <div class="text-gray-500"> 
                                @if (strlen($application->city) > 40)
                                    {{ substr($application->city, 0, 40) . '...' }}
                                @else
                                    {{ $application->city }}
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-4 text-sm text-gray-500">{{ $application->average }}</td>
                        <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">
                            @if ($application->status === 'waiting')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"> {{ ucfirst($application->status) }} </span>
                            @else
                                <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs font-semibold leading-5 text-yellow-800">{{ ucfirst($application->status) }}</span>
                            @endif
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            @if ($application->status === 'waiting')
                                <button @click="showModal = true; applicant = {{ json_encode($application) }}; interestedPrograms = {{ json_encode($application->studyPrograms) }}; interestedScholarships = {{ json_encode($application->scholarships) }}" class="px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-400">Details</button>
                                <a href="{{ route('admission.create', $application->id) }}" type="button" class="hidden sm:inline inline-flex items-center px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Send to admission</a>
                                <a href="{{ route('admission.create', $application->id) }}" type="button" class="sm:hidden inline-flex items-center px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Send</a>
                            @else
                                <button disabled type="button" class="hidden sm:inline inline-flex items-center px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-blue-300 hover:cursor-not-allowed">Send to admission</button>
                                <button type="button" class="sm:hidden inline-flex items-center px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-blue-300 hover:cursor-not-allowed">Send</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($applications->total() == 0)
            <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">
                <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Warning alert!</span> No admissions found with this combination of query. Change a few things up and try again.
                </div>
            </div>
        @endif
        @if($applications->total() > 20)
            <div class="p-5 block sm:hidden xl:block">
                {{ $applications->links() }}
            </div>
        @endif
    </div>



    <!-- Modal-->
    <div x-show="showModal" class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="showModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div x-show="showModal"
            @click.away ="showModal = false" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
            {{-- <div  class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" role="dialog" aria-modal="true" aria-labelledby="modal-headline"> --}}
            <div>
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-200">
                @svg('icons/avatar', 'h-6 w-6')
                </div>
                <div class="mt-3 text-left sm:mt-5">
                <h3 class="text-lg text-center leading-6 font-medium text-gray-900" id="modal-title" x-text="applicant.name +' '+ applicant.surname"></h3>
                    <div class="mt-5">
                        <p class="text-sm text-gray-500 mt-4"><strong>Interested Programs:</strong></p>
                        <template x-for="program in interestedPrograms">
                            <ul class="list-disc text-xs text-gray-500 font-medium ml-4">
                                <li x-text="program.name"></li>
                            </ul>
                        </template>

                        <p class="text-sm text-gray-500 mt-4"><strong>Interested Scholarships:</strong></p>
                        <template x-for="scholarship in interestedScholarships">
                            <ul class="list-disc text-xs text-gray-500 font-medium ml-4">
                                <li x-text="scholarship.name"></li>
                            </ul>
                        </template>
                    </div>
                </div>
            </div>
            <div class="mt-5 sm:mt-6">
                <a x-bind:href="`/admission/application/${applicant.id}/create`" type="button" class="inline-flex justify-center w-full rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:text-sm">Send to admission</a>
            </div>
        </div>
        </div>
    </div>
</div>




  


