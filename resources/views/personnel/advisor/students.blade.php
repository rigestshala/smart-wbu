<x-layout title="Students">
    <div x-data="loadStudents()">
        <div class="flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-3 py-1.5 text-left text-sm font-semibold text-gray-900">No</th>
                        <th scope="col" class="py-1.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name & Email</th>
                        <th scope="col" class="px-3 py-1.5 text-left text-sm font-semibold text-gray-900">Student No.</th>
                        <th scope="col" class="px-3 py-1.5 text-left text-sm font-semibold text-gray-900">Program</th>
                        <th scope="col" class="px-3 py-1.5 text-left text-sm font-semibold text-gray-900">
                            Status
                            <select id="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-0.5">
                                <option selected value="all">filter</option>
                                <option value="US">option</option>
                                <option value="US">option</option>
                                <option value="US">option</option>
                                <option value="US">option</option>
                            </select>
                        </th>
                        <th scope="col" class="px-3 py-1.5 text-left text-sm font-semibold text-gray-900">
                           
                            <div class="pl-0.5 pb-0.5 shrink-0">Reg. Year </div> 
                            <select id="years" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-0.5"
                            x-model="selectedFilterYear">
                                <option selected disabled>Choose a year</option>
                                <option selected value="all">all years</option>
                                <template x-for="year in availableYears">
                                    <option x-bind:value="year" x-text="year"></option>
                                </template>
                            </select>
                        </th>
                        <th scope="col" class="relative py-1.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <template x-for="(student, index) in filteredStudents">
                        <tr>
                            <td class="whitespace-nowrap pl-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex text-xs font-semibold leading-5 text-gray-800" x-text="index+1"></span>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-1 pr-3 text-sm sm:pl-2">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="rounded" x-bind:src="`https://bis.beder.edu.al/content/photos/students/orig/${student.photo}`" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900" x-text="student.fullname"></div>
                                        <div class="text-gray-500" x-text="student.email"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-text="student.number"></td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <div class="text-gray-900" x-text="student.study_program_name"></div>
                                <div class="text-gray-500">Optimization</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800" x-text="student.status"></span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-text="new Date(student.reg_date).getFullYear()"></td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <a x-on:click="window.location='/advisor/student/' +student.id" class="hover:cursor-pointer text-indigo-600 hover:text-indigo-900">Details<span class="sr-only">, Lindsay Walton</span></a>
                            </td>
                        </tr>
                    </template>
                </tbody>
                </table>
            </div>
            </div>
        </div>
        </div>
    </div>


@section('scripts')
    <script>
        function loadStudents(){
            return {
                students: [],
                loading: false,
                selectedFilterYear: null,

               
                
                fetchStudents(){
                    this.loading = true;
                    axios.get('/advisor-students').then((res) => {
                        this.students = Object.values(res.data);
                        return this.students;
                    })
                    this.loading = false;
                },
                get availableYears(){
                    return [...new Set(this.students.map(s => new Date(s.reg_date).getFullYear()))];
                },
                get filteredStudents(){
                    if(this.selectedFilterYear == null) return this.students;

                    if(this.selectedFilterYear == 'all') return this.students;

                    return this.students.filter(s => new Date(s.reg_date).getFullYear() == this.selectedFilterYear);
                },
                init()
                {
                    this.fetchStudents();
                }
            }
        }
    </script>
@endsection
</x-layout>