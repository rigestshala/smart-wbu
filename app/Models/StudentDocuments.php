<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentDocuments extends Model
{
    use HasFactory;

    public static $documents = ['Contract', 'Decision of Acceptance', 'Declaration Document', 'Health Certificate',
                                'Identification Document', 'Language Certificate', 'Original Diploma', 'Original Transcript',
                                'Performance Document', 'Photos', 'Registration Form', 'Residence Permit'];

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
