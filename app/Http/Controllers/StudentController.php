<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Student;
use App\Models\Country;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.create', [
            'countries' => Country::all(),
        ]);
    }

    public function store(Request $request)
    {

        $this->validateStudent();
        $student = Student::create($request->input());

        return redirect('/')
            ->with('status', 'Student created successfully!');
    }

    public function show($id)
    {
        return view('students.show', [
            'student' => Student::findOrFail($id),
            'countries' => Country::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validateStudent($id);

        $student = Student::findOrFail($id);
        $student->update($request->input());

        return redirect()->route('student.show', $id)
            ->with('status', 'Student updated successfully!');
    }

    private function validateStudent($id = null)
    {
        $this->validate(request(), [
            'name' => 'required|min:1|max:255',
            'surname' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'gender' => ['required', Rule::in( array_keys( Student::$gender ) )],
            'birthdate' => 'required|date',
            'birthplace_district' => 'required|min:1|max:255',
            'birthplace_municipality' => 'required|min:1|max:255',
            'birthplace_city' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,country_id',
            'id_document_type' => ['required', Rule::in( array_keys( Student::$document) )],
            'id_personal_number' => 'required|min:1|max:255',
            'marital_status' => ['required', Rule::in( array_keys( Student::$status) )],
            'blood' => ['required', Rule::in(Student::$blood)],
            'citizenship' => 'required',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('students')->ignore($id),],
            'phone' => 'required',
        ]);
    }
}
