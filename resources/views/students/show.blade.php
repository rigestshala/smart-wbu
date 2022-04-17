@extends('components.master')
@section('content')
<div class="grid grid-cols-6 gap-4">
    <div class="col-span-6">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            </div>
        </header>
    </div>

    <div class="col-span-5">
        <div class="mx-auto">
            <div class="mx-auto">
                <div class="rounded-lg overflow-hidden shadow">
                    <div class="mt-2 pl-2 py-10 bg-white">
                        <form action="{{ route('student.update', $student->id) }}" method="POST">
                            {{ csrf_field() }}
                            <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Name</div>
                                <div class="flex-1 flex flex-col md:flex-row">
                                    <div class="flex-1 mx-2">
                                        <div class="p-1 bg-white">
                                            <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Name" value="{{ $student->name }}">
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
                                            <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Surname" value="{{ $student->surname }}">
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
                                            <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Father's Name" value="{{ $student->father_name }}">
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
                                            <select id="gender" name="gender" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Birth Place" value="{{ $student->birth_place }}">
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
                                            <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <select id="document_type" name="document_type" class="bg-gray-50 mr-2 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
                                                @foreach ( $document as $d )
                                                    <option @if ($student->document_type == $d) selected="selected" @endif>{{ $d }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="personal_number" id="personal_number" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Number" value="{{ $student->personal_number }}">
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
                                            <select id="status" name="status" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <select id="blood" name="blood" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <select id="citizenship" name="citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <select id="second_citizenship" name="second_citizenship" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-none rounded-md sm:text-sm border-gray-300">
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
                                            <input type="email" name="email" id="email" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Email" value="{{ $student->email }}">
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
                                            <input type="tel" name="phone" id="phone" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-none rounded-md sm:text-sm border-gray-300" placeholder="Phone Number" value="{{ $student->phone }}">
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
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="rounded-lg overflow-hidden shadow">
        <div class="">
            <div class="border-b border-gray-200 p-2 rounded-lg bg-yellow-300 text-red-500">
                <a href="" class="text-sm hover:text-red-500">General Info</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Family</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Family Address</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Student Address</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Language Info</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Hight School</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Previous University</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Documents</a>
            </div>
            <div class="border-b border-gray-200 p-2 rounded-lg hover:bg-yellow-300 hover:text-red-500">
                <a href="" class="text-sm">Registration Info</a>
            </div>
        </div>
    </div>
</div>    
@endsection
