@php
$elements = [
    'general_info' =>[
        'label' => 'General Info',
        'icon' => 'information-circle',
    ],
    'materials' =>[
        'label' => 'Materials',
        'icon' => 'book-open',
        'fields' => array_merge(array_keys($errors->get('textbooks.*')), array_keys($errors->get('references.*')))
    ],
    'description' =>[
        'label' => 'Description',
        'icon' => 'newspaper',
        'fields' => [
            'courseDescAlb.course_desc',
            'courseDescEn.course_desc',
        ]
    ],
    'objectives' =>[
        'label' => 'Objectives',
        'icon' => 'newspaper',
        'fields' => [
            'courseObjectivesAlb.course_objective',
            'courseObjectivesEn.course_objective',
        ]
    ],
    'core_concepts' =>[
        'label' => 'Core Concepts',
        'icon' => 'newspaper',
        'fields' => [
            'coreConceptsAlb.basic_concepts',
            'coreConceptsEn.basic_concepts',
        ]
    ],
    'outline_albanian' =>[
        'label' => 'Outline-Albanian',
        'icon' => 'puzzle-piece',
        'fields' => array_keys($errors->get('outlinesAlb.*'))
    ],
    'outline_english' =>[
        'label' => 'Outline-English',
        'icon' => 'puzzle-piece',
        'fields' => array_keys($errors->get('outlinesEn.*'))
    ],
    'outcome_albanian' =>[
        'label' => 'Outcome Albanian',
        'icon' => 'list-bullet',
        'fields' => array_keys($errors->get('outcomeAlb.*'))
    ],
    'outcome_english' =>[
        'label' => 'Outcome English',
        'icon' => 'list-bullet',
        'fields' => array_keys($errors->get('outcomeEn.*'))
    ],
    'additional_notes' =>[
        'label' => 'Additional Notes',
        'icon' => 'pencil-square',
        'fields' => [
            'additionalNotesAlb.lecturer_notes',
            'additionalNotesEn.lecturer_notes',
        ]
    ],
];
@endphp

<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>

    <div class="mt-6 sm:mt-8">
        <button onclick="window.location.href='{{ route('course.evaluation.show', $course) }}'" type="button" class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Evaluation</button>
    
        <button onclick="window.location.href='{{ route('course.students', $course) }}'" type="button" class="text-white bg-red-700 hover:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">Students</button>
    
        <button onclick="window.location.href='{{ route('course.attendance.index', $course) }}'" type="button" class="text-white bg-yellow-400 hover:bg-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:focus:ring-yellow-900">Attendance</button>
    
        <button onclick="window.location.href='{{ route('course.exam.index', $course) }}'" type="button" class="text-white bg-purple-700 hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-medium rounded-full text-sm px-5 py-2.5 text-center mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">Exams</button>
    
        <button onclick="window.location.href='{{ route('course.grade.index', $course) }}'" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Grades</button>
    </div>
</div>
