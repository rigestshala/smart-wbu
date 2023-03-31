<x-layout title="Evaluation">
    <div class="hidden sm:flex p-4 mb-4 w-full lg:w-4/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">Pas finalizimit nuk do të mund ta ndryshoni pa ndërhyrjen e IT.</span>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="load()" x-cloak x-init="init($data)"
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
    
            <div class="table-container w-full lg:w-4/5">
                <form action="{{ route('course.evaluation.update', $course->id) }}" method="POST" id="form">
                    @csrf
                    @foreach(['general_info', 'evaluation', 'ects-workload'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'">
                            @include("courses.evaluation.tabs.{$key}")
                        </div>
                    @endforeach

                    <template x-if="!courseIsLocked">
                        <div class="flex items-center justify-end space-x-3 py-4">
                            <button 
                                :disabled="hasErrors()"
                                :class="{'bg-lime-500 hover:bg-lime-600 text-white':!hasErrors(), 'text-white bg-lime-200 cursor-not-allowed':hasErrors()}" 
                                class="duration-300 font-bold py-2 px-4 rounded-lg"
                                type="submit">Save draft
                            </button>
                            <a href="#"
                                :disabled="hasErrors()"
                                :class="{'bg-blue-500 hover:bg-blue-600 text-white':!hasErrors(), 'text-white bg-blue-200 cursor-not-allowed':hasErrors()}" 
                                class="duration-300 font-bold py-2 px-4 rounded-lg" x-on:click="!hasErrors() && showFinalizeModal()">
                                Finalize
                            </a>
                        </div>
                    </template>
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
                        this.midterm = new WorkloadItem(course.midterm_count, course.midterm_hour),
                        this.final_examination = new WorkloadItem(1, course.final_hour),
                        this.other = new WorkloadItem(course.other_count, course.other_hour)
                    }

                    get total()
                    {
                        return Object.keys(this).map(key => this[key].hours).reduce((a, b)=>a+b)
                    }

                    get totalOverHours()
                    {
                        return (this.total/25).toFixed(2);
                    }

                    get roundedTotalHours(){
                        return Math.round(this.totalOverHours);
                    }

                    isValid()
                    {
                        return this.roundedTotalHours == {{ Js::from($course->ects) }}
                    }
                }
                function init(data){
                    if(data.courseIsLocked){
                        data.$nextTick(() => {
                            const selectInputs = document.getElementById('form').querySelectorAll('select');
                            const textareas = document.getElementById('form').querySelectorAll('textarea');
    
                            selectInputs.forEach(selectInput => {
                                selectInput.setAttribute("disabled", '');
                                selectInput.setAttribute("class", "cursor-not-allowed bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5");
                            });
                        })   
                    }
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
                        lecture_hour_per_week: {{ Js::from($course->lecture_hour_per_week) }},
                        seminar_hour_per_week: {{ Js::from($course->seminar_hour_per_week) }},
                        lab_hour_per_week: {{ Js::from($course->lab_hour_per_week) }},
                        course_id: {{ Js::from($course->id) }},
                        course_ects: {{ Js::from($course->ects) }},
                        courseIsLocked: {{ Js::from($course->is_locked) }},
                        showFinalizeModal(){ 
                            Swal.fire({
                            title: 'Finalize and lock evaluation?',
                            html: "<span style='font-weight:500'>If you finalize</span>, <span style='color:red; font-weight: 500;'>you won't be able to update it again.</span><br>After finalization, exams, quizzes, projects will be created based on this evaluation part.</br> Are you sure to finalize evaluation and lock it for editing?",
                            icon: 'warning',
                            showCancelButton: true,
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Finalize!',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                            }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("form").setAttribute('action',"/course/evaluation/finalize/"+this.course_id+"/");
                                document.getElementById("form").submit();
                            }
                            })
                        },
                        
                        // init()
                        // {
                        //     if(this.courseIsLocked){
                        //         this.$nextTick(() => {
                        //             const inputs = document.getElementById('form').querySelectorAll('input');
                        //             const textareas = document.getElementById('form').querySelectorAll('textarea');
            
                        //             inputs.forEach(input => {
                        //                 input.setAttribute("disabled", '');
                        //                 input.setAttribute("class", "bg-gray-200 cursor-not-allowed border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2");
                        //             });
                        //             textareas.forEach(textarea => {
                        //                 textarea.setAttribute("disabled", '');
                        //                 textarea.setAttribute("class", "bg-gray-200 cursor-not-allowed flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300");
                        //             });
                        //         })                            
                        //     }
                        // },

                        @php
                            $evaluationDataColumns = [
                                'midterm_count',
                                'midterm_percent',
                                'quiz_count',
                                'quiz_percent',
                                'project_count',
                                'project_percent',
                                'term_project_count',
                                'term_project_percent',
                                'lab_count',
                                'lab_percent',
                                'attendance_count',
                                'attendance_percent',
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
