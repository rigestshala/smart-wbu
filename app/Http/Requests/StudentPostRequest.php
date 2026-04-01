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
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'language.*.is_native.required_with' => 'The native field is required when a language option is selected',
            'language.*.level.required_with' => 'The level field is required when a language option is selected',
            'language.*.exam_type.required_with' => 'The exam type field is required when a language option is selected',
            'language.*.exam_date.required_with'    => 'The exam date field is required when a language option is selected',
            'language.*.score.required_with' => 'The score field is required when a language option is selected',
        ];
    }

    public function attributes()
    {
        return [
            'high_school.school_name' => 'school name',
            'high_school.school_type' => 'school type',
            'high_school.school_city' => 'city',
            'high_school.school_country_id' => 'country',
            'high_school.graduation_date' => 'graduation date',
            'high_school.average' => 'average',
            'high_school.average_vkm' => 'average vkm',
            'high_school.study_language_id' => 'study language',
            'high_school.diploma_no' => 'diploma number',
            'high_school.matriculation_no' => 'matricullation number',

            'university.school_name' => 'university name',
            'university.school_type' => 'university type',
            'university.school_city' => 'city',
            'university.school_country_id' => 'country',
            'university.graduation_date' => 'graduation date',
            'university.matriculation_no' => 'matricullation number',
            'university.diploma_no' => 'diploma number',
            'university.average' => 'average',
            'university.study_language_id' => 'study language',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
	$rules = [
            'first_name' => 'required|min:2|max:100',
            'last_name' => 'required|min:2|max:100|',//regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\s()]+$/u,
            'father_name' => 'required|min:2|max:100',
            'gender' => ['required', Rule::in(array_keys(Student::$gender))],
            'photo' => 'nullable|image',
            'birthdate' => 'required|date|date_format:Y-m-d',
            'birthplace_district' => 'max:255', //required|min:2
            'birthplace_municipality' => 'max:255', //required|min:2
            'birthplace_city' => 'nullable|min:2|max:255', //required
            'birthplace_country_id' => 'required|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Student::$document))],
            'id_personal_number' => 'required|min:1|max:100',
            'marital_status' => ['required', Rule::in(array_keys(Student::$marital_status))],
            'blood' => ['nullable', Rule::in(Student::$blood)],
            // 'citizenship' => 'required|exists:countries,id',
            // 'secondary_citizenship' => 'exists:countries,id',

            'citizenship_str' => 'max:100',
            'citizenship_str_en' => 'max:100',

            'personal_email' => 'nullable|email|max:255', //required
            'phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|max:30', //required

            'father_phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|max:30',
            'father_profession' => 'nullable|string|min:2|max:100', // required
            'father_current_occupation' => 'nullable|string|min:2|max:100', // required
            'mother_phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|max:30',
            'mother_profession' => 'nullable|string|min:2|max:100', // required
            'mother_current_occupation' => 'nullable|string|min:2|max:100', // required
            'home_phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|min:2|max:30', // required

            'address' => 'nullable|string|min:2|max:100',
            'address_city' => 'nullable|string|min:2|max:100',
            'address_district' => 'nullable|string|min:2|max:100',
            'address_municipality' => 'nullable|string|min:2|max:100',
            'address_country_id' => 'nullable|exists:countries,id',

            //TODO: fix validation for student language

            'language.*.language_id' => 'required',
            'language.*.is_native' => 'nullable',
            'language.*.level' => ['nullable', 'required_with:language.*.language_id', Rule::in(StudentLanguageInfo::$level)],
            'language.*.exam_type' => 'nullable',
            'language.*.exam_date' => 'nullable',
            'language.*.score' => 'nullable',

            'family_address' => 'nullable|string|min:1|max:100', //required
            'family_address_city' => 'nullable|string|min:1|max:100', //required
            'family_address_district' => 'nullable|string|min:1|max:100', //required
            'family_address_municipality' => 'nullable|string|min:1|max:100', //required
            'family_address_country_id' => 'nullable|exists:countries,id', //required

            'high_school.school_name' => 'nullable|string|min:2|max:100',
            'high_school.school_type' => ['nullable', Rule::in(StudentPreviousEducation::$school_types)],
            'high_school.school_city' => 'nullable|string|min:2|max:100',
            'high_school.school_country_id' => 'nullable|exists:countries,id',
            'high_school.graduation_date' => 'nullable|date|date_format:Y-m-d',
            'high_school.average' => 'nullable|numeric|min:0|max:100',
            'high_school.average_vkm' => 'nullable|numeric|min:0|max:100',
            'high_school.study_language_id' => 'nullable|exists:student_languages,id',
            'high_school.diploma_no' => 'nullable|string|min:2|max:100',
            'high_school.matriculation_no' => 'nullable|string|min:2|max:20',

            'university.school_name' => 'nullable|string|min:2|max:100',
            'university.school_type' => ['required_with:university.school_name', Rule::in(StudentPreviousEducation::$school_types)],
            'university.faculty' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.department' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.program' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_city' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_country_id' => 'nullable|required_with:university.school_name|exists:countries,id',
            'university.graduation_date' => 'nullable|date|date_format:Y-m-d',
            'university.average' => 'nullable|required_with:university.school_name|numeric|min:0|max:100',
            'university.study_language_id' => 'nullable|required_with:university.school_name|exists:student_languages,id',
            'university.diploma_no' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.matriculation_no' => 'nullable|required_with:university.school_name|string',

            'matriculation_number' => 'max:100',
            'reg_date' => 'required|date',
            'is_alumni' => 'required',

            'discount_percent' => 'nullable',
            'scholarship_percent' => 'required_with:scholarship_id|numeric|min:0|max:100',
        ];

        if (request()->input('scholarship_percent') > 0) {
            $rules['scholarship_id'] = 'required|exists:scholarships,id';
        }
    
        return $rules;
    }
}
