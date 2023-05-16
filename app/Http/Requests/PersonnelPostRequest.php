<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Personnel;

class PersonnelPostRequest extends FormRequest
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
            'title' => ['required', 'min:1', 'max:100', Rule::in(array_values(Personnel::$title))],
            'first_name' => 'required|min:1|max:100',
            'last_name' => 'required|min:1|max:100',
            'father_name' => 'max:100',
            'birthdate' => 'required|date',
            'birthplace_city' => 'max:100',
            'birthplace_country_id' => 'required|exists:countries,id',
            'gender' => ['required', Rule::in(array_keys(Personnel::$gender))],
            // 'photo' => ($id === null) ? 'required' : '',
            'id_document_type' => ['required', Rule::in(Personnel::$document)],
            'id_personal_number' => 'max:100',
            'security_number' => 'max:100',
            'employment_type' => 'required',
            'internal_phone' => 'max:30',
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('personnel')->ignore($this->route('personnel')),],
            'office_number' => 'required|max:20',
            'citizenship' => 'required|exists:countries,id',
            'second_citizenship' => 'exists:countries,id',

            // 'education.degree.*' => ['required', 'min:1', 'max:255', Rule::in( array_keys( PersonnelEducationInfo::$degree) )],
            // 'education.is_ongoing.*' => ['required', Rule::in(array_keys(PersonnelEducationInfo::$is_ongoing))],
            // 'education.year_completed.*' => 'required',
            // 'education.university.*' => 'required|string|min:1|max:100',
            // 'education.faculty.*' => 'required|string|min:1|max:100',
            // 'education.department.*' => 'required|string|min:1|max:100',
            // 'education.program.*' => 'required|string|min:1|max:100',
            // 'education.country_id.*' => 'required|min:1|max:255|exists:countries,id',
        ];
    }
}
