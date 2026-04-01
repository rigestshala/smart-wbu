<x-layout>
<script  src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>

<div x-data="load()" x-cloak>
    <form action="{{ route('course.syllabus.store', $course->id) }}" method="POST" id="form" class="">
        @csrf
        <div class="sm:flex sm:items-center bg-white -mx-4 py-2 px-4 rounded-lg sticky shadow-xl overflow-hidden z-10" style="top: 40px;">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold leading-6 text-gray-900">{{ $course->code }}-{{ $course->section_order }} {{ __('courses/syllabus.syllabus') }}</h1>
                <template x-if="!syllabusContentState">
                    <div>
                        <p class="mb-2 text-sm text-gray-700">{{ __('This section may be updated until the end of the semester regardless of finalization of grades.') }}</p>
                        {{-- <p class="mb-2 text-sm text-gray-700">Ju lutemi të kryeni ndryshimet në të gjitha seksionet përpara se të shtypni butonin <span class="italic font-bold">Finalize</span> .</p> --}}
                    </div>
                </template>

                
                <template x-if="isDepartmentHead">
                    <div>
                         <template x-if="syllabusContentState == 'waiting'">
                            <p class="mb-2 text-sm text-gray-700">{{ __('Waiting for your approval or rejection. You can make changes until the approval or rejection is made.') }}</p>
                        </template>
                        <template x-if="syllabusContentState == 'approved'">
                            <p class="mb-2 text-sm text-gray-700">{{ __('You have approved this syllabus.') }}</p>
                        </template>
                        <template x-if="syllabusContentState == 'rejected'">
                            <p class="mb-2 text-sm text-gray-700">{{ __('You have rejected this syllabus. Please wait until the lecturer makes changes and submits the syllabus again.') }}</p>
                        </template>
                    </div>
                </template>

                <template x-if="!isDepartmentHead && syllabusContentState == 'waiting'">
                    <p class="mb-2 text-sm text-gray-700">{{ __('This section is submitted for approval and no changes can be made.') }}</p>
                </template>
            </div>

            <template x-if="isDepartmentHead && canEdit">
                <div class="space-x-1 _mb-2">
                    <button type="submit" class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.save_changes') }}</button>          
                    <button type="button" x-on:click="() => !hasErrors() && showApproveModal()" :disabled="hasErrors()" :class="hasErrors() ? 'text-gray-500 bg-gray-200 cursor-not-allowed focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center cursor-not-allowed' : 'text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center'">{{ __('buttons.syllabus.approve') }}</button>
                    <button type="button" x-on:click="() => !hasErrors() && showRejectModal()" :disabled="hasErrors()" :class="hasErrors() ? 'text-gray-500 bg-red-200 cursor-not-allowed focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center cursor-not-allowed' : 'text-white bg-gradient-to-r from-red-500 via-red-600 to-red-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 _dark:focus:ring-red-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center'">{{ __('buttons.syllabus.reject') }}</button>
                </div>
            </template>


            <template x-if="!isDepartmentHead">

                <div class="mt-4 mb-1 md:ml-16 sm:mt-0 sm:flex-none flex gap-3">
                    <template x-if="syllabusContentState === 'waiting'">
                        <div class="flex gap-3">
                            @can('department_head')
                            <div class="text-right">
                                <div class="relative inline-block">
                                    <div>
                                        <a href="{{ route('dep_head.syllabus.show', $course->id) }}" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 underline hover:text-gray-500 transition-colors" aria-expanded="true" aria-haspopup="true">
                                            Check as Department Head
                                        </a>
                                    </div>
                                </div>
                            </div> 
                            @endcan
                            <div class="text-right">
                                <div class="relative inline-block">
                                    <div>
                                        <button type="button" class="cursor-default inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-yellow-300 bg-yellow-200" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                            Waiting for approval
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template x-if="syllabusContentState === 'approved'">
                        <div class="text-right">
                            <div class="relative inline-block">
                                <div class="flex sm:flex-col md:flex-row gap-4 items-center">
                                    <div>
                                        <a href="{{ route('print.courseSyllabus', ['course' => $course]) }}" target="_blank" class="underline hover:text-blue-600 text-sm whitespace-nowrap">
                                            Print Syllabus (EN)
                                        </a>
                                    </div>
                                    
                                    <a href="{{ route('print.courseSyllabus', ['course' => $course, 'lang' => 'sq']) }}" target="_blank" class="underline hover:text-blue-600 text-sm whitespace-nowrap">
                                            Print Syllabus (SQ)
                                    </a>
                                    <button type="button" class="cursor-default inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-green-300 bg-green-200" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                        Approved
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template x-if="syllabusContentState === 'rejected'">
                        <div class="text-right">
                            <div class="relative inline-block">
                                <div>
                                    <button type="button" class="cursor-default inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-red-300 bg-red-200" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                        Rejected
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="!isDepartmentHead && canEdit">
                        <div class="space-x-1 _mb-2">
                            <button type="submit" class="text-white bg-gradient-to-r from-green-500 via-green-600 to-green-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 _dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ __('buttons.save_changes') }}</button>          
                            <button type="button" x-on:click="() => !hasErrors() && showFinalizeModal()" :disabled="hasErrors()" :class="hasErrors() ? 'text-gray-500 bg-gray-200 cursor-not-allowed focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center cursor-not-allowed' : 'text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 _dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center'">{{ __('buttons.syllabus.submit_for_approval') }}</button>          
                        </div>
                    </template>   
                    
                </div>
            </template>

            <template x-if="isDepartmentHead && syllabusContentState === 'approved'">
                <div class="text-right">
                    <div class="relative inline-block">
                        <div>
                            <button type="button" class="cursor-default inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-green-300 bg-green-200" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                Approved
                            </button>
                        </div>
                    </div>
                </div>
            </template>
            <template x-if="isDepartmentHead && syllabusContentState === 'rejected'">
                <div class="text-right">
                    <div class="relative inline-block">
                        <div>
                            <button type="button" class="cursor-default inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-red-300 bg-red-200" id="menu-button" aria-expanded="true" aria-haspopup="true">
                                Rejected
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="flex flex-col lg:flex-row mt-10">
            <div class="flex flex-col-reverse lg:flex-row w-full gap-2">
                <div class="table-container w-full lg:w-4/5 space-y-4">
                    @foreach(['general_info', 'materials', 'description', 'objectives', 'core_concepts', 'outline_albanian', 'outline_english', 'outcomes', 'additional_notes', 'evaluation', ] as $key)
                        <div class="mx-auto" id="{{$key}}" x-intersect:enter.threshold.8="() => {tab = '{{ $key }}';}"  x-show="true || tab == '{{ $key }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
                            @include("courses.syllabus.tabs.{$key}")
                        </div>
                    @endforeach
                </div>
                <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                    @include('courses.syllabus.components.right-sidebar')
                </div>
            </div>
        </div>
    </form>

    
    @section('scripts')
        <script>
            function load(){
                return { 
                    ...loadEvaluation(),
                    tab: window.location.hash ? window.location.hash.substring(1) : 'general_info',
                    course_id: {{ Js::from($course->id) }},
                    syllabusContentState: {{ Js::from($course->content_status) }},
                    isDepartmentHead: @can('department_head') {{ (request()->is('department/*')) ? 'true' : 'false' }} @else false @endcan,
                    canEdit: false,
                    showFinalizeModal(){ 
                        Swal.fire({
                            title: 'Submit for approval?',
                            html: "<span style='font-weight:500'>If you submit for approval</span>, <span style='color:red; font-weight: 500;'>you won't be able to update it again</span> until the department head approves or rejects it.<br></br> Please, make sure you have completed all required fields before you click 'Submit'.",
                            icon: 'warning',
                            showCancelButton: true,
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Submit!',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("form").setAttribute('action',"/course/"+this.course_id+"/syllabus/finalize/");
                                document.getElementById("form").submit();
                            }
                        });
                    },
                    init()
                    {
                        this.canEdit = false;

                        if(this.isDepartmentHead){
                            this.canEdit = ['waiting'].includes(this.syllabusContentState);
                        }
                        else{
                            this.canEdit = ['not-submitted', 'rejected'].includes(this.syllabusContentState);
                        }

                        if(!this.canEdit){
                            this.$nextTick(() => {
                                const selects = document.getElementById('form').querySelectorAll('select');
                                const inputs = document.getElementById('form').querySelectorAll('input');
                                const textareas = document.getElementById('form').querySelectorAll('textarea');
                                
                                selects.forEach(select => {
                                    select.setAttribute("disabled", '');
                                    select.setAttribute("class", "bg-gray-200 cursor-not-allowed block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6");
                                });
                                inputs.forEach(input => {
                                    input.setAttribute("disabled", '');
                                    input.setAttribute("class", "bg-gray-200 cursor-not-allowed block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6");
                                });
                                textareas.forEach(textarea => {
                                    textarea.setAttribute("disabled", '');
                                    textarea.setAttribute("class", "bg-gray-200 cursor-not-allowed flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300");
                                });
                            })                            
                        }
                    }
                }
            }
        </script>
{{--


'attendance_percent',
        'attendance_count',
        'assignment_count',
        'assignment_percent',
        'seminars_count',
        'seminars_percent',
        'project_count',
        'project_percent',
        'lab_count',
        'lab_percent',
        'practical_assignment_count',
        'practical_assignment_percent',
        'presentation_count',
        'presentation_percent',
        'quiz_count',
        'quiz_percent',
        'midterm_count',
        'midterm_percent',
        'final_count',
        'final_percent',
        'other_count',
        'other_percent',
--}}
        <script>
            let evaluationComponents;
            document.addEventListener('alpine:init', () => {
            evaluationComponents = {
                        'participation': window.Alpine.reactive({
                            label: 'Participation - Pjesëmarrja',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->attendance_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->attendance_percent ?? 0) }}),
                        }),
                        'seminars_grade': window.Alpine.reactive({
                            label: 'Seminars Grade - Nota e Seminareve',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->seminars_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->seminars_percent ?? 0) }}),
                        }),
                        'project': window.Alpine.reactive({
                            label: 'Project - Projekt',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->project_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->project_percent ?? 0) }}),
                        }),
                        'labs': window.Alpine.reactive({
                            label: 'Labs - Laborator',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->lab_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->lab_percent ?? 0) }}),
                        }),
                        'practical_assignment': window.Alpine.reactive({
                            label: 'Practical Assignment - Detyrë Praktike',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->practical_assignment_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->practical_assignment_percent ?? 0) }}),
                        }),
                        'presentation': window.Alpine.reactive({
                            label: 'Presentation - Prezantim',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->presentation_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->presentation_percent ?? 0) }}),
                        }),
                        'quiz': window.Alpine.reactive({
                            label: 'Quiz - Kuiz',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->quiz_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->quiz_percent ?? 0) }}),
                        }),
                        'midterm': window.Alpine.reactive({
                            label: 'Mid Term - Provimi i Ndërmjetëm',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->midterm_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->midterm_percent ?? 0) }}),
                        }),
                        'final_exam': window.Alpine.reactive({
                            label: 'Final Exam - Provimi Përfundimtar',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->final_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->final_percent ?? 0) }}),
                        }),
                        'assignments': window.Alpine.reactive({
                            label: 'Assignments - Detyrat',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assignment_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assignment_percent ?? 0) }}),
                        }),
                        'assessment1': window.Alpine.reactive({
                            label: 'Assessment (1) - Test (1)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment1_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment1_percent ?? 0) }}),
                        }),
                        'assessment2': window.Alpine.reactive({
                            label: 'Assessment (2) - Test (2)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment2_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment2_percent ?? 0) }}),
                        }),
                        'assessment3': window.Alpine.reactive({
                            label: 'Assessment (3) - Test (3)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment3_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment3_percent ?? 0) }}),
                        }),
                        'assessment4': window.Alpine.reactive({
                            label: 'Assessment (4) - Test (4)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment4_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment4_percent ?? 0) }}),
                        }),
                        'assessment5': window.Alpine.reactive({
                            label: 'Assessment (5) - Test (5)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment5_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment5_percent ?? 0) }}),
                        }),
                        'assessment6': window.Alpine.reactive({
                            label: 'Assessment (6) - Test (6)',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->assessment6_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->assessment6_percent ?? 0) }}),
                        }),
                        'other': window.Alpine.reactive({
                            label: 'Other - Tjetër',
                            maxQuantity: 10,
                            quantity: Number({{ Js::from($course->other_count ?? 0) }}),
                            percentage: Number({{ Js::from($course->other_percent ?? 0) }}),
                        }),
                    };
                });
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

            */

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
                    return Object.values(evaluationComponents).reduce((b, a)=> b + (a.percentage * (a?.quantity ? a.quantity : 0)), 0)
                }

                // get finalExamPercent()
                // {
                //     return 100 - this.total;
                // }

                isValid()
                {
                    return this.total == 100
                }
            }
            /*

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
            // function init(data){
            //     // console.log(Number(3.00));
            //     if(data.courseIsLocked){
            //         data.$nextTick(() => {
            //             const selectInputs = document.getElementById('form').querySelectorAll('select');
            //             const textareas = document.getElementById('form').querySelectorAll('textarea');

            //             selectInputs.forEach(selectInput => {
            //                 selectInput.setAttribute("disabled", '');
            //                 selectInput.setAttribute("class", "cursor-not-allowed bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:w-1/2 p-0.5");
            //             });
            //         })   
            //     }
            //     // data.evaluation = new Evaluation( data.course )
            //     // data.workload = new Workload(data.course)

            //     Alpine.effect(() => {
            //         if(data.evaluation === null) return
            //         data.workload.course.duration = Number(data.lecture_hour_per_week) + Number(data.seminar_hour_per_week) + Number(data.lab_hour_per_week)
            //         data.workload.duty.quantity = Number(data.evaluation.project.quantity) + Number(data.evaluation.term_project.quantity)
            //         data.workload.midterm.quantity = Number(data.evaluation.midterm.quantity)
            //     })
            // }

            function loadEvaluation(){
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
                    showApproveModal(){
                        Swal.fire({
                            title: 'Approve syllabus?',
                            html: "Are you sure to approve this syllabus?",
                            icon: 'warning',
                            showCancelButton: true,
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Approve!',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("form").setAttribute('action',"/course/approve/"+this.course_id+"/");
                                document.getElementById("form").submit();
                            }
                        })
                    },
                    showRejectModal(){
                        Swal.fire({
                            title: 'Reject syllabus?',
                            html: "Are you sure to reject this syllabus?",
                            icon: 'warning',
                            showCancelButton: true,
                            showCloseButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Reject!',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("form").setAttribute('action',"/course/reject/"+this.course_id+"/");
                                document.getElementById("form").submit();
                            }
                        })
                    },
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
                            'attendance2_count',
                            'attendance2_percent',
                            'attendance3_count',
                            'attendance3_percent',
                            'attendance4_count',
                            'attendance4_percent',
                            'attendance5_count',
                            'attendance5_percent',
                            'attendance6_count',
                            'attendance6_percent',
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
                    evaluation: new Evaluation({{ Js::from($course) }}),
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
