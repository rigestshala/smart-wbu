<div class="px-4 mt-10 sm:px-6 lg:px-8">
  <div class="-mx-4 mt-8 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-gray-50">
        <tr>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Id</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Study Program</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Email</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Year</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">City</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Municipality</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Street</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @foreach ($cardApplications as $application )
        <tr>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->id }}</td>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                {{ $application->student->first_name }} {{  $application->student->father_name }} {{  $application->student->last_name }}
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{  $application->student->studyProgram->name }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->email }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{ $application->student->reg_date->year }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->student->phone }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->city }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->municipality_unit }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->street }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>