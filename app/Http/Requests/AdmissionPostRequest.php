<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\StudentPreviousEducation;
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
    public function rules()
    {
        return [
            'first_name' => 'required|min:2|max:255',
            'last_name' => 'required|min:2|max:255',
            'father_name' => 'required|min:2|max:255',
            'gender' => ['required', Rule::in(array_keys(Admission::$gender))],
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:2|max:255',
            'birthplace_municipality' => 'required|min:2|max:255',
            'birthplace_city' => 'required|min:2|max:255',
            'birthplace_country_id' => 'required|max:255|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Admission::$document))],
            'id_personal_number' => 'required|min:2|max:255',
            'marital_status' => ['required', Rule::in(array_keys(Admission::$marital_status))],
            'blood' => ['', Rule::in(Admission::$blood)],
            'citizenship' => 'required|exists:countries,id',
            'secondary_citizenship' => 'exists:countries,id',
            'personal_email' => 'required|email|max:255',
            'phone' => 'max:30',

            'father_phone' => 'max:30',
            'father_profession' => 'required|string|min:2|max:100',
            'father_current_occupation' => 'required|string|min:2|max:100',
            'mother_phone' => 'max:30',
            'mother_profession' => 'required|string|min:2|max:100',
            'mother_current_occupation' => 'required|string|min:2|max:100',
            'home_phone' => 'required|string|min:2|max:30',

            'address' => 'required|string|min:2|max:100',
            'address_city' => 'required|string|min:2|max:100',
            'address_district' => 'required|string|min:2|max:100',
            'address_municipality' => 'required|string|min:2|max:100',
            'address_country_id' => 'required|exists:countries,id',

            //TODO: make validation for admission language


            'language[0].language_id' => 'nullable|string|min:0|max:100',
            'language[0].is_native' => 'nullable|required_with:language[0].language_id|string|min:2|max:100',
            'language[0].level' => ['nullable|required_with:language[0].language_id|', Rule::in(array_keys(\App\Models\StudentLanguageInfo::$level))],
            'language[0].exam_type' => 'nullable|required_with:language[0].language_id|',
            'language[0].exam_date' => 'nullable|required_with:language[0].language_id|date',
            'language[0].score' => 'nullable|required_with:language[0].language_id|numeric|min:2|max:1000',

            'family_address' => 'required|string|min:2|max:100',
            'family_address_city' => 'required|string|min:2|max:100',
            'family_address_district' => 'required|string|min:2|max:100',
            'family_address_municipality' => 'required|string|min:2|max:100',
            'family_address_country_id' => 'required|exists:countries,id',

            'high_school.school_name' => 'required|string|min:2|max:100',
            'high_school.school_type' => ['required', Rule::in(array_keys(StudentPreviousEducation::$school_types))],
            'high_school.school_city' => 'required|string|min:2|max:100',
            'high_school.school_country_id' => 'required|exists:countries,id',
            'high_school.graduation_date' => 'date|nullable',
            'high_school.average' => 'required|numeric|min:0|max:100',
            'high_school.average_vkm' => 'numeric|min:0|max:100',
            'high_school.study_language_id' => 'required|exists:student_languages,id',
            'high_school.diploma_no' => 'required|string|min:2|max:100',
            'high_school.matriculation_no' => 'string|min:2|max:20',

            'university.school_name' => 'nullable|string|min:2|max:100',
            'university.school_city' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_country_id' => 'nullable|required_with:university.school_name|exists:countries,id',
            'university.graduation_date' => 'nullable|required_with:university.school_name|date',
            'university.matriculation_no' => 'nullable|required_with:university.school_name|string|min:2|max:20',
            'university.diploma_no' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.average' => 'nullable|required_with:university.school_name|numeric|min:0',
            'university.study_language_id' => 'nullable|required_with:university.school_name|exists:student_languages,id',

            'discount_percent' => 'nullable|min:2|max:255',
            'scholarship_id' => 'nullable|min:0|max:255',
            'scholarship_percent' => 'nullable|min:2|max:255',

            'study_program_id'  => 'required|min:0|max:255',
            'graduated_from_beder'  => 'required|min:0|max:255',
            'note'  => 'required|min:2|max:255',
        ];
    }
}
