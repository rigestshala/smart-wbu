<div class="px-4 mt-10 sm:px-6 lg:px-8">
  <div class="-mx-4 mt-8 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
    <table class="min-w-full divide-y divide-gray-300">
      <thead class="bg-gray-50">
        <tr>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Nr</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Number</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Email</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Personal No</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Birthdate</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Birthplace</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Residence</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Study Program</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reg. Year</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">City</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Municipality</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Street</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @foreach ($cardApplications as $key => $application )
        <tr>
            <td class="px-3 py-4 text-sm text-gray-500">{{ $key+1 }}</td>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
              {{ $application->student->number }}
            </td>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                {{ $application->student->first_name }} {{  $application->student->father_name }} {{  $application->student->last_name }}
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->email }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->id_personal_number }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->birthdate->format('d/m/Y') }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->birthplace_city }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->birthplaceCountry->name }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{  $application->student->studyProgram->name }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{ $application->student->reg_date->format('d/m/Y') }}</td>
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