<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Student;
use App\Models\Country;

class StudentController extends Controller
{
    public function index(){
        
        $countries = Country::all();

        $gender = array('Male', 'Female');

        $status = array('Single', 'Married');

        $document = array('Passport', 'ID Card');

        $blood = array('A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-');

        return view('students.create', compact('countries', 'countries', 'gender', 'status', 'document', 'blood'));
    }

    public function create(Request $request)
    {
        // dd(1);

        $this->validate(request(), [
            'name'              => 'required|min:1|max:255',
            'surname'           => 'required|min:1|max:255',
            'father_name'       => 'required|min:1|max:255',
            'gender'            => 'required',
            'birthdate'         => 'required',
            'birth_place'       => 'required|min:1|max:255',
            'country_id'        => 'required|min:1|max:255',
            'document_type'     => 'required',
            'personal_number'   => 'required|min:1|max:255',
            'status'            => 'required',
            'blood'             => 'required',
            'citizenship'       => 'required',
            'email'             => 'required|unique:students|max:255',
            'phone'             => 'required',
            
        ]);
        
        $student = new Student();
        $student->name = $request->name;
        $student->surname = $request->surname;
        $student->father_name = $request->father_name;
        $student->gender = $request->gender;
        $student->birthdate = $request->birthdate;
        $student->birth_place = $request->birth_place;
        $student->country_id = $request->country_id;
        $student->document_type = $request->document_type;
        $student->personal_number = $request->personal_number;
        $student->status = $request->status;
        $student->blood = $request->blood;
        $student->citizenship = $request->citizenship;
        $student->second_citizenship = $request->second_citizenship;
        $student->email = $request->email;
        $student->phone = $request->phone;
        
        // dd($student);

        $student->save();

        return redirect('/')->with('status', 'Student created successfully!');
    }

    public function details($id){

        $student = Student::findOrFail($id);

        $countries = Country::all();

        $gender = array('Male', 'Female');

        $status = array('Single', 'Married');

        $document = array('Passport', 'ID Card');

        $blood = array('A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-');
    
        return view('students.show', compact('student', 'countries', 'gender', 'status', 'document', 'blood'));
    }

    public function update(Request $request, $id)
    {

        $this->validate(request(), [
            'name'              => 'required|min:1|max:255',
            'surname'           => 'required|min:1|max:255',
            'father_name'       => 'required|min:1|max:255',
            'gender'            => 'required',
            'birthdate'         => 'required',
            'birth_place'       => 'required|min:1|max:255',
            'country_id'        => 'required|min:1|max:255',
            'document_type'     => 'required',
            'personal_number'   => 'required|min:1|max:255',
            'status'            => 'required',
            'blood'             => 'required',
            'citizenship'       => 'required',
            'email'             => ['required', 'string', 'email', 'max:255', Rule::unique('students')->ignore($id),],
            'phone'             => 'required',
        ]);

       
        
        $student = Student::findOrFail($id);
        $student->name = $request->name;
        $student->surname = $request->surname;
        $student->father_name = $request->father_name;
        $student->gender = $request->gender;
        $student->birthdate = $request->birthdate;
        $student->birth_place = $request->birth_place;
        $student->country_id = $request->country_id;
        $student->document_type = $request->document_type;
        $student->personal_number = $request->personal_number;
        $student->status = $request->status;
        $student->blood = $request->blood;
        $student->citizenship = $request->citizenship;
        $student->second_citizenship = $request->second_citizenship;
        $student->email = $request->email;
        $student->phone = $request->phone;
        
        // dd($student);

        $student->save();

        return redirect()->route('student.show', $student->id)->with('status', 'Student updated successfully!');
    }

}
