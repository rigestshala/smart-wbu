<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Personnel;
use App\Models\PersonnelEducationInfo;
use Illuminate\Support\Facades\Auth;

class PersonnelPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::user()->is_human_resources;
    }


    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'education.*.year_completed.required_if' => 'Completed year field is required when education is not ongoing',
        ];
    }


    public function attributes()
    {
        return [
            'education.*.degree' => 'degree',
            'education.*.is_ongoing' => 'is ongoing',
            'education.*.year_completed' => 'completed year',
            'education.*.university' => 'university',
            'education.*.faculty' => 'faculty',
            'education.*.department' => 'department',
            'education.*.program' => 'program',
            'education.*.country_id' => 'country',
            
            'training.*.type' => 'training type',
            'training.*.topic' => 'training topic',
            'training.*.year_completed' => 'completed year',
            'training.*.institution' => 'training institution',
            'training.*.country_id' => 'training country',

            'language.*.language_id' => 'language',
            'language.*.is_main' => 'is main',
            'language.*.level' => 'level',
            'language.*.exam_type' => 'exam type',
            'language.*.score' => 'score',

            'appointment.*.role_type' => 'role type',
            'appointment.*.personnel_role_id' => 'position',
            'appointment.*.appointment_type' => 'appointment type',
            'appointment.*.school_unit_id' => 'shchool unit',
            'appointment.*.start_date' => 'start date',
            'appointment.*.end_date' => 'end date',
            'appointment.*.is_main' => 'is main',

            'publication.*.pub_type_id' => 'publication type',
            'publication.*.citation' => 'citation',


        ];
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
            'first_name' => 'required|min:2|max:100',
            'last_name' => 'required|min:2|max:100',
            'father_name' => 'nullable|min:2|max:100',
            'birthdate' => 'required|date_format:Y-m-d',
            'birthplace_city' => 'nullable|min:2|max:100',
            'birthplace_country_id' => 'required|exists:countries,id',
            'gender' => ['required', Rule::in(array_keys(Personnel::$gender))],
            // 'photo' => ($id === null) ? 'required' : '',
            'id_document_type' => ['required', Rule::in(Personnel::$document)],
            'id_personal_number' => 'required|min:1|max:100',
            'security_number' => 'nullable|min:2|max:100',
            'employment_type' => 'required',
            'internal_phone' => 'nullable|min:2|max:30',
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('personnel')->ignore($this->route('personnel')),],
            'office_number' => 'max:20',
            'citizenship' => 'required|exists:countries,id',
            'second_citizenship' => 'exists:countries,id',

            'education.*.degree' => ['required', 'min:1', 'max:255', Rule::in(PersonnelEducationInfo::$degree)],
            'education.*.is_ongoing' => ['required', Rule::in(PersonnelEducationInfo::$is_ongoing)],
            'education.*.year_completed' => 'required_if:education.*.is_ongoing,false',
            'education.*.university' => 'required|string|min:1|max:100',
            'education.*.faculty' => 'required|string|min:1|max:100',
            'education.*.department' => 'required|string|min:1|max:100',
            'education.*.program' => 'required|string|min:1|max:100',
            'education.*.country_id' => 'required|min:1|max:255|exists:countries,id',

            'training.*.type' => 'required|string|min:3|max:200',
            'training.*.topic' => 'required|string|min:1|max:200',
            'training.*.year_completed' => 'required',
            'training.*.institution' => 'required|string|min:1|max:100',
            'training.*.country_id' => 'required|string|min:1|max:100',

            'language.*.language_id' => 'required',
            'language.*.is_main' => 'required',
            // 'language.*.level' => 'required',
            // 'language.*.exam_type' => 'required|min:1|max:100',
            // 'language.*.score' => 'required|min:1|max:100',

            'appointment.*.role_type' => 'required',
            'appointment.*.personnel_role_id' => 'required',
            'appointment.*.school_unit_id' => 'required',
            'appointment.*.appointment_type' => 'required',
            'appointment.*.start_date' => 'required|date_format:Y-m-d|before:appointment.*.end_date',
            'appointment.*.end_date' => 'required|date_format:Y-m-d|after:appointment.*.start_date|after_or_equal:today',
            'appointment.*.is_main' => 'required',

            'publication.*.pub_type_id' => 'required',
            'publication.*.citation' => 'required',
        ];
    }
}
