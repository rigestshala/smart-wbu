<x-layout>
    <div x-data="main()" x-cloak class="flex flex-col lg:flex-row">
        <div class="flex flex-col lg:flex-row w-full gap-5">
            <div class="w-full lg:w-2/6 space-y-5 relative">
                <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                    <div class="absolute -right-2 -top-3 lg:hidden">
                        <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                    </div>
                    
                    <div class="bg-gradient-to-r from-red-500 to-red-800 py-5">
                        @if ($student->photo)
                        <img src="https://smart.wbu.edu.al/content/photos/students/mid/{{ $student->photo }}" class="h-48 mx-auto max-w-full rounded">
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
                        <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Registration Contract</div>
                            <div class="flex items-center space-x-2 mb-2.5">
                                <div>@svg('icons/pdf', 'h-6 w-6')</div>
                                <a href="{{ route('print.contract', [$student->id, 'programType' => ($student->studyProgram->type === 'bachelor') ? 'bachelor' : ($student->studyProgram->master_type === 'science' ? 'master_sci' : 'master_pro')]) }}" target="_blank" class="text-gray-600 font-normal text-sm hover:text-blue-500">
                                Registration Contract - Shqip
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                            <div class="border-b border-gray-300 text-gray-500 font-medium text-sm mb-4">Semester Information</div>
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Finance Approval <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <label x-data="{ checked: {{ Js::from($student->financeStatus?->status) }} }" class="relative inline-flex items-center mr-5 cursor-pointer">
                                    <input type="checkbox" x-model="checked" @change="changeFinanceStatus()" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer _dark:bg-gray-700 peer-focus:ring-4 peer-focus:ring-green-300 _dark:peer-focus:ring-green-800 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all _dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>   
                            </div>
                            <div class="flex flex-col sm:flex-row items-center mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/2">Course Registration <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-1/2">Not registered</p>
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
                </div>
                <div class="w-full lg:w-4/6 space-y-5 relative">
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
                        <div class="absolute -right-2 -top-3 hidden lg:block">
                            <a href="{{ route('student.edit', $student->id) }}" class="bg-blue-400 hover:bg-blue-500 shrink-0 text-gray-50 font-normal px-3 py-1.5 rounded-md mb-4">Edit student profile</a>
                        </div>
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
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Status <span class="float-right pr-1 hidden sm:block">: </span></p>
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
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <div class="px-6 py-4">
                            <div class="font-medium text-base text-gray-500 mb-2">Student Averages</div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">CGPA <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">2.78</p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Last Update <span class="float-right pr-1 hidden sm:block">: </span></p>
                                <p class="text-gray-600 text-sm w-full sm:w-2/3">10.07.2023</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
    <script>
        function main(){
            return {   
                student: {{ Js::from($student) }}, 
                studentAccountStatus: {{ Js::from($student->user->active) }},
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
                        console.error(error);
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
                }
            }
        }
    </script>
@endpush
</x-layout>