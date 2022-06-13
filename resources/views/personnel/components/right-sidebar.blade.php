@php
    // 'general_info', 'academic_info', 'appointments', 'publications_and_activities', 'contact_info', 'documents'])--}}
    $elements = [
        'general' =>[
            'label' => 'General Info',
            'icon' => 'badge',
            'fields' => [
                'title',
                'first_name',
                'last_name',
                'father_name',
                'birthdate',
                'birthplace_city',
                'birthplace_country_id',
                'gender',
                'photo',
                'id_document_type',
                'id_personal_number',
                'security_number',
                'employment_type',
                'internal_phone',
                'email',
                'office_number',
                'citizenship',
                'second_citizenship',
            ]
        ],
        'education' =>[
            'label' => 'Education',
            'icon' => 'academic-cap',
            'fields' => [
               
            ]
        ],
        'training' =>[
            'label' => 'Trainings',
            'icon' => 'file-certificate',
            'fields' => [
               
            ]
        ],
        'language' =>[
            'label' => 'Languages',
            'icon' => 'translate-2',
            'fields' => [
               
            ]
        ],
        'appointments' =>[
            'label' => 'Appointments',
            'icon' => 'evaluate',
            'fields' => [
               
            ]
        ],
        'publications' =>[
            'label' => 'Publications',
            'icon' => 'newspaper',
            'fields' => [
               
            ]
        ],
        'contact' =>[
            'label' => 'Contact',
            'icon' => 'mail',
            'fields' => [
               
            ]
        ],
        'documents' =>[
            'label' => 'Documents',
            'icon' => 'document-duplicate',
        ],
        'photo' =>[
            'label' => 'Photo',
            'icon' => 'camera',
            'fields' => [
               'photo'
            ]
        ],
    ];
@endphp
<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>
</div>
