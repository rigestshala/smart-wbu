<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCardApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'city',
        'municipality_unit',
        'street'
    ];

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getDatesFromFile()
    {
        $filePath = storage_path('app/json/student_cards_interval.json');
        if (file_exists($filePath)) {
            $json = file_get_contents($filePath);
            return json_decode($json, true);
        }

        return ['start_date' => null, 'end_date' => null]; 
    }

    public function setDatesInFile($startDate, $endDate)
    {
        $filePath = storage_path('app/json/student_cards_interval.json');
        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
        file_put_contents($filePath, json_encode($data));
    }
}
