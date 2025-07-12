@php

$elements = [
    'general_info' =>[
        'label' => __('GeneralInfo'),
        'icon' => 'information-circle',
        'fields' => [
            
        ]
    ],
    'evaluation' =>[
        'label' => __('Evaluation'),
        'icon' => 'pencil-square',
        'fields' => [
            
        ]
    ],
    'ects-workload' =>[
        'label' => __('Workload'),
        'icon' => 'queue-list',
        'fields' => [
            'study_program_id',
            'graduated_from_beder',
            'note',
        ]
    ],
];
@endphp

<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>

    <div class="mt-6 sm:mt-8">
        <button onclick="window.location.href='{{ route('course.syllabus.show', $course) }}'" type="button" class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:bg-green-600 _dark:hover:bg-green-700 _dark:focus:ring-green-800">{{ __('Syllabus') }}</button>
    
        <button onclick="window.location.href='{{ route('course.students', $course) }}'" type="button" class="text-white bg-red-700 hover:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:bg-red-600 _dark:hover:bg-red-700 _dark:focus:ring-primary">{{ __('Students') }}</button>
    
        <button onclick="window.location.href='{{ route('course.attendance.index', $course) }}'" type="button" class="text-white bg-yellow-400 hover:bg-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:focus:ring-yellow-900">{{ __('Attendance') }}</button>
    
        <button onclick="window.location.href='{{ route('course.exam.index', $course) }}'" type="button" class="text-white bg-purple-700 hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-medium rounded-full text-sm px-5 py-2.5 text-center mb-2 _dark:bg-purple-600 _dark:hover:bg-purple-700 _dark:focus:ring-purple-900">{{ __('Exams') }}</button>
    
        <button onclick="window.location.href='{{ route('course.grade.index', $course) }}'" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:bg-blue-600 _dark:hover:bg-blue-700 _dark:focus:ring-blue-800">{{ __('Grades') }}</button>
    </div>
</div>
