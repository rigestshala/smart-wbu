<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Country;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonnelController extends Controller
{
    public function index(){

        return view('personnel.index',[
            'personnel' => Personnel::all(),
            'countries' => Country::all(),
        ]);
    }

    public function create()
    {
        return view('personnel.create', [
            'countries' => Country::all(),
        ]);
    }

    public function store(Request $request)
    {

        $this->validatePersonnel();
        $personnel = Personnel::create( $request->input() );

        return redirect()->route('personnel.index')
            ->with('status', 'Personnel created successfully!');

    }

    // public function show(Personnel $personnel)
    // {
    //     return $personnel->toJson();
    // }

    public function show($id)
    {
        return view('personnel.show', [
            'personnel' => Personnel::findOrFail($id),
            'countries' => Country::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
//        $this->validatePersonnel($id);
        dd($request->input());
        $personnel = Personnel::findOrFail($id);
        $personnel->update($request->input());

        return redirect()->route('personnel.show', $id)
            ->with('status', 'Personnel updated successfully!');
    }

    public function create_photo(){

        return view('photo.create');
    }

    public function store_photo(Request $request)
    {
        $this->validate(request(), [
            // 'todo' => 'required|min:1|max:255',
        ]);

        $photo = $request->file('photo');

        $name = $photo->hashName();

        $extension = $photo->extension();

        dd( $photo);

        Storage::putFile('orig', $photo);
        Storage::putFile('big', $photo);
        Storage::putFile('mid', $photo);
        Storage::putFile('detail', $photo);
        Storage::putFile('thumb', $photo);


        // $photo_size = array(
        //             'big'=>array('dim'=>'640x800', 'type'=>'jpg'),
        //             'mid'=>array('dim'=>'240x300', 'type'=>'jpg'),
        //             'detail'=>array('dim'=>'320x400', 'type'=>'jpg'),
        //             'thumb'=>array('dim'=>'100x125', 'type'=>'jpg')
        //             );


        return redirect()->route('photo.create')
        ->with('status', 'Photo uploaded successfully!');
    }


    private function validatePersonnel($id = null)
    {
        $this->validate(request(), [
            'title' => ['required', 'min:1', 'max:255', Rule::in( array_keys( Personnel::$title) )],
            'first_name' => 'required|min:1|max:255',
            'last_name' => 'required|min:1|max:255',
            'father_name' => 'required|min:1|max:255',
            'photo' => 'required',
            'birthdate' => 'required|date',
            'birth_place' => 'required|min:1|max:255',
            'birthplace_country_id' => 'required|min:1|max:255|exists:countries,country_id',
            'gender' => ['required', Rule::in( array_keys( Personnel::$gender ) )],
            'id_document_type' => ['required', Rule::in( array_keys( Personnel::$document) )],
            'id_personal_number' => 'min:1|max:255',
            'security_number' => 'min:1|max:255',
            'employment_type' => 'required',
            'internal_phone' => 'min:1|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('personnel')->ignore($id),],
            'office_number' => 'required',
            'citizenship' => 'required|exists:countries,country_id',
            'second_citizenship' => 'exists:countries,country_id',
        ]);
    }
}
