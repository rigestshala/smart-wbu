<x-layout>
<div class="">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Scholarship applicants</h1>
        <p class="text-sm text-gray-700">Scholarship applicants for {{ app('currentAcademicYear')->name }}.</p>
      </div>
      {{-- <div class="mt-1 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
      </div> --}}
    </div>
    <div class="mt-2 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Id</th>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Country</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Scholarship</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Avg</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($applicants as $applicant)
            <tr>
                <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $loop->iteration }}</td>
                <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    <a href="{{ route('scholarship.applicant.show', $applicant) }}" class="text-blue-500 hover:underline">{{ $applicant->first_name }} {{ $applicant->last_name }}</a>
                    <dl class="font-normal lg:hidden">
                    <dt class="sr-only">Country</dt>
                    <dd class="mt-1 truncate text-gray-700">{{ $applicant->is_albanian ? $applicant->city : $applicant->country?->name }}</dd>
                    <dt class="sr-only sm:hidden">Scholarship</dt>
                    <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $applicant->interested_scholarship }}</dd>
                    </dl>
                </td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $applicant->is_albanian ? $applicant->city : $applicant->country?->name }}</td>
                <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ Str::limit($applicant->interested_scholarship, 30, '...') }}</td>
                <td class="px-3 py-4 text-sm text-gray-500">{{ $applicant->school_average }}</td>
                <td class="px-3 py-4 text-sm text-gray-500">{{ $applicant->created_at->format('d M Y') }}</td>
                <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                @if ($applicant->status == 1)
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-yellow-300 border border-yellow-300">Pending</span>
                @elseif ($applicant->status == 2)    
                    <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-green-400 border border-green-400">Approved</span>
                @else
                    <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">Rejected</span>
                @endif
              </td>
            </tr>
            @endforeach
        </tbody>
      </table>
    </div>
</div>  
</x-layout>