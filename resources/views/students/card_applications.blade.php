{{-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>
<body> --}}
    <!-- This example requires Tailwind CSS v2.0+ -->
<div class="px-4 mt-10 sm:px-6 lg:px-8">
  <div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
      {{-- <h1 class="text-xl font-semibold text-gray-900">Student card applicants</h1> --}}
    </div>
    {{-- <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
      <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
    </div> --}}
  </div>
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
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 bg-white">
        @foreach ($cardApplications as $application )
        <tr>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->id }}</td>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                {{ $application->student->first_name }} {{  $application->student->father_name }} {{  $application->student->last_name }}
                <dl class="font-normal lg:hidden">
                <dt class="sr-only">Program</dt>
                <dd class="mt-1 truncate text-gray-700">{{  $application->student->studyProgram->name }}</dd>
                <dt class="sr-only sm:hidden">Email</dt>
                <dd class="mt-1 truncate text-gray-500 sm:hidden">{{  $application->student->email }}</dd>
                </dl>
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{  $application->student->studyProgram->name }}</td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{  $application->student->email }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{ $application->student->reg_date->year }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{  $application->student->phone }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{--     
</body>
</html> --}}