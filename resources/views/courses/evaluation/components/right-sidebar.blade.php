@php
$elements = [
    'general_info' =>[
        'label' => 'General Info',
        'icon' => 'information-circle',
        'fields' => [
            
        ]
    ],
    'evaluation' =>[
        'label' => 'Evaluation',
        'icon' => 'pencil-square',
        'fields' => [
            
        ]
    ],
    'ects-workload' =>[
        'label' => 'ECTS Workload',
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
</div>
