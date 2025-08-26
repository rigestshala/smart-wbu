<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Admission;
use App\Models\AdmissionLanguage;
use App\Models\AdmissionPreviousEducation;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;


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

    protected function failedValidation(Validator $validator)
    {
        if(request()->isJson()){
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422));
                throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
}

        parent::failedValidation($validator);
    }


    public function messages()
    {
        return [
            'language.*.is_native.required_with' => 'The native field is required when a language option is selected',
            'language.*.level.required_with' => 'The level field is required when a language option is selected',
            'language.*.exam_type.required_with' => 'The exam type field is required when a language option is selected',
            'language.*.exam_date.required_with'    => 'The exam date field is required when a language option is selected',
            'language.*.score.required_with' => 'The score field is required when a language option is selected',

            'birthplace_district.required' => 'District is required',
            'birthplace_municipality.required' => 'Municipality is required',
            'birthplace_city.required' => 'City is required',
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
            'first_name' => 'required|min:2|max:100|regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\s]+$/u',
            'last_name' => 'required|min:2|max:100|regex:/^[a-zA-ZÀ-ÖØ-öø-ÿ\s]+$/u',
            'father_name' => 'required|min:2|max:100',
            'gender' => ['required', Rule::in(array_keys(Admission::$gender))],
            'birthdate' => 'required|date|date_format:Y-m-d',
            'birthplace_district' => 'required|min:2|max:255',
            'birthplace_municipality' => 'required|min:2|max:255',
            'birthplace_city' => 'required|min:2|max:255',
            'birthplace_country_id' => 'required|exists:countries,id',
            'id_document_type' => ['required', Rule::in(array_keys(Admission::$document))],
            'id_personal_number' => 'required|min:2|max:255',
            'marital_status' => ['required', Rule::in(array_keys(Admission::$marital_status))],
            'blood' => ['nullable', Rule::in(Admission::$blood)],
            'citizenship' => 'required|exists:countries,id',
            'secondary_citizenship' => 'exists:countries,id',
            'personal_email' => 'required|email|max:255',
            'phone' => 'required|regex:/^[0-9+\-()\s]*$/|max:30',

            'father_phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|max:30',
            'father_profession' => 'required|string|min:2|max:100',
            'father_current_occupation' => 'required|string|min:2|max:100',
            'mother_phone' => 'nullable|regex:/^[0-9+\-()\s]*$/|max:30',
            'mother_profession' => 'required|string|min:2|max:100',
            'mother_current_occupation' => 'required|string|min:2|max:100',
            'home_phone' => 'required|regex:/^[0-9+\-()\s]*$/|min:2|max:30',

            'address' => 'required|string|min:2|max:100',
            'address_city' => 'required|string|min:2|max:100',
            'address_district' => 'required|string|min:2|max:100',
            'address_municipality' => 'required|string|min:2|max:100',
            'address_country_id' => 'required|exists:countries,id',

            'language.*.language_id' => 'required',
            'language.*.is_native' => 'nullable|required_with:language.*.language_id|boolean',
            'language.*.level' => ['nullable', 'required_with:language.*.language_id', Rule::in(AdmissionLanguage::$level)],
            'language.*.exam_type' => 'nullable|string|required_with:language.*.language_id',
            'language.*.exam_date' => 'nullable',
            'language.*.score' => 'nullable',

            'family_address' => 'required|string|min:2|max:100',
            'family_address_city' => 'required|string|min:2|max:100',
            'family_address_district' => 'required|string|min:2|max:100',
            'family_address_municipality' => 'required|string|min:2|max:100',
            'family_address_country_id' => 'required|exists:countries,id',

            'high_school.school_name' => 'required|string|min:2|max:100',
            'high_school.school_type' => ['required', Rule::in(AdmissionPreviousEducation::$school_types)],
            'high_school.school_city' => 'required|string|min:2|max:100',
            'high_school.school_country_id' => 'required|exists:countries,id',
            'high_school.graduation_date' => 'nullable|date|date_format:Y-m-d',
            'high_school.average' => 'required|numeric|min:0|max:100',
            'high_school.average_vkm' => 'nullable|numeric|min:0|max:100',
            'high_school.study_language_id' => 'required|exists:student_languages,id',
            'high_school.diploma_no' => 'required|string|min:2|max:100',
            'high_school.matriculation_no' => 'nullable|string|min:2|max:20',

            'university.school_name' => 'nullable|string|min:2|max:100',
            'university.school_type' => ['required_with:university.school_name', Rule::in(AdmissionPreviousEducation::$school_types)],
            'university.faculty' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.department' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.program' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_city' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.school_country_id' => 'nullable|required_with:university.school_name|exists:countries,id',
            'university.graduation_date' => 'nullable|date|date_format:Y-m-d',
            'university.matriculation_no' => 'nullable|required_with:university.school_name|string|min:2|max:20',
            'university.diploma_no' => 'nullable|required_with:university.school_name|string|min:2|max:100',
            'university.average' => 'nullable|required_with:university.school_name|numeric|min:0|max:100',
            'university.study_language_id' => 'nullable|required_with:university.school_name|exists:student_languages,id',

            'discount_percent' => 'nullable',
            'scholarship_percent' => 'required_with:scholarship_id|numeric|min:0|max:100',

            'study_program_id'  => 'required',
            'is_alumni' => 'required',
            'graduated_from_beder'  => 'required_if:is_alumni,null',
            'note'  => 'nullable|min:2|max:255',
        ];

        if (request()->input('scholarship_percent') > 0) {
            $rules['scholarship_id'] = 'required|exists:scholarships,id';
        }
    
        return $rules;
    }
}
