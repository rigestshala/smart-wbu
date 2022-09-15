@php
$elements = [
    'general_info' =>[
        'label' => 'General Info',
        'icon' => 'information-circle',
    ],
    'materials' =>[
        'label' => 'Materials',
        'icon' => 'book-open',
        'fields' => [
            'father_phone',
            'father_profession',
            'father_current_occupation',
            'mother_phone',
            'mother_profession',
            'mother_current_occupation',
            'home_phone',
        ]
    ],
    'description' =>[
        'label' => 'Description',
        'icon' => 'newspaper',
        'fields' => [
            'family_address',
            'family_address_city',
        ]
    ],
    'objectives' =>[
        'label' => 'Objectives',
        'icon' => 'newspaper',
        'fields' => [
            'address',
            'address_city',
        ]
    ],
    'core_concepts' =>[
        'label' => 'Core Concepts',
        'icon' => 'newspaper',
        'fields' => [
            'language.name',
            'language.level',
        ]
    ],
    'outline_albanian' =>[
        'label' => 'Outline-Albanian',
        'icon' => 'puzzle-piece',
        'fields' => [
            'high_school.school_name',
            'high_school.school_type',
        ]
    ],
    'outline_english' =>[
        'label' => 'Outline-English',
        'icon' => 'puzzle-piece',
        'fields' => [
            'high_school.school_name',
            'high_school.school_type',
        ]
    ],
    'outcome_albanian' =>[
        'label' => 'Outcome Albanian',
        'icon' => 'list-bullet',
        'fields' => [
            'university.school_name',
            'university.school_city',
        ]
    ],
    'outcome_english' =>[
        'label' => 'Outcome English',
        'icon' => 'list-bullet',
        'fields' => [
            'discount_percent',
            'scholarship_id',
            'scholarship_percent',
        ]
    ],
    'additional_notes' =>[
        'label' => 'Additional Notes',
        'icon' => 'pencil-square',
        'fields' => [
            'study_program_id',
            'graduated_from_beder',
        ]
    ],
];
@endphp

<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>
</div>
