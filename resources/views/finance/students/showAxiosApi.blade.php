<x-layout>
<div x-data="main()" x-cloak>
    <div class="flex flex-col lg:flex-row">
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5 relative">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                    @if ($student->status == 'ongoing')
                        <div class="absolute -right-2 -top-3 lg:hidden">
                            <button type="button" @click="openModal = true" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Update Financial Status</button>
                        </div>
                    @endif
                    
                    <div class="bg-gradient-to-r from-red-500 to-red-800 py-5">
                        @if ($student->photo)
                        <img src="https://bis.beder.edu.al/content/photos/students/mid/{{ $student->photo }}" class="h-48 mx-auto max-w-full rounded">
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
                        <p class="text-gray-500 text-sm">Personal email</p>
                        <div class="flex items-center space-x-2 mb-2.5">
                            <div>@svg('icons/mail', 'h-4 w-4 text-gray-900')</div>
                            <div class="text-gray-600 font-normal text-sm">{{ $student->personal_email }}</div>
                        </div>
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
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-red-900">
                                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" />
                                    </svg>   
                                </div>
                                <a href="{{ route('finance.student.transcript', $student) }}" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                    Current Transcript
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
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>   
                            </div> --}}
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Course Registration <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-1/2">{{ $studentData['course_registration'] ? 'Registered' : 'Not registered' }}</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Account Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="studentAccountStatus" x-on:click="changeAccountStatus($event)" value="" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="w-full lg:w-4/6 space-y-5 relative">
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                        @if ($student->status == 'ongoing')
                            <div class="absolute -right-2 -top-3 hidden lg:block">
                                <button type="button" @click="openModal = true" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Update Financial Status</button>
                            </div>
                        @endif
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
                        </div>
                    </div>
                    
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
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
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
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
                    </div>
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
        @if ($student->status == 'ongoing')
            <div x-show="openModal" class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div 
                    x-show="openModal" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div x-show="openModal" class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="openModal" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"  
                        class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                        <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                        <button type="button" @click="openModal = false" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        </div>
                        <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Update financial status for {{ $student->fullname }}</h3>
                            <div class="mt-2 space-y-4">
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="official-fee" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Official Fee</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <input type="number" x-model="currentYearFee.official_amount" name="official_fee" id="official-fee" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="scholarship-percent" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Scholarship Percent</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <input type="number" x-model="currentYearFee.scholarship_percent" name="scholarship_percent" id="scholarship-percent" min="0" max="100" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <label for="scholarship-amount" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Scholarship Amount</label>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5" x-text="scholarshipAmount + '.00 €'"></p>
                                        {{-- <input type="number" x-model="scholarshipAmount" name="scholarship_amount" id="scholarship-amount" min="0" :max="currentYearFee.official_amount" autocomplete="off" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6"> --}}
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Total Fee</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5" x-text="totalFee + '.00 €'"></p>
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Total Payments</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">0.00</p>
                                    </div>
                                </div>
                                <div class="sm:grid sm:grid-cols-4 sm:items-start sm:gap-4 py-2 border-b">
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Remaining Payments</p>
                                    </div>
                                    <div class="mt-2 sm:col-span-2 sm:mt-0">
                                        <p class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">0.00</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <button type="button" x-show="!loading" @click="saveAll" class="inline-flex w-full justify-center rounded-md bg-lime-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-lime-500 sm:ml-3 sm:w-auto">Save all</button>
                        <button type="button" x-show="loading" class="inline-flex w-full justify-center rounded-md bg-yellow-500 px-3 py-2 text-sm font-semibold text-white shadow-sm sm:ml-3 sm:w-auto">Saving ...</button>
                        <button type="button" @click="openModal=false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>



      

@push('scripts')
    <script>
        function main(){
            return {   
                student: {{ Js::from($student) }}, 
                studentAccountStatus: {{ Js::from($student->user->active) }},
                studentData: {{ Js::from($studentData) }},
                currentYearFee: {{ Js::from($student->currentYearFee)}},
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