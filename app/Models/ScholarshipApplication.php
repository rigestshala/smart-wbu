<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScholarshipApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'city',
        'school_name',
        'school_average',
        'interested_program_ids',
        'interested_scholarship',
        'applicant_message',
        'is_albanian',
        'status',
        'applicant_contacted',
        'admission_note',
        'country_id',
        'scholarship_id',
    ];

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function getInterestedProgramsAttribute()
    {
        $programIds = explode(',', $this->interested_program_ids);
        $interestedPrograms = StudyProgram::find($programIds);

        return $interestedPrograms;
    }
}
