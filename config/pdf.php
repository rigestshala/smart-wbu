<?php

return [
    'mode'                  => 'utf-8',
    'format'                => 'A4',
    'author'                => '',
    'subject'               => '',
    'keywords'              => '',
    'creator'               => 'Bedër Information Services',
    'display_mode'          => 'fullpage',
    'tempDir'               => storage_path('pdf'),

    'margin_left'           => '20',
    'margin_right'          => '20',
    'margin_top'            => '45',
    'margin_bottom'         => '45',
    'margin_header'         => '5',
    'margin_footer'         => '15',
    'orientation'           => 'portrait',
  
    'font_path' => resource_path('fonts/transcripts'),
  'font_data' => [
    'hcondensed' => [
      'R' => 'HENDCON.TTF',
      'B' => 'HENDCONB.TTF',
      'I' => 'HENDCONT.TTF',
      'BI' => 'HENDCOBT.TTF',
    ],
    'consolas' => [
      'R' => 'CONSOLA_3.TTF',
      'B' => 'CONSOLAB_3.TTF',
      'I' => 'CONSOLAI_3.TTF',
      'BI' => 'CONSOLAZ_3.TTF',
    ],
  ],
];
