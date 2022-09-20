<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\StudentPreviousEducation;
use App\Models\StudentLanguageInfo;
use App\Models\Student;

class StudentPostRequest extends FormRequest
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
            'first_name' => 'required|min:2|max:100',
            'last_name' => 'required|min:2|max:100',
            'father_name' => 'required|min:2|max:100',
            'gender' => ['required', Rule::in(array_keys(Student::$gender))],
            'photo' => 'nullable|image',
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:2|max:255',
            'birthplace_municipality' => 'required|min:2|max:255',
            'birthplace_city' => 'required|min:2|max:255',
            'birthplace_country_id' => 'required|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Student::$document))],
            'id_personal_number' => 'required|min:1|max:100',
            'marital_status' => ['required', Rule::in(array_keys(Student::$marital_status))],
            'blood' => ['nullable', Rule::in(Student::$blood)],
            'citizenship' => 'required|exists:countries,id',
            'secondary_citizenship' => 'exists:countries,id',
            'personal_email' => 'required|email|max:255',
            'phone' => 'required',
            'father_phone' => 'required|string|min:2|max:30',
            'father_profession' => 'required|string|min:2|max:100',
            'father_current_occupation' => 'required|string|min:2|max:100',
            'mother_phone' => 'required|string|min:2|max:30',
            'mother_profession' => 'required|string|min:2|max:100',
            'mother_current_occupation' => 'required|string|min:2|max:100',
            'home_phone' => 'required|string|min:2|max:30',

            'address' => 'required|string|min:2|max:100',
            'address_city' => 'required|string|min:2|max:100',
            'address_district' => 'required|string|min:2|max:100',
            'address_municipality' => 'required|string|min:2|max:100',
            'address_country_id' => 'required|exists:countries,id',

            //TODO: make validation for student language

            // 'language[0].language_id' => 'nullable|string|min:2|max:100',
            // 'language.is_native' => 'nullable|required_with:language[0].language_id|string|min:2|max:100',
            // 'language.level' => ['required', Rule::in(array_keys(StudentLanguageInfo::$level))],
            // 'language.exam_type' => 'required|string|min:2|max:100',
            // 'language.exam_date' => 'nullable|required_with:language.language_id|date',
            // 'language.score' => 'required|numeric',

            'family_address' => 'required|string|min:1|max:100',
            'family_address_city' => 'required|string|min:1|max:100',
            'family_address_district' => 'required|string|min:1|max:100',
            'family_address_municipality' => 'required|string|min:1|max:100',
            'family_address_country_id' => 'required|exists:countries,id',

            'high_school.school_name' => 'required|string|min:2|max:100',
            'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
            'high_school.school_city' => 'required|string|min:2|max:100',
            'high_school.school_country_id' => 'required|exists:countries,id',
            'high_school.graduation_date' => 'nullable|date',
            'high_school.average' => 'required|numeric|min:0',
            'high_school.average_vkm' => 'numeric|min:0',
            'high_school.study_language_id' => 'required|exists:student_languages,id',
            'high_school.diploma_no' => 'required|string|min:2|max:100',
            'high_school.matriculation_no' => 'string|min:2|max:20',

            'university.school_name' => 'nullable|string|min:2|max:100',
            'university.school_city' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_country_id' => 'nullable|required_with:university.school_name|exists:countries,id',
            'university.graduation_date' => 'nullable|required_with:university.school_name|date',
            'university.average' => 'nullable|required_with:university.school_name|numeric|min:0',
            'university.study_language_id' => 'nullable|required_with:university.school_name|exists:student_languages,id',
            'university.diploma_no' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.faculty' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.department' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.program' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.matriculation_no' => 'nullable|required_with:university.school_name|string|min:2|max:20',

            'matricullation_number' => 'max:100',
            'reg_date' => 'required|date',
            'is_graduated_beder' => 'required',
        ];
    }
}
