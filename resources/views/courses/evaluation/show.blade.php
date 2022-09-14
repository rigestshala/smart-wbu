<x-layout title="Evaluation">
    <div class="flex p-4 mb-4 w-full lg:w-3/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">Pas finalizimit nuk do të mund ta ndryshoni pa ndërhyrjen e IT.</span>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="load()" x-init="init($data)"
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
    
            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('evaluation.update', $course->id) }}" method="POST">
                    @csrf
                    @php
                        $courses = new App\Models\Course
                    @endphp
                    @foreach(['general_info', 'evaluation', 'ects-workload'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("courses.evaluation.tabs.{$key}")
                        </div>
                    @endforeach

                    <div class="flex items-center justify-end space-x-3 py-4 pr-3">
                        <button 
                            :disabled="false" 
                            class="duration-300 font-bold py-2 px-4 rounded-lg"
                            type="submit">SAVE ALL
                        </button>
                        <a href="#"
                            :disabled="hasErrors()"
                            :class="{'bg-blue-500 hover:bg-blue-600 text-white':!hasErrors(), 'text-white bg-blue-300 cursor-not-allowed':hasErrors()}" 
                            class="duration-300 font-bold py-2 px-4 rounded-lg" x-on:click="!hasErrors() && $refs.dialog.showModal()">
                            FINALIZE
                        </a>
                    </div>
                    {{-- modal --}}
                    <dialog x-ref="dialog" class="rounded-lg max-w-2xl">
                        <div class="flex items-center justify-between rounded-lg">
                            <div></div>
                            <a href="#" x-on:click="$refs.dialog.close()" class="text-gray-500 hover:text-gray-800 hover:bg-gray-200 p-1 rounded"> @svg('icons/cross', 'h-5 w-5')</a>
                        </div>
                        <div class="flex justify-center">
                            <div class="rounded-full bg-yellow-50 p-3">
                                @svg('icons/error-circle', 'h-24 w-24 text-orange-200')
                            </div>
                        </div> 
                        <div class="text-center p-5">
                            <div class="font-semibold text-gray-500 text-lg md:text-2xl mb-5">Finalize and lock the syllabus?</div>
                            <p class="font-normal text-lg text-gray-600 mb-2">If you finalize the syllabus,<span class="text-red-500 font-semibold"> you won't be able to update it again.</span> </p>
                            <p class="font-normal text-lg text-gray-600 mb-2">After finalization, exams, quizzes, projects will be created based on the evaluation part of the syllabus.</p>
                            <p class="font-normal text-lg text-gray-600 mb-3">Are you sure to finalize the syllabus and lock it for editing?</p>
                            <div class="flex items-center justify-center gap-2">
                                <button class="bg-blue-500 hover:bg-blue-600 rounded text-xl text-gray-50 px-4 py-1">Finalize!</button>
                                <a href="#" x-on:click="$refs.dialog.close()" class="bg-red-500 hover:bg-red-600 rounded text-xl text-gray-50 px-4 py-1">Cancel</a>
                            </div>
                        </div>
                
                    </dialog>
                </form>
            </div>

            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('courses.evaluation.components.right-sidebar')
            </div>
           
       </div>

            

            @section('scripts')
                <script>
                    class EvaluationItem
                    {
                        constructor(quantity = 0, percentage = 0)
                        {
                            this.quantity = quantity
                            this.percentage = percentage
                        }

                        get tot_percent(){
                            return this.quantity * this.percentage 
                        }

                        get tot_percent_text()
                        {
                            return this.tot_percent + '%'
                        }
                    }
                    class WorkloadItem
                    {
                        constructor(quantity = 0, duration = 0)
                        {
                            this.quantity = quantity
                            if(typeof duration == 'object') this.duration = duration.value
                            else this.duration = duration
                        }

                        get hours(){
                            return this.quantity * this.duration 
                        }
                    }

                    class Evaluation
                    {
                        constructor( course )
                        {
                            this.midterm = new EvaluationItem(course.midterm_count, course.midterm_percent)
                            this.quiz = new EvaluationItem(course.quiz_count, course.quiz_percent)
                            this.project = new EvaluationItem(course.project_count, course.project_percent)
                            this.term_project = new EvaluationItem(course.term_project_count, course.term_project_percent)
                            this.lab = new EvaluationItem(course.lab_count, course.lab_percent)
                            this.class_participation = new EvaluationItem(course.attendance_count, course.attendance_percent)
                        }

                        get total()
                        {
                            return Object.keys(this).map(key => this[key].tot_percent).reduce((a, b)=>a+b, 0)
                        }

                        get finalExamPercent()
                        {
                            return 100 - this.total;
                        }

                        isValid()
                        {
                            return this.total <= 100
                        }
                    }

                    class Workload
                    {
                        constructor( course )
                        {
                            this.course = new WorkloadItem(16),
                            this.class_study = new WorkloadItem(14, course.off_classrom_study_hour ),
                            this.duty = new WorkloadItem(course.assignment_count, course.assignment_hour),
                            this.midterm = new WorkloadItem(course.midterm_hour),
                            this.final_examination = new WorkloadItem(1, course.final_hour),
                            this.other = new WorkloadItem(course.other_count, course.other_hour)
                        }

                        get total()
                        {
                            return Object.keys(this).map(key => this[key].hours).reduce((a, b)=>a+b)
                        }

                        get ECTSToHours()
                        {
                            return {{ $course->ects }} * 5;
                        }

                        get totalOverHours()
                        {
                            return (this.total/this.ECTSToHours).toFixed(2);
                        }

                        get roundedTotalHours(){
                            return Math.round(this.totalOverHours);
                        }

                        isValid()
                        {
                            return this.roundedTotalHours == {{ $course->ects }}
                        }
                    }
                    function init(data){
                        
                        data.evaluation = new Evaluation( data.course )
                        data.workload = new Workload(data.course)

                        Alpine.effect(() => {
                            if(data.evaluation === null) return
                            data.workload.course.duration = data.lecture_hour_per_week + data.seminar_hour_per_week + data.lab_hour_per_week
                            data.workload.duty.quantity = Number(data.evaluation.project.quantity) + Number(data.evaluation.term_project.quantity)
                            data.workload.midterm.quantity = data.evaluation.midterm.quantity
                        })
                    }

                    function load(){
                        return { 
                            errors:{
                                'evaluation': function() { return !this.evaluation.isValid(); },
                                'ects_workload': function() { return !this.workload.isValid(); }
                            },
                            tab: window.location.hash ? window.location.hash.substring(1) : 'general_info',
                            lecture_hour_per_week: {{ $course->lecture_hour_per_week }},
                            seminar_hour_per_week: {{ $course->seminar_hour_per_week }},
                            lab_hour_per_week: {{ $course->lab_hour_per_week }},
                            course_ects: {{ $course->ects }},
                            
                            // course_midterm_hour: {{ $course->midterm_hour }},
                            // course_assignment_count: {{ $course->assignment_count }},
                            // course_assignment_hour: {{ $course->assignment_hour }},
                            // course_off_classrom_study_hour: {{ $course->off_classrom_study_hour }},
                            // course_final_hour: {{ $course->final_hour }},
                            // course_other_count: {{ $course->other_count }},
                            // course_other_hour: {{ $course->other_hour }},

                            @php
                                $evaluationDataColumns = [
                                    'midterm_count',
                                    'quiz_count',
                                    'project_count',
                                    'term_project_count',
                                    'lab_count',
                                    'attendance_count',
                                    'attendance_percent',
                                    'midterm_percent',
                                    'quiz_percent',
                                    'project_percent',
                                    'term_project_percent',
                                    'lab_percent',
                                    'final_percent',
                                ];

                                $workloadDataColumns = [
                                    'off_classrom_study_count',
                                    'off_classrom_study_hour',
                                    'assignment_count',
                                    'assignment_hour',
                                    'midterm_hour',
                                    'final_hour',
                                    'other_count',
                                    'other_hour',
                                    'classroom_hours',
                                ];
                            @endphp

                            course: {{  Js::from( $course->only([
                                ...$evaluationDataColumns,
                                ...$workloadDataColumns
                            ])) }},
                            evaluation: null,
                            workload: null,
                            hasErrors()
                            {
                                return !(this.evaluation.isValid() && this.workload.isValid())
                            }
                        }
                    }
                </script>
            @endsection
        </div>
    </div>
</x-layout>
