<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyllabusPostRequest extends FormRequest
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


    public function messages()
    {
        return [
            'textbooks.*.textbook.required' => 'This textbook field is required.',
            'references.*.reference.required' => 'This recommended material field is required.',
            'outlinesAlb.*.text.required' => 'This outline field is required.',
            'outlinesEn.*.text.required' => 'This outline field is required.',
            'outcomesAlb.*.text.required' => 'This outcome field is required.',
            'outcomesAlb.*.text.min' => 'This text must be at least 5 characters.',
            'outcomesEn.*.text.required' => 'This outcome field is required.',
            'outcomesEn.*.text.min' => 'This text must be at least 5 characters.',
        ];
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'courseDescAlb.course_desc' => 'albanian course description',
            'courseDescEn.course_desc' => 'english course description',
            'courseObjectivesAlb.course_objective' => 'albanian course objectives',
            'courseObjectivesEn.course_objective' => 'english course objectives',
            'coreConceptsAlb.basic_concepts' => 'albanian core concepts',
            'coreConceptsEn.basic_concepts' => 'english core concepts',
            'additionalNotesAlb.lecturer_notes' => 'albanian additional notes',
            'additionalNotesEn.lecturer_notes' => 'english additional notes',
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
            'textbooks.*.textbook' => 'required|min:5',
            'references.*.reference' => 'nullable',
            'courseDescAlb.course_desc' => 'required|min:5',
            'courseDescEn.course_desc' => 'required|min:5',
            'courseObjectivesAlb.course_objective' => 'required|min:5',
            'courseObjectivesEn.course_objective' => 'required|min:5',
            'coreConceptsAlb.basic_concepts' => 'required|min:5',
            'coreConceptsEn.basic_concepts' => 'required|min:5',
            'outlinesAlb' => 'required|array|min:1',
            'outlinesEn' => 'required|array|min:1',
            'outlinesAlb.*.text' => 'required|min:5',
            'outlinesEn.*.text' => 'required|min:5',
            'outcomesAlb.*.text' => 'required|min:5',
            'outcomesEn.*.text' => 'required|min:5',
            'additionalNotesAlb.lecturer_notes' => 'nullable|required_with:additionalNotesEn.lecturer_notes',
            'additionalNotesEn.lecturer_notes' => 'nullable|required_with:additionalNotesAlb.lecturer_notes',
        ];
    }
}
