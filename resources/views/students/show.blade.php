@extends('components.master')
@section('content')
<div class="flex flex-col lg:flex-row">
    <div 
        x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : 'general_info' }"
        class="flex flex-col-reverse lg:flex-row w-full gap-5">

        <div class="table-container w-full lg:w-4/5">
            <form action="{{ route('student.update', $student->id) }}" method="POST">
                {{ csrf_field() }}
                <div class="mx-auto" x-show="tab == 'general_info'">
                    <div class="rounded-lg overflow-hidden shadow">
                        <div class="mt-2 pl-2 pb-10 bg-white">
                            <div class="table-title border-b border-gray-400">
                                <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">General Info</h4>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Name</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Name" value="{{ $student->name }}">
                                            @if($errors->has('name'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('name')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Surname</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Surname" value="{{ $student->surname }}">
                                            @if($errors->has('surname'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('surname')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Name</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Name" value="{{ $student->father_name }}">
                                            @if($errors->has('father_name'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('father_name')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Gender</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="gender" name="gender" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                @foreach ( $gender as $g )
                                                    <option @if ($student->gender == $g) selected="selected" @endif>{{ $g }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('gender'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('gender')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-2 mb-2">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birthdate</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="w-full flex-1 mx-3">
                                        <div class="relative">
                                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                                            </div>
                                            <input datepicker type="text" name="birthdate" class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300" placeholder="Select date" value="{{ $student->birthdate }}">
                                            @if($errors->has('birthdate'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('birthdate')}}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Birth Place" value="{{ $student->birth_place }}">
                                            @if($errors->has('birth_place'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('birth_place')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place Country</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select birth country</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('birth_country'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('birth_country')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">ID document type/Number</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="document_type" name="document_type" class="bg-gray-50 mr-2 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                @foreach ( $document as $d )
                                                    <option @if ($student->document_type == $d) selected="selected" @endif>{{ $d }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="personal_number" id="personal_number" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Number" value="{{ $student->personal_number }}">
                                        </div>
                                        @if($errors->has('personal_number'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('personal_number')}}
                                            </small>
                                        @endif    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Marital Status</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white">
                                            <select id="status" name="status" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select marital status</option>
                                                @foreach ( $status as $s )
                                                    <option @if ($student->status == $s) selected="selected" @endif>{{ $s }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('status'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('status')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Blood Type</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white">
                                            <select id="blood" name="blood" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select blood group</option>
                                                @foreach ( $blood as $b )
                                                    <option @if ($student->blood == $b) selected="selected" @endif>{{ $b }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('blood'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('blood')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Citizenship</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 flex bg-white">
                                            <select id="citizenship" name="citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select citizenship</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}" @if ($student->citizenship == $country->id) selected="selected" @endif>
                                                        @if ($country->nationality == NULL)
                                                            {{ $country->name }} 
                                                        @else
                                                            {{ $country->nationality }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>    
                                        @if($errors->has('citizenship'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('citizenship')}}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Secondary Citizenship</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="second_citizenship" name="second_citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select second citizenship</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}" @if ($student->second_citizenship == $country->id) selected="selected" @endif>
                                                        @if ($country->nationality == NULL)
                                                            {{ $country->name }} 
                                                        @else
                                                            {{ $country->nationality }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>  
                                        @if($errors->has('second_citizenship'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('second_citizenship')}}
                                            </small>
                                        @endif  
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Personal E-mail</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="email" name="email" id="email" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Email" value="{{ $student->email }}">
                                            @if($errors->has('email'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('email')}}
                                                </small>
                                            @endif  
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Phone Number</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="tel" name="phone" id="phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Phone Number" value="{{ $student->phone }}">
                                            @if($errors->has('phone'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('phone')}}
                                                </small>
                                            @endif  
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="float-right py-4 pr-3">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mx-auto" x-show="tab == 'family'">
                    <div class="rounded-lg overflow-hidden shadow">
                        <div class="mt-2 pl-2 pb-10 bg-white">
                            <div class="table-title border-b border-gray-400">
                                <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">Family</h4>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Profession</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="father_profession" id="father_profession" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Profession" value="{{ $student->name }}">
                                            @if($errors->has('father_profession'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('father_profession')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Current Occupation</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="father_occupation" id="father_occupation" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Current Occupation" value="{{ $student->surname }}">
                                            @if($errors->has('father_occupation'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('father_occupation')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's Phone</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="tel" name="father_phone" id="father_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Father's Phone" value="{{ $student->father_name }}">
                                            @if($errors->has('father_phone'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('father_phone')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Profession</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="mother_profession" id="mother_profession" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Profession" value="{{ $student->name }}">
                                            @if($errors->has('mother_profession'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('mother_profession')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Current Occupation</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="mother_occupation" id="mother_occupation" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Current Occupation" value="{{ $student->surname }}">
                                            @if($errors->has('mother_occupation'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('mother_occupation')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Mother's Phone</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="tel" name="mother_phone" id="mother_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Mother's Phone" value="{{ $student->father_name }}">
                                            @if($errors->has('mother_phone'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('mother_phone')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Home Phone</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="tel" name="home_phone" id="home_phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Home Phone" value="{{ $student->father_name }}">
                                            @if($errors->has('home_phone'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('home_phone')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="float-right py-4 pr-3">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mx-auto" x-show="tab == 'family_address'">
                    <div class="rounded-lg overflow-hidden shadow">
                        <div class="mt-2 pl-2 pb-10 bg-white">
                            <div class="table-title border-b border-gray-400">
                                <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">Family Address</h4>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Address</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <textarea type="text" name="address" id="address" rows="4" cols="50" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" value="{{ $student->name }}"> </textarea>
                                            @if($errors->has('address'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('address')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">District</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="district" id="district" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="District" value="{{ $student->surname }}">
                                            @if($errors->has('district'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('district')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Municipality</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="municipality" id="municipality" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Municipality" value="{{ $student->father_name }}">
                                            @if($errors->has('municipality'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('municipality')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">City</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="city" id="city" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="City" value="{{ $student->name }}">
                                            @if($errors->has('city'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('city')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place Country</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="country" name="country" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select birth country</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('country'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('country')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="float-right py-4 pr-3">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mx-auto" x-show="tab == 'student_address'">
                    <div class="rounded-lg overflow-hidden shadow">
                        <div class="mt-2 pl-2 pb-10 bg-white">
                            <div class="table-title border-b border-gray-400">
                                <h4 class="font-bold mx-2 mt-3 mb-1 text-gray-800">Student's Current Address</h4>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Address</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <textarea type="text" name="student_address" id="student_address" rows="4" cols="50" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" value="{{ $student->name }}"> </textarea>
                                            @if($errors->has('student_address'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('student_address')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">District</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="student_district" id="student_district" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="District" value="{{ $student->surname }}">
                                            @if($errors->has('student_district'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('student_district')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Municipality</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="student_municipality" id="student_municipality" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Municipality" value="{{ $student->father_name }}">
                                            @if($errors->has('student_municipality'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('student_municipality')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">City</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="student_city" id="student_city" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="City" value="{{ $student->name }}">
                                            @if($errors->has('student_city'))
                                                <small class="font-bold text-red-500">
                                                    {{$errors->first('student_city')}}
                                                </small>
                                            @endif
                                        </div>    
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place Country</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white flex">
                                            <select id="student_country" name="student_country" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                                                <option disabled selected value>Select birth country</option>
                                                @foreach ($countries as $country )
                                                    <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div> 
                                        @if($errors->has('country'))
                                            <small class="font-bold text-red-500">
                                                {{$errors->first('country')}}
                                            </small>
                                        @endif   
                                    </div>
                                </div>
                            </div>
                            <div class="float-right py-4 pr-3">
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="sidebar w-full lg:w-1/5 lg:ml-4">
            <div class="rounded-lg overflow-hidden shadow">
                <div class="">
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'general_info' }"
                        @click.prevent="tab = 'general_info'; window.location.hash = 'general_info'">General Info</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'family' }"
                        @click.prevent="tab = 'family'; window.location.hash = 'family'">Family</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'family_address' }"
                        @click.prevent="tab = 'family_address'; window.location.hash = 'family_address'">Family Address</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'student_address' }"
                        @click.prevent="tab = 'student_address'; window.location.hash = 'student_address'">Student Address</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'language_info' }"
                        @click.prevent="tab = 'language_info'; window.location.hash = 'language_info'">Language Info</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'high_school' }"
                        @click.prevent="tab = 'high_school'; window.location.hash = 'high_school'">High School</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'previous_university' }"
                        @click.prevent="tab = 'previous_university'; window.location.hash = 'previous_university'">Previous University</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'documents' }"
                        @click.prevent="tab = 'documents'; window.location.hash = 'documents'">Documents</a>
                    </div>
                    <div class="border-b border-gray-200 p-2 rounded-lg"
                        :class="{ 'bg-yellow-300 text-red-500': tab === 'registration_info' }"
                        @click.prevent="tab = 'registration_info'; window.location.hash = 'registration_info'">Registration Info</a>
                    </div>
                </div>
            </div>  
        </div>
    </div>
</div>    
@endsection
