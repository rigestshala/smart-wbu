<x-layout title="Students">
<div x-data="{ showModal: false, student: {}, studentAdvisor: {}, studentCitizenship: null}" x-cloak>
    <div class="flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">No</th>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & Email</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Program</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Attendance</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Date</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Edit</span>
                    </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($students as $key => $student)
                        <tr>
                            <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex text-xs font-semibold leading-5 text-gray-800">{{ $loop->iteration }}</span>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-2">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="rounded" src="https://bis.beder.edu.al/content/photos/students/thumb/{{ $student->photo }}" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900"> {{ $student->first_name }} {{ $student->last_name }}</div>
                                        <div class="text-gray-500">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->number }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <div class="text-gray-900">{{ $student->studyProgram->name }}</div>
                                <div class="text-gray-500">{{ $student->studyProgram->department->name }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                    @if($student->attendance_percent >= config('app.attendance_required_percent_master')) 
                                        bg-green-100 text-green-800 
                                    @elseif($student->attendance_percent >= 50 && $student->attendance_percent < config('app.attendance_required_percent_master'))
                                        bg-yellow-100 text-yellow-800
                                    @else
                                        bg-red-100 text-red-800
                                    @endif">
                                    {{ $student->attendance_percent }} %
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <button type="button" 
                                    @click="showModal=true; 
                                    student = {{ Js::from($student) }}; 
                                    studentAdvisor={{ Js::from($student->advisor->personnel) }}; 
                                    studentCitizenship={{ Js::from($student->nationality->name) }}"
                                    class="text-indigo-600 font-medium hover:text-indigo-900">
                                    Details
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
            </div>
        </div>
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
                <div class="bg-white overflow-hidden">
                    <div class="flex justify-center bg-red-800 py-4 rounded-lg">
                        <img class="max-w-sm rounded-lg border border-2 border-white" :src="`https://bis.beder.edu.al/content/photos/students/mid/${student.photo}`" alt="student photo">
                    </div>
                    <div class="px-2 py-3 sm:py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="student.first_name +' '+ student.last_name"></h3>
                    <p class="max-w-2xl text-sm text-gray-500" x-text="student.email"></p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-3 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Gender</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="student.gender == true ? 'Male' : 'Female'"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Citizenship</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="studentCitizenship"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="new Date(student.reg_date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})"></dd>
                        </div>
                        <div class="py-1 sm:py-3 sm:grid sm:grid-cols-3 sm:gap-4 px-2">
                        <dt class="text-sm font-medium text-gray-500">Advisor</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2" x-text="studentAdvisor.first_name+' '+studentAdvisor.last_name + ', '+studentAdvisor.title"></dd>
                        </div>
                    </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layout>