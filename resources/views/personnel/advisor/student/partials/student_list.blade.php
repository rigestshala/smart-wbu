@foreach ($students as $student)
        <tr>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                <a href="{{ route('finance.student.transcript', $student->id) }}" class="text-blue-500 hover:underline">{{ $student->number }}</a> 
            </td>
            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                <div class="flex items-center">
                    <div class="h-10 w-10 flex-shrink-0">
                        @if ($student->photo)
                          <img class="rounded user-image hover:cursor-pointer" src="{{ asset('storage/photos/students/mid/' . $student->photo) }}" alt="photo">
                        @else
                          @svg('icons/avatar', 'h-12 w-10 rounded text-gray-50 bg-blue-200')
                        @endif
                    </div>
                    <div class="ml-4">
                        <div class="font-medium text-gray-900">{{ $student->full_name }}</div>
                        <div class="text-gray-500 student-email">
                            <a data-cfemail href="mailto:{{ $student->email }}?subject=Hello%20{{ urlencode($student->first_name) }}&body=Pershendetje%20{{ urlencode($student->first_name) }}," class="text-blue-500 hover:underline">
                                <!--email_off-->{{ $student->email }}<!--/email_off-->
                            </a>
                        </div>
                        <p class="text-gray-500">{{ $student->phone }}</p>
                    </div>
                </div>
            </td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                <div class="text-gray-900">{{ $student->studyProgram->truncated_name }}</div>
                <div class="text-gray-500">{{ $student->studyProgram->department->translated_name }}</div>
            </td>
            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $student->reg_date->year }}</td>
            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                @if ($student->is_waiting_on_add_and_drop)
                    @if ($student->studyProgram->type === 'bachelor' && auth()->user()->person->has_bachelor_add_and_drop_period)
                        <a href="{{ route('advisor.course.addDrop.show', $student->number) }}" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-yellow-400 inline-flex items-center justify-center">Waiting (add & drop)</a>
                    @elseif ($student->studyProgram->type === 'master' && auth()->user()->person->has_master_add_and_drop_period)
                        <a href="{{ route('advisor.course.addDrop.show', $student->number) }}" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-yellow-400 inline-flex items-center justify-center">Waiting (add & drop)</a>
                    @else
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-yellow-300">Waiting (add & drop)</span>
                    @endif
                @else
                    @if ($student->has_register_latest_semester_courses)
                        <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="bg-green-100 hover:bg-green-200 text-green-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-green-400 inline-flex items-center justify-center">Approved</a>
                    @elseif ($student->is_waiting_for_advisor_approval)
			            @if(!$student->can_register)
                        <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="bg-red-100 hover:bg-red-200 text-red-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-red-400 inline-flex items-center justify-center">Waiting / {{ ucfirst($student->registrationBlocks[0]['status']) }}<a>
                        @elseif ($student->studyProgram->type === 'bachelor' && auth()->user()->person->has_bachelor_course_registration_period)
                            <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-yellow-400 inline-flex items-center justify-center">Waiting</a>
                        @elseif ($student->studyProgram->type === 'master' && auth()->user()->person->has_master_course_registration_period)
                            <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-yellow-400 inline-flex items-center justify-center">Waiting</a>
                        @else
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded border border-yellow-300">Waiting</span>
                        @endif
                    @elseif ($student->is_rejected_by_advisor)  
                        <a href="{{ route('advisor.course.registration.show', $student->number) }}" class="bg-red-100 hover:bg-red-200 text-red-800 text-xs font-semibold me-2 px-2.5 py-0.5 rounded border border-red-400 inline-flex items-center justify-center">Rejected</a>
                    @elseif (!$student->can_register) 
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-red-400 border border-red-400">{{ ucfirst($student->registrationBlocks[0]['status']) }}</span>
                    @else
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded _dark:bg-gray-700 _dark:text-blue-400 border border-blue-400">Can register</span>
                    @endif
                @endif
            </td>
        </tr>
@endforeach
