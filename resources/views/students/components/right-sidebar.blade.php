@php
$elements = [
    'general_info' =>[
        'label' => 'General Info',
        'icon' => 'badge',
    ],
    'family' =>[
        'label' => 'Family',
        'icon' => 'user-group',
    ],
    'family_address' =>[
        'label' => 'Family Address',
        'icon' => 'location',
    ],
    'student_address' =>[
        'label' => 'Student Address',
        'icon' => 'location',
    ],
    'language_info' =>[
        'label' => 'Language Info',
        'icon' => 'translate-2',
    ],
    'high_school' =>[
        'label' => 'High School',
        'icon' => 'book-open',
    ],
    'previous_university' =>[
        'label' => 'Previous University',
        'icon' => 'academic-cap',
    ],
    'documents' =>[
        'label' => 'Confidential Documents',
        'icon' => 'document-duplicate',
    ],
    'registration_info' =>[
        'label' => 'Registration Info',
        'icon' => 'information-circle',
    ],
];
@endphp

<x-right-sidebar :elements="$elements"></x-right-sidebar>