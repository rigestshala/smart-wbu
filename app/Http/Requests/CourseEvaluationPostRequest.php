<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseEvaluationPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'midterm_count' => 'sometimes|required|min:0',
            'midterm_percent' => 'sometimes|required|min:0|max:100',
            'quiz_count' => 'sometimes|required|min:0',
            'quiz_percent' => 'sometimes|required|min:0|max:100',
            'project_count' => 'sometimes|required|min:0',
            'project_percent' => 'sometimes|required|min:0|max:100',
            'term_project_count' => 'sometimes|required|min:0',
            'term_project_percent' => 'sometimes|required|min:0|max:100',
            'lab_count' => 'sometimes|required|min:0',
            'lab_percent' => 'sometimes|required|min:0|max:100',
            'attendance_count' => 'sometimes|required|min:0',
            'attendance_percent' => 'sometimes|required|min:0|max:100',
            'off_classroom_study_hour' => 'required|min:0',
            'assignment_hour' => 'required|min:0',
            'midterm_hour' => 'required|min:0',
            'final_hour' => 'required|min:0',
            'other_count' => 'required|min:0',
            'other_hour' =>  'required|min:0',
        ];
    }
}
