<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Admission;

class AdmissionPostRequest extends FormRequest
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
    public function rules($id = null)
    {
        return [
            'first_name' => 'required|min:1|max:255',
            'last_name' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'gender' => ['required', Rule::in(array_keys(Admission::$gender))],
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:1|max:255',
            'birthplace_municipality' => 'required|min:1|max:255',
            'birthplace_city' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Admission::$document))],
            'id_personal_number' => 'required|min:1|max:255',
            'marital_status' => ['required', Rule::in(array_keys(Admission::$marital_status))],
            'blood' => ['required', Rule::in(Admission::$blood)],
            'citizenship' => 'required|exists:countries,id',
            'secondary_citizenship' => 'exists:countries,id',
            'personal_email' => ['required', 'string', 'email', 'max:255', Rule::unique('admissions')->ignore($id),],
            'phone' => 'required',

            'father_phone' => 'required|string|min:1|max:30',
            'father_profession' => 'required|string|min:1|max:100',
            'father_current_occupation' => 'required|string|min:1|max:100',
            'mother_phone' => 'required|string|min:1|max:30',
            'mother_profession' => 'required|string|min:1|max:100',
            'mother_current_occupation' => 'required|string|min:1|max:100',
            'home_phone' => 'required|string|min:1|max:30',

            'address' => 'required|string|min:1|max:100',
            'address_city' => 'required|string|min:1|max:100',
            'address_district' => 'required|string|min:1|max:100',
            'address_municipality' => 'required|string|min:1|max:100',
            'address_country_id' => 'required|exists:countries,id',

            //TODO: make validation for admission language


            'language.name' => 'sometimes',
            // 'language.is_native' => 'required|string|min:1|max:100',
            'language.level' => ['sometimes', Rule::in(array_keys(\App\Models\StudentLanguageInfo::$level))],
            // 'language.exam_type' => 'required',
            // 'language.exam_date' => 'required|date',
            'language.score' => 'sometimes|numeric|min:1|max:1000',

            'family_address' => 'required|string|min:1|max:100',
            'family_address_city' => 'required|string|min:1|max:100',
            'family_address_district' => 'required|string|min:1|max:100',
            'family_address_municipality' => 'required|string|min:1|max:100',
            'family_address_country_id' => 'required|exists:countries,id',

            'high_school.school_name' => 'required|string|min:1|max:100',
            // 'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
            'high_school.school_city' => 'required|string|min:1|max:100',
            'high_school.school_country_id' => 'required|exists:countries,id',
            'high_school.graduation_date' => 'required|date',
            'high_school.average' => 'required|numeric|min:0',
            'high_school.average_vkm' => 'numeric|min:0',
            'high_school.study_language_id' => 'required|exists:student_languages,id',
            'high_school.diploma_no' => 'required|string|min:1|max:100',
            'high_school.matriculation_no' => 'string|min:1|max:20',

            // 'university.school_name' => 'string|min:1|max:100',
            // 'university.school_city' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.school_country_id' => 'required_with:university.school_name|exists:countries,id',
            // 'university.graduation_date' => 'required_with:university.school_name|date',
            // 'university.average' => 'required_with:university.school_name|numeric|min:0',
            // 'university.study_language_id' => 'required_with:university.school_name|exists:student_languages,id',
            // 'university.diploma_no' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.faculty' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.department' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.program' => 'required_with:university.school_name|string|min:1|max:100',
            // 'university.matriculation_no' => 'required_with:university.school_name|string|min:1|max:20', 

            // 'discount_percent' => 'required|min:1|max:255',
            // 'scholarship_id' => 'required|min:1|max:255',
            // 'scholarship_percent' => 'required|min:1|max:255',

            'study_program_id'  => 'required|min:1|max:255',
            'graduated_from_beder'  => 'required|min:1|max:255',
            'note'  => 'required|min:1|max:255',
        ];
    }
}
