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
                <th scope="col" class="hidden py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Date</th>
                <th scope="col" class="relative">
                    <span class="bg-gray-100 text-gray-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-gray-300">{{ $applications->total() }}</span>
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
                                        @if (!$application->is_albanian)
                                            &nbsp;
                                            <a href="{{ route('applications.documents', $application) }}" class="text-blue-500 hover:underline">(Docs)</a>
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
                        <td class="hidden py-4 text-sm text-gray-500 lg:table-cell">{{ $application->created_at->format('d-m-Y'); }}</td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <button @click="showModal = true; applicant = {{ json_encode($application) }}; interestedPrograms = {{ json_encode($application->studyPrograms) }}; interestedScholarships = {{ json_encode($application->scholarships) }}" class="px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-400">Details</button>
                            @if ($application->status === 'waiting')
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
            <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg _dark:bg-yellow-200 _dark:text-yellow-800" role="alert">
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
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full">
                <svg class="text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-5.5-2.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zM10 12a5.99 5.99 0 00-4.793 2.39A6.483 6.483 0 0010 16.5a6.483 6.483 0 004.793-2.11A5.99 5.99 0 0010 12z" clip-rule="evenodd" />
                </svg>
                </div>
                <h3 class="text-lg text-center leading-6 font-medium text-gray-900" id="modal-title" x-text="applicant.name +' '+ applicant.surname"></h3>
                {{-- <div class="mt-4 flex w-full flex-none gap-x-4 border-t border-gray-900/5 px-2 pt-4">
                    <dt class="flex-none">
                    <span class="sr-only">Date</span>
                    <svg class="h-6 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M5.25 12a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H6a.75.75 0 01-.75-.75V12zM6 13.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V14a.75.75 0 00-.75-.75H6zM7.25 12a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H8a.75.75 0 01-.75-.75V12zM8 13.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V14a.75.75 0 00-.75-.75H8zM9.25 10a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H10a.75.75 0 01-.75-.75V10zM10 11.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V12a.75.75 0 00-.75-.75H10zM9.25 14a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H10a.75.75 0 01-.75-.75V14zM12 9.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V10a.75.75 0 00-.75-.75H12zM11.25 12a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H12a.75.75 0 01-.75-.75V12zM12 13.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V14a.75.75 0 00-.75-.75H12zM13.25 10a.75.75 0 01.75-.75h.01a.75.75 0 01.75.75v.01a.75.75 0 01-.75.75H14a.75.75 0 01-.75-.75V10zM14 11.25a.75.75 0 00-.75.75v.01c0 .414.336.75.75.75h.01a.75.75 0 00.75-.75V12a.75.75 0 00-.75-.75H14z" />
                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd" />
                    </svg>
                    </dt>
                    <dd class="text-sm leading-6 text-gray-500">
                        <time datetime="2023-01-31" x-text="applicant.created_at"></time>
                    </dd>
                </div> --}}
                <div class="mt-2 flex w-full flex-none gap-x-4 px-2">
                    <dt class="flex-none">
                    <span class="sr-only">School</span>
                    <svg class="h-6 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                    </dt>
                    <dd class="text-sm leading-6 text-gray-500" x-text="applicant.school"></dd>
                </div>
                <div class="mt-2 flex w-full flex-none gap-x-4 px-2">
                    <dt class="flex-none">
                    <span class="sr-only">Average</span>
                    <svg class="h-6 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    </dt>
                    <dd class="text-sm leading-6 text-gray-500" x-text="applicant.average"></dd>
                </div>
                <div class="mt-2 flex w-full flex-none gap-x-4 px-2">
                    <dt class="flex-none">
                    <span class="sr-only">Phone</span>
                    <svg class="h-6 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                    </dt>
                    <dd class="text-sm leading-6 text-gray-500" x-text="applicant.phone"></dd>
                </div>
                <div class="mt-3 text-left sm:mt-5 px-2">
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




  


