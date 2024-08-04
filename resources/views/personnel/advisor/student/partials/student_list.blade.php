@foreach ($students as $student)
        <tr>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                <a href="#" class="text-blue-500 hover:underline">{{ $student->number }}</a> 
            </td>
            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                <div class="flex items-center">
                    <div class="h-10 w-10 flex-shrink-0">
                        @if ($student->photo)
                          <img class="rounded user-image hover:cursor-pointer" src="https://bis.beder.edu.al/content/photos/students/mid/{{ $student->photo }}" alt="photo">
                        @else
                          @svg('icons/avatar', 'h-12 w-10 rounded text-gray-50 bg-blue-200')
                        @endif
                    </div>
                    <div class="ml-4">
                        <div class="font-medium text-gray-900">{{ $student->full_name }}</div>
                        <div class="text-gray-500 student-email">{{ $student->email }}</div>
                    </div>
                </div>
            </td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                <div class="text-gray-900">{{ $student->studyProgram->truncated_name }}</div>
                <div class="text-gray-500">{{ $student->studyProgram->department->translated_name }}</div>
            </td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">{{ $student->status }}</span>
            </td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                @if ($student->can_register)  
                    <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="text-indigo-600 hover:text-indigo-900">Can register</a>
                @endif
            </td>
        </tr>
@endforeach