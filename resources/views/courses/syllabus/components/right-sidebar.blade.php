@php
$elements = [
    'general_info' =>[
        'label' => __('right_sidebar.general_info'),
        'icon' => 'information-circle',
    ],
    'materials' =>[
        'label' => __('right_sidebar.materials'),
        'icon' => 'book-open',
        'fields' => array_merge(array_keys($errors->get('textbooks.*')), array_keys($errors->get('references.*')))
    ],
    'description' =>[
        'label' => __('right_sidebar.description'),
        'icon' => 'newspaper',
        'fields' => [
            'courseDescAlb.course_desc',
            'courseDescEn.course_desc',
        ]
    ],
    'objectives' =>[
        'label' => __('right_sidebar.objectives'),
        'icon' => 'newspaper',
        'fields' => [
            'courseObjectivesAlb.course_objective',
            'courseObjectivesEn.course_objective',
        ]
    ],
    'core_concepts' =>[
        'label' => __('right_sidebar.core_concepts'),
        'icon' => 'newspaper',
        'fields' => [
            'coreConceptsAlb.basic_concepts',
            'coreConceptsEn.basic_concepts',
        ]
    ],
    'outline_albanian' =>[
        'label' => __('right_sidebar.outlines_albanian'),
        'icon' => 'puzzle-piece',
        'fields' => array_keys($errors->get('outlinesAlb.*'))
    ],
    'outline_english' =>[
        'label' => __('right_sidebar.outlines_english'),
        'icon' => 'puzzle-piece',
        'fields' => array_keys($errors->get('outlinesEn.*'))
    ],
    'outcomes' =>[
        'label' => __('right_sidebar.outcomes'),
        'icon' => 'list-bullet',
        'fields' => array_merge(array_keys($errors->get('outcomesAlb*')), array_keys($errors->get('outcomesEn*')))
    ],
    'additional_notes' =>[
        'label' => __('right_sidebar.additional_notes'),
        'icon' => 'pencil-square',
        'fields' => [
            'additionalNotesAlb.lecturer_notes',
            'additionalNotesEn.lecturer_notes',
        ]
    ],
    'evaluation' =>[
        'label' => __('Evaluation'),
        'icon' => 'pencil-square',
        'fields' => [
            
        ]
    ],
];
@endphp

<div class="_rounded-lg sticky overflow-hidden _shadow" style="top: 240px">
    <x-right-sidebar :elements="$elements" :withscroll="true"></x-right-sidebar>
    
    @if (!request()->is('course-syllabus-recover*'))
    <div class="mt-2 sm:mt-3">   
        <button onclick="window.location.href='{{ route('course.students', $course) }}'" type="button" class="text-white bg-red-700 hover:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:bg-red-600 _dark:hover:bg-red-700 _dark:focus:ring-primary text-xs">{{ __('quick_links.students') }}</button>
        <button onclick="window.location.href='{{ route('course.attendance.index', $course) }}'" type="button" class="text-white bg-blue-400 hover:bg-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:focus:ring-yellow-900 text-xs">{{ __('quick_links.attendance') }}</button>
        <button onclick="window.location.href='{{ route('course.exam.index', $course) }}'" type="button" class="text-white bg-purple-700 hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-medium rounded-full text-sm px-5 py-2.5 text-center mb-2 _dark:bg-purple-600 _dark:hover:bg-purple-700 _dark:focus:ring-purple-900 text-xs">{{ __('Evaluation') }}</button>
        
        @if(false) 
            <button onclick="window.location.href='{{ route('course.grade.index', $course) }}'" type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 _dark:bg-blue-600 _dark:hover:bg-blue-700 _dark:focus:ring-blue-800">{{ __('quick_links.grades') }}</button>
        @endif
    
    </div>
    @endif
</div>

<script>
    function scrollToElementWithOffset(selector, offset = 0) {
    const element = document.querySelector(selector);
    if (!element) return;

    const topPos = element.getBoundingClientRect().top + window.scrollY;

    window.scrollTo({
        top: topPos - offset,
        behavior: 'smooth'
    });
    }
</script>
