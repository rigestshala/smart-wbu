@php
$elements = [
    'transfer_info' =>[
        'label' => 'Transfer Info',
        'icon' => 'badge',
        'fields' => [
            'transfer_type',
            'from_program_id',
            'to_program_id',
            'from_university',
            'from_faculty',
            'from_department',
            'from_program',
            'matricullation_no',
            'average',
            'transfer_date',
        ]
    ],
    'transfer_courses' =>[
        'label' => 'Transfer Courses',
        'icon' => 'book-open',
        'fields' => []
    ],
];
@endphp

<div class="_rounded-lg overflow-hidden _shadow">
    <x-right-sidebar :elements="$elements"></x-right-sidebar>
</div>
