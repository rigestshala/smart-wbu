<x-layout title="Syllabus">
    <div class="flex items-center justify-between mb-3 pb-1 border-b border-gray-300">
        <div class="font-medium text-gray-500 text-lg">{{ $course->code }} / {{ $course->name }}</div>
        <a href="{{ route('syllabus.edit', $course->id) }}" type="button" class="bg-blue-500 hover:bg-blue-600 text-gray-50 rounded-md px-3 py-1">Update</a>
    </div>
    <div class="rounded overflow-hidden shadow-md bg-gray-50">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">Main Course Information</div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Course Level <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->level }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Course Type <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->type }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Prerequisites <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4"></p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Regular Semester <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->semester->name }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Lecture Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->lecture_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Seminar Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->seminar_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Lab. Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->lab_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Credit <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->credit }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">ECTS <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->ects }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Course Languages <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4"></p>
            </div>
            <div class="flex flex-col sm:flex-row items-bottom border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Course Description <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4 sm:pr-5">{{ $course->syllabusAlb ? $course->syllabusAlb->course_desc : '' }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-bottom border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Course Objectives <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $course->syllabusAlb ? $course->syllabusAlb->course_objective : '' }}</p>
            </div>
        </div>
    </div>  
    <div class="rounded overflow-hidden shadow-md bg-gray-50 mt-5">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">Course Outline</div>
            @if ($course->syllabusAlb)
                @foreach ($course->syllabusAlb->outlines as $key => $outline)
                    <div class="flex flex-col sm:flex-row items-top border-b border-gray-200 mb-2">
                        <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">{{ $key+1 }}. week <span class="float-right pr-1 hidden sm:block">: </span></p>
                        <p class="text-gray-600 text-sm w-full sm:w-3/4">{{ $outline->text }}</p>
                    </div>
                @endforeach
            @endif
        </div>
    </div>  
    <div class="rounded overflow-hidden shadow-md bg-gray-50 mt-5">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">Course Materials</div>
            <div class="flex flex-col sm:flex-row items-top border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Textbooks<span class="float-right pr-1 hidden sm:block">: </span></p>
                <ul class="w-full sm:w-3/4">
                    @foreach ($course->textbooks as $textbook)
                    <li class="text-gray-600 text-sm">{{ $textbook->textbook }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="flex flex-col sm:flex-row items-top border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/4">Other References<span class="float-right pr-1 hidden sm:block">: </span></p>
                <ul class="w-full sm:w-3/4">
                    @foreach ($course->references as $reference)
                    <li class="text-gray-600 text-sm">{{ $reference->reference }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>  
    <div class="rounded overflow-hidden shadow-md bg-gray-50 mt-5">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">Course Outcome</div>
            @if ($course->syllabusAlb)
                @foreach ($course->syllabusAlb->outcomes as $key => $outcome)
                    <p class="text-gray-600 text-sm w-full mb-1.5"><span class="font-semibold">{{ $key+1 }}.</span> {{ $outcome->text }}</p>
                @endforeach
            @endif
        </div>
    </div>  
    <div class="rounded overflow-hidden shadow-md bg-gray-50 mt-5">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">Course Evaluation Methods</div>
            <div class="">
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full pb-2">
                    <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">In-term Studies</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Quantity</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Percentage</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Tot. Percent.</p></div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Midterms</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_percent }}%</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_count * $course->midterm_percent}}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Quizzes</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->quiz_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->quiz_percent }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->quiz_count * $course->quiz_percent}}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Projects</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->project_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->project_percent }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->project_count * $course->project_percent}}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Term Projects</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->term_project_count }} </div>
                    <div class="w-2/12 text-center text-sm">{{ $course->term_project_percent }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->term_project_count * $course->term_project_percent}}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Laboratory</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->lab_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->lab_percent }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->lab_count * $course->lab_percent}}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-4 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Class Participation</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->attendance_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->attendance_percent }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->attendance_count * $course->attendance_percent}}%<p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="evaluation.class_participation.tot_percent_text"></p></div>
                </div>
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full mb-2 mt-3 pb-2">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total in-term evaluation percent</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">{{ $course->total_evaluation_percent }}%</div>
                </div>
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full mb-2 mt-3 pb-2">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Final exam percent</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">{{ $course->final_exam_percent }}%</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">100%</div>
                </div>
            </div>
        </div>
    </div>  
    <div class="rounded overflow-hidden shadow-md bg-gray-50 mt-5">
        <div class="px-6 py-4">
            <div class="font-semibold text-gray-400 text-base mb-3">ECTS (Allocated Based on Student) Workload</div>
            <div class="">
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full pb-2">
                    <div class="w-4/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full">Activities</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Quantity</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Duration (hours)</p></div>
                    <div class="w-2/12"><p class="text-gray-800 font-semibold text-xs sm:text-sm w-full text-center">Total Workload (hours)</p></div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Course Duration (Including the exam week : 16 x Total course hours)</p></div>
                    <div class="w-2/12 text-center text-sm">16</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->duration_hours }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->duration_hours * 16 }}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Hours for off-the-classroom study (Pre-study, practice)</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->off_classrom_study_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->off_classrom_study_hour }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->off_classrom_study_count * $course->off_classrom_study_hour}}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Assignments</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->project_count + $course->term_project_count}}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->assignment_hour }}</div>
                    <div class="w-2/12 text-center text-sm">{{ ($course->project_count + $course->term_project_count) * $course->assignment_hour}}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Midterms</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_count }} </div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_hour }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->midterm_count * $course->midterm_hour}}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-2 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Final examination</p></div>
                    <div class="w-2/12 text-center text-sm">1</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->final_hour }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->final_hour }}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mb-4 mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-normal text-xs sm:text-sm w-full">Other</p></div>
                    <div class="w-2/12 text-center text-sm">{{ $course->other_count }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->other_hour }}</div>
                    <div class="w-2/12 text-center text-sm">{{ $course->other_count * $course->other_hour}}<p class="text-gray-600 font-normal text-xs sm:text-sm w-full" x-text="evaluation.class_participation.tot_percent_text"></p></div>
                </div>
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full mb-2 mt-3 pb-2">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total Work Load</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">{{ $course->total_workload }}</div>
                </div>
                <div class="flex flex-row justify-between items-center border-b border-gray-200 w-full mb-2 mt-3 pb-2">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">Total Work Load / 25 (hours)</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">{{ $course->total_workload_over_twenty_five }}</div>
                </div>
                <div class="flex flex-row justify-between items-center w-full mt-3">
                    <div class="w-4/12"><p class="text-gray-600 font-semibold text-xs sm:text-sm w-full">ECTS</p></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm"></div>
                    <div class="w-2/12 text-center text-sm font-semibold">{{ $course->ects }}</div>
                </div>
            </div>
        </div>
    </div>  
</x-layout>