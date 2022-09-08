<x-layout title="Admission - Student info">
    <div class="flex p-4 mb-4 w-full lg:w-3/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div>
          <span class="font-medium">Pas finalizimit nuk do të mund ta ndryshoni pa ndërhyrjen e IT.</span>
        </div>
    </div>
    <div class="flex flex-col lg:flex-row">
        <div x-data="load()"
           x-init="$nextTick( () => { workload.duration = tot_course_duration_hours; console.log(tot_course_duration_hours)})"
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
    
            <div class="table-container w-full lg:w-4/5">
                <form action="$" method="POST">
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
                        <x-success-button type="submit">SAVE ALL</x-success-button>
                        <x-primary-button type="submit">FINALIZE</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                @include('courses.evaluation.components.right-sidebar')
            </div>

            @section('scripts')
                <script>
                    class WorkloadItem
                    {
                        constructor(quantity = 0, duration = 0)
                        {
                            this.quantity = quantity
                            this.duration = duration
                            console.log(this.quantity, this.duration, quantity, duration)
                        }

                        get hours(){
                            return this.quantity * this.duration
                        }
                    }
                    function load(){
                        return {
                            errors:{
                                'evaluation': function() { return !this.evaluation_percent_valid; },
                                'ects_workload': false
                            },
                            tab: window.location.hash ? window.location.hash.substring(1) : 'general_info',
                            lecture_hour_per_week: {{ $course->lecture_hour_per_week }},
                            seminar_hour_per_week: {{ $course->seminar_hour_per_week }},
                            lab_hour_per_week: {{ $course->lab_hour_per_week }},
                            evaluation_quantities: {
                                'midterm': 0,
                                'quiz': 0,
                                'project': 0,
                                'team_project': 0,
                                'lab': 0,
                                'class_participation': 0,
                            },
                            percentages: {
                                'midterm': 0,
                                'quiz': 0,
                                'project': 0,
                                'team_project': 0,
                                'lab': 0,
                                'class_participation': 0,
                            },
                            workload: {
                                course: new WorkloadItem(16, 0),
                                class_study: new WorkloadItem(14, 0),
                                duty: new WorkloadItem(),
                                midterm: new WorkloadItem(),
                                final_examination: new WorkloadItem(1),
                                other: new WorkloadItem(),
                            },
                            get tot_percent() {
                                return {
                                    'midterm': this.evaluation_quantities.midterm * this.percentages.midterm,
                                    'quiz': this.evaluation_quantities.quiz * this.percentages.quiz,
                                    'project': this.evaluation_quantities.project * this.percentages.project,
                                    'team_project': this.evaluation_quantities.team_project * this.percentages.team_project,
                                    'lab': this.evaluation_quantities.lab * this.percentages.lab,
                                    'class_participation': this.evaluation_quantities.class_participation * this.percentages.class_participation,
                                }
                            },
                            get evaluation_percent(){
                                return{ 'total':
                                    this.tot_percent.midterm +
                                    this.tot_percent.quiz +
                                    this.tot_percent.project +
                                    this.tot_percent.team_project +
                                    this.tot_percent.lab +
                                    this.tot_percent.class_participation
                                }
                            },
                            get final_exam_percent(){
                                return{ 'value':
                                    100 - this.evaluation_percent.total
                                }
                            },
                            get evaluation_percent_valid(){
                                return this.evaluation_percent.total <= 100
                            },
                            get duties_assignments(){
                                return {'total': Number(this.evaluation_quantities.project) + Number(this.evaluation_quantities.team_project)}
                            },
                            get tot_course_duration_hours(){
                                return  this.lecture_hour_per_week + this.seminar_hour_per_week + this.lab_hour_per_week 
                            },
                            get duration_hours() {
                                return {
                                    'course': this.workload.course.quantity * this.workload.tot_course_duration_hours,
                                    'class_study': this.workload.class_study.quantity * this.workload.class_study.duration,
                                    'duty': this.workload.duty.quantity * this.workload.duty.duration,
                                    'midterm': this.workload.midterm.quantity * this.workload.midterm.duration,
                                    'final_examination': this.workload.final_examination.quantity * this.workload.final_examination.duration,
                                }
                            },
                        }
                    }
                </script>
            @endsection
        </div>
    </div>
</x-layout>
