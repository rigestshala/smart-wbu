<?php

namespace App\Connectors;

class StudyProgramLanguageConnector extends Connector
{
    public $remoteTable = 'departmental_program_langs';
    public $localTable = 'study_program_languages';

    public function modifyQuery($query)
    {
        return $query->whereNotIn('program_rel_id', [10, 14, 21]);
    }

    public function columnMap()
    {
        return [
            'program_rel_id' => 'study_program_id',
            'lang_id' => 'language_id',
        ];
    }
}