<x-layout>
<div x-data="load()" x-cloak x-init="init($data)">
    <form action="{{ route('course.evaluation.update', $course->id) }}" method="POST" id="form">
        @csrf
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold leading-6 text-gray-900">{{ $course->code }}-{{ $course->section_order }} {{ $course->translated_name }} {{ __('Evaluation') }}</h1>
                <template x-if="!courseIsLocked">
                    <div>
                        <p class="mt-1 mb-2 text-sm text-gray-700">After submitting, you cannot make any further changes.</p>
                    </div>
                </template>
                <template x-if="courseIsLocked">
                    <p class="mb-1 text-sm text-gray-700">This section has been submitted and you cannot make changes.</p>
                </template>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <template x-if="!courseIsLocked">
                    <div class="space-x-1">
                        <button 
                            :disabled="hasErrors()"
                            :class="{'bg-lime-500 hover:bg-lime-600 text-white':!hasErrors(), 'text-white bg-lime-200 cursor-not-allowed':hasErrors()}" 
                            class="inline-flex items-center gap-1 px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-lime-500 hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-400"
                            type="submit">Save draft
                        </button>
                        <button
                            type="button"
                            :disabled="hasErrors()"
                            :class="{'bg-blue-500 hover:bg-blue-600 text-white':!hasErrors(), 'text-white bg-blue-200 cursor-not-allowed':hasErrors()}" 
                            class="inline-flex items-center gap-1 px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-400" x-on:click="!hasErrors() && showFinalizeModal()">
                            Finalize
                        </button>
                    </div>
                </template>    
            </div>
        </div>

        <div class="flex flex-col lg:flex-row">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-5">
                <div class="table-container w-full lg:w-4/5">
                    @foreach(['general_info', 'evaluation', 'ects-workload'] as $key)
                        <div class="mx-auto" x-show="tab == '{{ $key }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
                            @include("courses.evaluation.tabs.{$key}")
                        </div>
                    @endforeach
                </div>
                <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                    @include('courses.evaluation.components.right-sidebar')
                </div>
            </div>
        </div>
    </form>
    @section('scripts')
        <script>
            const evaluationComponents = {
                        'participation': {
                            label: 'Participation - Pjesëmarrja',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'assignments': {
                            label: 'Assignments - Detyrat',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'seminars_grade': {
                            label: 'Seminars Grade - Nota e Seminareve',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'project': {
                            label: 'Project - Projekt',
                            maxQuantity: 20,
                            percentage: 0,
                        },
                        'labs': {
                            label: 'Labs - Laborator',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'practical_assignment': {
                            label: 'Practical Assignment - Detyrë Praktike',
                            maxQuantity: 20,
                            percentage: 0,
                        },
                        'presentation': {
                            label: 'Presentation - Prezantim',
                            maxQuantity: 20,
                            percentage: 0,
                        },
                        'quiz': {
                            label: 'Quiz - Kuiz',
                            maxQuantity: 20,
                            percentage: 0,
                        },
                        'midterm': {
                            label: 'Mid Term - Provimi i Ndërmjetëm',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'final_exam': {
                            label: 'Final Exam - Provimi Përfundimtar',
                            maxQuantity: 1,
                            percentage: 0,
                        },
                        'other': {
                            label: 'Other - Tjetër',
                            maxQuantity: 20,
                            percentage: 0,
                        },
                    };

            /*
            class EvaluationItem
            {
                constructor(quantity = 0, percentage = 0)
                {
                    this.quantity = quantity;
                    this.percentage = percentage;
                }

                get tot_percent(){
                    return this.quantity * this.percentage;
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
                    if(typeof duration == 'object') {
                        this.duration = duration.value
                    }else {
                        this.duration = duration
                    }
                }

                get hours(){
                    return this.quantity * this.duration 
                }
            }

            class Evaluation
            {
                constructor( course, courseIsThesis )
                {

                    // foreach(evaluationComponents as $key => $value){
                    //     this[$key] = new EvaluationItem(course[$key.'_count'], course[$key.'_percent']);
                    // }

                    // this.midterm = new EvaluationItem(course.midterm_count, course.midterm_percent);
                    // this.quiz = new EvaluationItem(course.quiz_count, course.quiz_percent);
                    // this.project = new EvaluationItem(course.project_count, course.project_percent);
                    // this.term_project = new EvaluationItem(course.term_project_count, course.term_project_percent);
                    // this.lab = new EvaluationItem(course.lab_count, course.lab_percent);
                    // this.class_participation = new EvaluationItem(course.attendance_count, course.attendance_percent);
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
                    this.class_study = new WorkloadItem(14, course.off_classroom_study_hour ),
                    this.duty = new WorkloadItem(course.assignment_count, course.assignment_hour),
                    this.midterm = new WorkloadItem(course.midterm_count, course.midterm_hour),
                    this.final_examination = new WorkloadItem(1, course.final_hour?course.final_hour:1),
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

            */
            function init(data){
                // console.log(Number(3.00));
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
                // data.evaluation = new Evaluation( data.course )
                // data.workload = new Workload(data.course)

                Alpine.effect(() => {
                    if(data.evaluation === null) return
                    data.workload.course.duration = Number(data.lecture_hour_per_week) + Number(data.seminar_hour_per_week) + Number(data.lab_hour_per_week)
                    data.workload.duty.quantity = Number(data.evaluation.project.quantity) + Number(data.evaluation.term_project.quantity)
                    data.workload.midterm.quantity = Number(data.evaluation.midterm.quantity)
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
                    courseIsThesis: {{ Js::from($course->version->is_thesis) }},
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
                    evaluationComponents,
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
                            'off_classroom_study_count',
                            'off_classroom_study_hour',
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
                        return !this.evaluation.isValid()
                        // return !(this.evaluation.isValid() && this.workload.isValid())
                    }
                }
            }
        </script>
    @endsection
</div>
</x-layout>
