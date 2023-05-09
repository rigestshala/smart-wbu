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
</div>
