<?php

$pdfTemplatePath = 'templates/pdf/transcripts';

return [
  // Layout
  'maximum_page_height' => 290,

  'header_height' => 50, // 45 height + 5 bottom padding

  'student_data_height' => 37,

  'transcript_totals_height' => 55, //55,

  'footer_height' => 23, //16,

  // 'semester_title_height' => 22,
  'semester_title_height' => 5.52778 + 15 - 25, // 5.52778mm for semester title + 15mm for table titles
  'semester_course_height' => 3.5273809524, //4.6666,
  'semester_totals_height' => 45, //17 + 1, //18 + 1, // + 1 for the padding-bottom (1mm) of the last course
  'signature_height' => 19 + 1, //18 + 1, // + 1 for the padding-bottom (1mm) of the last course

  'semester_registration_check_date' => '1973-09-21 00:00:00', // TODO: why is it needed

  // Note: No more probations.
  // TODO: maybe move to another file
  // 'probation_bachelor_limit' => 1.00,
  // 'probation_bachelor_semester' => 5,
  // 'probation_master_science_limit' => 2.66,
  //'probation_master_professional_limit' => 2.33,
  'thesis_ects_limit_master_science' => 90,
  'thesis_ects_limit_master_professional' => 60,

  'student_transcript_save_folder' => storage_path('archive/student_affairs/transcripts/'),
  'student_transcript_save_folder_url' => storage_path('archive/student_affairs/transcripts/'),
  'student_transcript_printer_name' => 'HP LaserJet Professional P1102w',
  'student_transcript_control_no_begin' => \Carbon\Carbon::now()->format('y') . '001/',
  'student_transcript_control_no_seq_begin' => 0,
  'student_transcript_generation_file_en' => realpath('./print/student_affairs/official_transcript_en.php'),
  'student_transcript_generation_file_sh' => realpath('./print/student_affairs/official_transcript_sh.php'),
  'student_transcript_unofficial_generation_file_en' => realpath('./print/student_affairs/unofficial_transcript_en.php'),
  'student_transcript_unofficial_generation_file_sh' => realpath('./print/student_affairs/unofficial_transcript_sh.php'),

  'student_transcript_back_page_template_bachelor_en' => resource_path("$pdfTemplatePath/bachelor_en.pdf"),
  'student_transcript_back_page_template_bachelor_sh' => resource_path("$pdfTemplatePath/bachelor_sh.pdf"),
  'student_transcript_back_page_template_master_sci_en' => resource_path("$pdfTemplatePath/master_sci_en.pdf"),
  'student_transcript_back_page_template_master_sci_sh' => resource_path("$pdfTemplatePath/master_sci_sh.pdf"),
  'student_transcript_back_page_template_master_pro_en' => resource_path("$pdfTemplatePath/master_pro_en.pdf"),
  'student_transcript_back_page_template_master_pro_sh' => resource_path("$pdfTemplatePath/master_pro_sh.pdf"),
  'student_transcript_back_page_template_eng_master_pro_en' => resource_path("$pdfTemplatePath/master_eng_pro_en.pdf"),
  'student_transcript_back_page_template_eng_master_pro_sh' => resource_path("$pdfTemplatePath/master_eng_pro_sh.pdf"),
];