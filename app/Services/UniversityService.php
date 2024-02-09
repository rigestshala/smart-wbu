<?php

namespace App\Services;

use App\Models\Personnel;
use App\Models\PersonnelAppointment;

class UniversityService
{
    // Constants for personnel roles
    const PERSONNEL_ROLE_RECTOR = 1;

    // Constants for school units
    const SCHOOL_UNIT_UNIVERSITY_COLLEGE_BEDER = 55;

    public function getRector()
    {
        $rectorRoleAppointment = PersonnelAppointment::query()
            ->where('personnel_role_id', self::PERSONNEL_ROLE_RECTOR)
            ->where('school_unit_id', self::SCHOOL_UNIT_UNIVERSITY_COLLEGE_BEDER)
            ->active()
            ->first();

        $rector = Personnel::findOrFail($rectorRoleAppointment->personnel_id);

        return $rector;
    }
}
