<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use App\Models\PersonnelEducationInfo;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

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

        // dd(array_keys( PersonnelEducationInfo::$degree));
        // dd($request->input());
        $personnel = Personnel::create( $request->input() );
        
        

        $education = [];

        foreach($request->input('education')['id'] as $key => $mosepërdor)
        {
            $edu = [];
            foreach($request->input('education') as $e => $val){
                $edu[$e] = isset($val[$key]) ? $val[$key] : false;

             }
            $education[] = $edu;
        }
       

       
        

        $personnel->education()->createMany($education);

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
        $this->validatePersonnel($id);

        $personnel = Personnel::findOrFail($id);

        dd($request->input('education'));

        $education = [];
        
        foreach($request->input('education')['id'] as $key => $mosepërdor)
        {
            $edu = [];
            foreach($request->input('education') as $e => $val){

                $edu[$e] = isset($val[$key]) ? $val[$key] : false;

            }
            $education[] = $edu;
        }

        foreach($education as $edu){

            if($edu['id'] === null){

                $personnel->education()->create($edu);

            }else{
                PersonnelEducationInfo::findOrFail($edu['id'])->update( $edu );
                // DB::table('personnel_education_info')->where('id', $edu['id'])->update($edu);
                
            }
        }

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
            // 'photo' => 'required|mimes:jpg',
        ]);
        
        $photo = $request->file('photo');
        
        $photo_size = array(
            'big'=>array('height'=>'640', 'width'=>'800', 'type'=>'jpg'),
            'mid'=>array('height'=>'240', 'width'=>'300', 'type'=>'jpg'),
            'detail'=>array('height'=>'320', 'width'=>'400', 'type'=>'jpg'),
            'thumb'=>array('height'=>'100', 'width'=>'125', 'type'=>'jpg')
        );
            

        foreach( $photo_size as $key => $item){
           
            $img = Image::make($photo)->resize($item['width'], $item['height'])->encode($item['type'], 75);

            Storage::makeDirectory('photos/personnel/'.$key.'/');

            $img->save(storage_path('app/photos/personnel/'.$key.'/').$photo->hashName());
        }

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
            // 'photo' => 'required',
            'birthdate' => 'required|date',
            'birthplace_city' => 'required|min:1|max:255',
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

            'education.degree.*' => ['required', 'min:1', 'max:255', Rule::in( array_keys( PersonnelEducationInfo::$degree) )],
            'education.is_ongoing.*' => ['required', Rule::in(array_keys(PersonnelEducationInfo::$is_ongoing))],
            'education.year_completed.*' => 'required',
            'education.university.*' => 'required|string|min:1|max:100',
            'education.faculty.*' => 'required|string|min:1|max:100',
            'education.department.*' => 'required|string|min:1|max:100',
            'education.program.*' => 'required|string|min:1|max:100',
            'education.country_id.*' => 'required|min:1|max:255|exists:countries,country_id',
        ]);
    }
}
