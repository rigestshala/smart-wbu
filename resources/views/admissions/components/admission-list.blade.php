<div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 rounded-md md:rounded-lg">
    <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">ID</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Name - Surname</th>
                <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">Program</th>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 hidden lg:table-cell">Program Type</th>
                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"><span class="hidden sm:inline">Accepted</span> Date</th>
                <th scope="col" class="pl-6 sm:pl-8 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach($admissions as $admission)
            <tr>
            <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                {{ $admission->id }}
                <dl class="font-normal lg:hidden">
                <dt class="sr-only">Title</dt>
                <dd class="mt-1 truncate text-gray-700">{{ $admission->first_name }} {{ $admission->last_name }}</dd>
                <dt class="sr-only sm:hidden">Email</dt>
                <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $admission->studyProgram->name }}</dd>
                </dl>
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">
                {{ $admission->first_name }} {{ $admission->last_name }}
                @if ($admission->created_at < \Carbon\Carbon::now() && $admission->created_at > \Carbon\Carbon::now()->subDays(2))
                    <span class="bg-green-100 text-green-800 text-xs font-medium ml-2 px-2 py-0.5 rounded border border-green-400">New</span>
                @endif
            </td>
            <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $admission->studyProgram->name }}</td>
            <td class="px-3 py-4 text-sm text-gray-500 hidden lg:table-cell">{{ ucwords($admission->studyProgram->type) }}</td>
            <td class="px-3 py-4 text-sm text-gray-500">{{ $admission->created_at->format('d.m.Y') }}</td>
                @if (Auth::user()->hasRoles(['bis_admission']))
                <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6"> 
                    @if($admission->status === 'waiting')
                        <span class="bg-yellow-100 text-yellow-800 inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                            Admitted
                        </span>
                    @else
                        <span class="bg-green-100 text-green-800 inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                            {{ ucwords($admission->status) }}
                        </span>
                    @endif
                </td>
                @elseif (Auth::user()->hasRoles(['bis_student_affairs']))
                    <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6"> 
                        <div class="flex items-center space-x-1">
                            <span class="@if ($admission->status == 'waiting') bg-yellow-100 text-yellow-800 @else bg-green-100 text-green-800 @endif inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                {{ ucwords($admission->status)  }} 
                            </span> 
                            @if ($admission->status == 'waiting') 
                                <a href="{{ route('student.register', $admission->id) }}" class="inline-flex items-center px-1.5 py-0.5 border border-transparent text-xs font-medium rounded text-blue-800 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-1 focus:ring-offset-2 focus:ring-blue-500">Register</a>
                            @endif
                        </div>
                    </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    @if ($admissions->total() == 0)
        <div class="flex px-4 py-10 text-sm text-yellow-700 bg-yellow-100 rounded-lg _dark:bg-yellow-200 _dark:text-yellow-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Warning alert!</span> No admissions found with this combination of query. Change a few things up and try again.
            </div>
        </div>
    @endif
    @if($admissions->total() > 20)
        <div class="p-5 block sm:hidden xl:block">
            {{ $admissions->links() }}
        </div>
    @endif
</div>