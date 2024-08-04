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
        <select x-model="selectedDepartmentId" x-on:change="handleDepartmentChange" name="departmentId" class="mt-1 block pl-3 w-full xl:w-1/2 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
          <option value="">Filter by department (All)</option>
          @foreach ($departments as $department)
            <option value="{{ $department->id }}">{{ $department->name }}</option>
          @endforeach
        </select>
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
          <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Email</th>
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
                <dt class="sr-only">Title</dt>
                <dd class="mt-1 truncate text-gray-700">{{ $student->studyProgram->name }}</dd>
                <dt class="sr-only sm:hidden">Email</dt>
                <dd class="mt-1 truncate text-gray-500 sm:hidden">lindsay.walton@example.com</dd>
              </dl>
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $student->studyProgram->truncated_name }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">lindsay.walton@example.com</td>
            {{-- <td class="px-3 py-4 text-sm text-gray-500">Member</td> --}}
            {{-- <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
              <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit<span class="sr-only">, Lindsay Walton</span></a>
            </td> --}}
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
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