<x-layout>
<div x-data="main()" x-cloak>
    <div class="flex flex-col lg:flex-row">
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5 relative">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                    {{-- @if ($student->status == 'ongoing')
                        <div class="absolute -right-2 -top-3 lg:hidden">
                            <button type="button" @click="openModal = true" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Update Financial Status</button>
                        </div>
                    @endif --}}
                    
                    <div class="bg-gradient-to-r from-red-500 to-red-800 py-5">
                        @if ($student->photo)
                        <img src="{{ asset('storage/photos/students/mid/' . $student->photo) }}" class="h-48 mx-auto max-w-full rounded">
                        @else
                        <div class="text-center">
                        @svg('icons/avatar', 'h-48 mx-auto max-w-full rounded-full text-blue-500 bg-blue-50 shadow-lg border border-white')
                        </div>
                        @endif
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-center mb-4">
                        <div class="font-bold text-xl">{{ $student->fullname }}</div>
                            <span class="inline-flex items-center gap-x-1.5 rounded-md px-2 py-1 text-xs font-medium 
                                @php
                                    switch ($student->status) {
                                        case 'ongoing':
                                            $bgColorClass = 'bg-green-100';
                                            $textColorClass = 'text-green-700';
                                            $svgFillColorClass = 'fill-green-500';
                                            break;
                                        case 'terminated':
                                            $bgColorClass = 'bg-red-100';
                                            $textColorClass = 'text-red-700';
                                            $svgFillColorClass = 'fill-red-500';
                                            break;
                                        default:
                                            $bgColorClass = 'bg-yellow-100';
                                            $textColorClass = 'text-yellow-800';
                                            $svgFillColorClass = 'fill-yellow-600';
                                    }
                                @endphp
                                {{ $bgColorClass }} {{ $textColorClass }}">
                                <svg class="h-1.5 w-1.5 {{ $svgFillColorClass }}" viewBox="0 0 6 6" aria-hidden="true">
                                    <circle cx="3" cy="3" r="3" />
                                </svg>
                                {{ ucfirst($student->status) }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/phone', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->phone }}</div>
                        </div>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/location', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->address }}</div>
                        </div>
                        <p class="text-gray-500 text-sm">Email address</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->email }}</div>
                        </div>
                        {{--
                        <p class="text-gray-500 text-sm">Personal email</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->personal_email }}</div>
                        </div>
                        --}}
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                        <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Actions</div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.contract', ['student' => $student, 'lang' => 'sq']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Registration Contract - Shqip
                                </a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.contract', ['student' => $student, 'lang' => 'en']) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Registration Contract - English
                                </a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-primary">
                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" />
                                    </svg>   
                                </div>
                                <a href="{{ route('finance.student.transcript', $student) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Current Transcript
                                </a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-primary">
                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" />
                                    </svg>   
                                </div>
                                <a href="{{ route('course_syllabus_recover.student_courses', $student->id) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Student Courses
                                </a>
                            </div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-primary">
                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" />
                                    </svg>   
                                </div>
                                <a href="{{ route('course_syllabus_recover.studentCurriculum', [$student->studyProgram->id, $student->curriculum->start_year]) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Student Curriculum
                                </a>
                            </div>
                        </div>
                    </div>
                    @if ($student->status === 'ongoing')
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                            <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Semester Information</div>
                            {{-- <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Finance Approval <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <label x-data="{ checked: {{ Js::from($student->currentSemesterPayment?->payment_status) }} }" class="relative inline-flex items-center mr-5 cursor-pointer">
                                    <input type="checkbox" x-model="checked" @change="changeFinanceStatus()" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer _dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 _dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all _dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>   
                            </div> --}}
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Course Registration <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-1/2">
                                    @if ($student->has_register_semester_courses)
                                        Registered
                                    @else
                                        Not Registered
                                    @endif
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Account Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="studentAccountStatus" x-on:click="changeAccountStatus($event)" value="" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer _dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 _dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all _dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="w-full lg:w-4/6 space-y-5 relative">
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                        {{-- @if ($student->status == 'ongoing')
                            <div class="absolute -right-2 -top-3 hidden lg:block">
                                <button type="button" @click="openModal = true" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Update Financial Status</button>
                            </div>
                        @endif --}}
                        <div class="px-6 py-4">
                            <div class="font-medium text-base text-gray-500 mb-2">Student Information</div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Name - Surname <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->first_name }} {{ $student->last_name }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Student No. <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->number }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Student ID <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->id_personal_number }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Registration Date <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ \Carbon\Carbon::parse($student->reg_date)->format('d M Y') }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Faculty <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->department->faculty->name }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Department <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->department->name }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Program <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->name }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Citizenship<span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                    {{ $student->nationality->name }}
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Gender<span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                    {{ $student->gender ? 'Male' : 'Female' }}
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Academic Advisor <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3"> @if ($student->advisor)  {{ $student->advisor->personnel->first_name }} {{ $student->advisor->personnel->last_name }}, {{ $student->advisor->personnel->title }}@endif</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship type <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3"> {{ $student->scholarship?->name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- <div class="rounded-lg overflow-hidden shadow-lg bg-white"> --}}
                        <!-- This example requires Tailwind CSS v2.0+ -->
                        <div>
                            <div class="sm:-mx-6 md:mx-0 md:rounded-lg overflow-hidden shadow-lg">
                                <table class="min-w-full divide-y divide-gray-300 bg-white rounded-lg">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Year</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Fee</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Percent</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Amount</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">To be paid</th>
                                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                <span class="sr-only">Select</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($student->fees()->orderByDesc('year_id')->get() as $fee)
                                        <tr>
                                            <td class="relative py-4 pl-4 sm:pl-6 pr-3 text-sm border-b border-transparent">
                                                <div class="font-medium text-gray-900">
                                                    {{ $fee->academicYear->name }}
                                                </div>
                                                <div class="mt-1 flex flex-col text-gray-500 sm:block lg:hidden">
                                                    <span>{{ $fee->official_amount }} {{ $currency }} -  {{ $fee->scholarship_percent }} %</span>
                                                    <span class="hidden sm:inline"> · </span>
                                                    <span>{{ $fee->scholarship_amount }} {{ $currency }}</span>
                                                </div>
                                                <div class="absolute right-0 left-6 -top-px h-px bg-gray-200"></div>
                                            </td>
                                            <td class="hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell border-b border-gray-20">{{ number_format($fee->official_amount,  0, '.', ',') }} {{ $currency }}</td>
                                            <td class="hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell border-b border-gray-20">{{ $fee->scholarship_percent}} %</td>
                                            <td class="hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell border-b border-gray-20">{{ number_format($fee->scholarship_amount, 0, '.', ',') }} {{ $currency }}</td>
                                            <td class="px-3 py-3.5 text-sm text-gray-500 border-b border-gray-20">{{ number_format($fee->remaining_amount, 0, '.', ',') }} {{ $currency }}</td>
                                            <td class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right text-sm font-medium border-b border-transparent">
                                                @if ($loop->first && $student->status == 'ongoing')
                                                    <a href="{{ route('finance.scholarship.edit', $student) }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-30">Change</a>
                                                @else
                                                    <button type="button" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-30" disabled>Change</button>
                                                @endif
                                                <div class="absolute right-6 left-0 -top-px h-px bg-gray-200"></div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    {{-- </div> --}}
                    {{-- <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                            <div class="font-medium text-base text-gray-500 mb-2">Scholarship Information</div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship type <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->scholarship ? $student->scholarship->name : 'Not specified' }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Official fee <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                    <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">{{ $student->actual_fee }} €</span>
                                </p>
                            </div>
                            @if ($student->currentYearFee && $student->status == 'ongoing')
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship percent <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10" x-text="currentYearFee.scholarship_percent + ' %'"></span>
                                    </p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship amount <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20" x-text="scholarshipAmount + '.00 €'"></span>
                                    </p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Amount to be paid <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10" x-text="totalFee + '.00 €'"></span>
                                    </p>
                                </div>
                            @elseif ($lastAcademicYearFee !== null)
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship percent <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">{{ $lastAcademicYearFee->scholarship_percent }}</span>
                                    </p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship amount <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">{{ $lastAcademicYearFee->scholarship_amount }} €</span>
                                    </p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Amount to be paid <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">{{ $lastAcademicYearFee->remaining_amount }} €</span>
                                    </p>
                                </div>
                            @else
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship percent <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->scholarship_percent }}</p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Scholarship amount <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ number_format($student->scholarship_amount, 2) }} €</p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Amount to be paid <span class="float-right pr-1 hidden sm:block">: </span></p>
                                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ number_format($student->amount_to_be_paid, 2) }} €</p>
                                </div>
                            @endif
                        </div>
                    </div> --}}
                    {{-- <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                            <div class="font-medium text-base text-gray-500 mb-2">Student Averages</div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">CGPA <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $studentData['average']['cgpa'] ?? '-' }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Last Update <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $studentData['average'] ? \Carbon\Carbon::parse($studentData['average']['updated_at'])->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                    </div> --}}
                    @if ($student->semester_courses->isNotEmpty())
                        <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                            <div class="px-6 py-4">
                                <div class="font-medium text-base text-gray-500 mb-2">Semester Courses</div>
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Code</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Name</th>
                                            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Lecturer</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Ects</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Credit</th>
                                        </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            @foreach ($student->semester_courses as $course)
                                                <tr>
                                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">{{ $course->code }}-{{ $course->section_order }}</td>
                                                    <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $course->name }}</td>
                                                    <td class="hidden whitespace-nowrap px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $course->lecturer->fullname }}</td>
                                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->ects }}</td>
                                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $course->credit }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>



      

@push('scripts')
    <script>
        function main(){
            return {   
                student: @json($student), 
                studentAccountStatus: @json($student->user->active),
                currentYearFee: @json($student->currentYearFee),
                openModal: false,
                loading: false,
                async changeFinanceStatus() {
                    try {
                        const response = await axios.post(`/finance-status/${this.student.id}/update`);
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            title: response.data.title,
                            icon: response.data.type,
                        });

                    } catch (error) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            title: error.response.data.message,
                            icon: 'error',
                        });
                    }
                },
                async changeAccountStatus(event) {
                    if (this.studentAccountStatus) {
                        event.preventDefault();
                        const { value: suspensionMessage } = await Swal.fire({
                            icon: 'warning',
                            title: `Suspend ${this.student.first_name} ${this.student.last_name}`,
                            input: 'textarea',
                            inputLabel: 'Write a message for the student being suspended.',
                            inputPlaceholder: 'Type your message here...',
                            inputAttributes: {
                                'aria-label': 'Type your message here'
                            },
                            showCancelButton: true,
                            inputValidator: (value) => {
                                if (!value) {
                                    return 'Please enter a message.';
                                } else if (value.length < 4) {
                                    return 'Message must be greater than three characters.';
                                }
                            }
                        });

                        if (suspensionMessage !== null && suspensionMessage !== undefined) {
                            this.studentAccountStatus = false;
                            axios.post('/finance/student/' + this.student.id + '/suspend', { suspensionMessage: suspensionMessage })
                            .then(response => {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    title: response.data.title,
                                    icon: response.data.type,
                                });
                            })
                            .catch(error => {
                                console.error(error);
                            });
                        }
                    }else {
                        axios.post('/finance/student/' + this.student.id + '/suspend')
                        .then(response => {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                title: response.data.title,
                                icon: response.data.type,
                            });
                        })
                        .catch(error => {
                            console.error(error);
                        });
                    }
                },
                get totalFee(){
                    return this.currentYearFee.official_amount - this.scholarshipAmount;
                },
                get scholarshipAmount(){
                    return (this.currentYearFee.scholarship_percent / 100) * this.currentYearFee.official_amount;
                },
                saveAll(){
                    this.loading = true;
                    const postData = {
                        scholarship_percent: this.currentYearFee.scholarship_percent,
                        scholarship_amount: this.scholarshipAmount,
                        official_amount: this.currentYearFee.official_amount,
                        total_amount: this.totalFee
                    };
                    axios.post('/finance/student/' + this.student.id + '/update-scholarship', postData)
                    .then(response => {
                        this.loading = false;
                        this.openModal = false;
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            title: response.data.title,
                            icon: response.data.type,
                        });
                    })
                    .catch(error => {
                        console.error(error);
                    });
                }
            }
        }
    </script>
@endpush
</x-layout>