<x-layout>
    <div x-data="main()" x-cloak>
        <div class="xl:flex xl:items-center">
            <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Students</h1>
            <p class="text-sm text-gray-700">A list of all students for {{ app('currentAcademicYear')->name }}. {{ request('programId') }} {{ request('departmentId') }}</p>
            </div>
            <div class="mt-1 xl:w-1/2 sm:mt-0 sm:flex-none">
            <div class="sm:flex items-center xl:justify-end gap-2">
                <select x-model="selectedProgramId" x-on:change="handleProgramChange" name="programId" class="mt-1 block pl-3 w-full xl:w-1/2 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="">Filter by program (All)</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                @endforeach
                </select>
                @cannot('department_head')
                <select x-model="selectedDepartmentId" x-on:change="handleDepartmentChange" name="departmentId" class="mt-1 block pl-3 w-full xl:w-1/2 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="">Filter by department (All)</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
                </select>
                @endcannot
                @can('finance')
                <div class="sm:flex-none">
                <a href="{{ route('export.student.registrations') }}" class="inline-flex items-center px-4 -mb-1 py-2 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Export</a>
                </div>
                @endcan
            </div>
            {{-- <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button> --}}
            </div>
        </div>
        <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                <th scope="col" class="pl-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ $students->count() }}</th>
                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Program</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Reg. date</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Round</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Phase</th>
                {{-- <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th> --}}
                {{-- <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                    <span class="sr-only">Edit</span>
                </th> --}}
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($students as $student)
                <tr>
                    <td class="pl-3 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    {{ $student->full_name }}
                    <dl class="font-normal lg:hidden">
                        <dt class="sr-only">Program</dt>
                        <dd class="mt-1 truncate text-gray-700">{{ $student->studyProgram->name }}</dd>
                        <dt class="sr-only sm:hidden">Round and Phase</dt>
                        <dd class="mt-1 truncate text-gray-500 sm:hidden">Reg. date: {{ $student->reg_date->format('d-m-Y') }} &nbsp;&nbsp; Round: {{ $student->registration_round }} &nbsp;  Phase: {{ $student->registration_phase }}</dd>
                    </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $student->studyProgram->truncated_name }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $student->reg_date->format('d-m-Y') }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $student->registration_round }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $student->registration_phase }}</td>
                    {{-- <td class="px-3 py-4 text-sm text-gray-500">Member</td> --}}
                    {{-- <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Lindsay Walton</span></a>
                    </td> --}}
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
        @if ($students->count() == 0)    
        <div class="flex items-center p-4 my-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 _dark:bg-gray-800 _dark:text-yellow-300 _dark:border-yellow-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
            <span class="font-medium">No students found!</span> Try to select another program.
            </div>
        </div>
        @endif
    </div>
    @push('scripts')
      <script>
        function main() {
          return {
            selectedProgramId : {{ Js::from($programId) ?? '' }},
            selectedDepartmentId : {{ Js::from($departmentId) ?? '' }},
            handleProgramChange() {
                let newUrl = `/student/registration/statistics/${this.selectedProgramId}`;
                window.location.href = newUrl;
            },
            handleDepartmentChange() {
                let newUrl = `/student/registration/statistics/0/${this.selectedDepartmentId}`;
                window.location.href = newUrl;
            }
          };
        }
      </script>
    @endpush
    </x-layout>