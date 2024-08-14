@php
$elements = [
    'general_info' =>[
        'label' => 'General Info',
        'icon' => 'badge',
        'fields' => [
            'first_name',
            'last_name',
            'father_name',
            'gender',
            'birthdate',
            'birthplace_district',
            'birthplace_municipality',
            'birthplace_city',
            'birthplace_country_id',
            'id_document_type',
            'id_personal_number',
            'marital_status',
            'blood',
            'citizenship',
            'secondary_citizenship',
            'personal_email',
            'phone',
        ]
    ],
    'family' =>[
        'label' => 'Family',
        'icon' => 'user-group',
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
    'family_address' =>[
        'label' => 'Family Address',
        'icon' => 'location',
        'fields' => [
            'family_address',
            'family_address_city',
            'family_address_district',
            'family_address_municipality',
            'family_address_country_id',
        ]
    ],
    'student_address' =>[
        'label' => 'Student Address',
        'icon' => 'location',
        'fields' => [
            'address',
            'address_city',
            'address_district',
            'address_municipality',
            'address_country_id',
        ]
    ],
    'language_info' =>[
        'label' => 'Language Info',
        'icon' => 'translate-2',
        'fields' => array_keys($errors->get('language.*')),
    ],
    'high_school' =>[
        'label' => 'High School',
        'icon' => 'book-open',
        'fields' => [
            'high_school.school_name',
            'high_school.school_type',
            'high_school.school_city',
            'high_school.school_country_id',
            'high_school.graduation_date',
            'high_school.average',
            'high_school.average_vkm',
            'high_school.study_language_id',
            'high_school.diploma_no',
            'high_school.matriculation_no',

        ]
    ],
    'previous_university' =>[
        'label' => 'Previous University',
        'icon' => 'academic-cap',
        'fields' => [
            'university.school_name',
            'university.school_city',
            'university.school_country_id',
            'university.graduation_date',
            'university.average',
            'university.study_language_id',
            'university.diploma_no',
            'university.faculty',
            'university.department',
            'university.program',
            'university.matriculation_no',
        ]
    ],
    'documents' =>[
        'label' => 'Documents',
        'icon' => 'document-duplicate',
        'fields' => [
            
        ]
    ],
    'photo' =>[
        'label' => 'Photo',
        'icon' => 'camera',
        'fields' => [
            'photo',
        ]
    ],
    'program_and_scholarship' =>[
        'label' => 'Program & Scholarship',
        'icon' => 'money',
        'fields' => [
            'study_program_id',
            'scholarship_id',
            'scholarship_percent',
            'scholarship_amount',
        ]
    ],
    'registration_info' =>[
        'label' => 'Registration Info',
        'icon' => 'information-circle',
        'fields' => [
            'matriculation_number',
            'reg_date',
            'graduated_from_beder',
            'email',
        ]
    ],
];

$currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();
if ($currentRoute === 'student.register') {
    unset($elements['photo']);
}elseif ($currentRoute === 'student.edit') {
    unset($elements['program_and_scholarship']);
}

@endphp

<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>
</div>
