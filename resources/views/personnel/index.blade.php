@extends('components.master', ['title' => 'Personnel Management'])
@section('content')

<div  x-data="{'isModalOpen': false}" x-on:keydown.escape="isModalOpen=false">
    <div class="py-4 pr-3">
        <button type="button" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded" @click="() => isModalOpen = true">+ Add New Personnel</button>
    </div>

    <div class="relative z-0 overflow-x-hidden shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
                <tr>
                    <th scope="col" class="px-6 py-3">Title</th>
                    <th scope="col" class="px-6 py-3">Name</th>
                    <th scope="col" class="px-6 py-3">E-mail</th>
                    <th scope="col" class="px-6 py-3">Employment Type</th>
                    <th scope="col" class="px-6 py-3">Gender</th>
                    <th scope="col" class="px-6 py-3">Internal Phone</th>
                    <th scope="col" class="px-6 py-3">Office No</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer">
                <td class="px-6 py-1">title</td>
                <td class="px-6 py-1">Elsid</td>
                <td class="px-6 py-1">email@gmail.com</td>
                <td class="px-6 py-1">Full time</td>
                <td class="px-6 py-1">Male</td>
                <td class="px-6 py-1">10</td>
                <td class="px-6 py-1">3-rd floor</td>
            </tr>
            <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer">
                    <td class="px-6 py-1">title</td>
                    <td class="px-6 py-1">Elsid</td>
                    <td class="px-6 py-1">email@gmail.com</td>
                    <td class="px-6 py-1">Full time</td>
                    <td class="px-6 py-1">Male</td>
                    <td class="px-6 py-1">10</td>
                    <td class="px-6 py-1">3-rd floor</td>
                </tr>
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer">
                    <td class="px-6 py-1">title</td>
                    <td class="px-6 py-1">Elsid</td>
                    <td class="px-6 py-1">email@gmail.com</td>
                    <td class="px-6 py-1">Full time</td>
                    <td class="px-6 py-1">Male</td>
                    <td class="px-6 py-1">10</td>
                    <td class="px-6 py-1">3-rd floor</td>
                </tr>
                <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200 hover:bg-gray-700 hover:text-gray-100 transition-colors cursor-pointer">
                    <td class="px-6 py-1">title</td>
                    <td class="px-6 py-1">Elsid</td>
                    <td class="px-6 py-1">email@gmail.com</td>
                    <td class="px-6 py-1">Full time</td>
                    <td class="px-6 py-1">Male</td>
                    <td class="px-6 py-1">10</td>
                    <td class="px-6 py-1">3-rd floor</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="absolute top-14 md:top-0 left-0 justify-center p-4 md:p-10 overflow-y-auto overflow-x-hidden"
         x-show="isModalOpen">
        <div class="relative p-4 z-10 w-full" role="dialog" tabindex="-1"
            x-on:click.away="isModalOpen = false"
            x-cloak
            x-transition>
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="relative bg-white rounded-lg shadow _dark:bg-gray-700 p-2 md:p-0"  x-on:click.away="isModalOpen = false">
                <!-- Modal header -->
                <div class="flex justify-between items-center p-5 rounded-t border-b dark:border-gray-800">
                    <h3 class="text-xl font-bold text-red-900 dark:text-white">
                       Add New Personnel
                    </h3>
                    <button type="button" class="text-red-900 bg-transparent hover:bg-gray-200 hover:text-red-800 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-toggle="large-modal" x-on:click="isModalOpen = false">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="w-full bg-gray-400 p-2 md:p-0">
                    <div class="flex flex-col md:flex-row items-center">
                        <button type="button" class="ml-2 mt-2 mr-2 p-2 bg-white rounded-t border-t-2 border-x-2 border-white font-bold w-full md:w-auto">General Info</button>
                        <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Academic Info</button>
                        <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Appointments</button>
                        <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Publications & Activities</button>
                        <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Contact Info</button>
                        <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Documents</button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 my-6">
                    <div class="col-span-3 md:col-span-2">
                        <form action="#" method="POST">
                            @csrf
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Title <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-1/2">
                                    <select id="title" name="title" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300">
                                        <option disabled selected value>Select personnel</option>
                                        <option value="#">option</option>
                                        <option value="#">option</option>
                                        <option value="#">option</option>
                                        <option value="#">option</option>
                                    </select>
                                    @if($errors->has('title'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('title')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Name <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-1/2">
                                    <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 w-full sm:text-sm border-gray-300" placeholder="type personnel name">
                                    @if($errors->has('name'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('name')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Surname <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-1/2">
                                    <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel surname">
                                    @if($errors->has('surname'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('surname')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Father's name <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-1/2">
                                    <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel father's name">
                                    @if($errors->has('father_name'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('father_name')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Birthdate <span class="text-red-600">*</span>:</div>
                                <div class="relative md:ml-1">
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                                    </div>
                                    <input datepicker type="text" name="birthdate" class="w-full bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 sm:text-sm border-gray-300" placeholder="Select date">
                                </div>
                                @if($errors->has('birthdate'))
                                    <small class="font-bold text-red-500">
                                        {{$errors->first('birthdate')}}
                                    </small>
                                @endif
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Birth Place <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                                    <div class="w-full md:w-1/3">
                                        <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300 w-full" placeholder="type birthplace">
                                    </div>
                                    <select id="country_id" name="country_id" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                                        <option disabled selected value>Select birth country</option>
                                        {{-- @foreach ($countries as $country )
                                            <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                        @endforeach --}}
                                    </select>
                                    @if($errors->has('birth_place'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('birth_place')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Gender <span class="text-red-600">*</span>:</div>
                                <div class="p-1 bg-white flex w-full md:w-1/2 flex w-1/2">
                                    <select id="gender" name="gender" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                                        {{-- @foreach ( App\Models\Student::$gender as $g )
                                            <option @if ($student->gender == $g) selected="selected" @endif>{{ $g }}</option>
                                        @endforeach --}}
                                    </select>
                                    @if($errors->has('gender'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('gender')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">ID Document Type/ID No</div>
                                <div class="p-1 bg-white flex w-full md:w-2/3 flex flex-col md:flex-row gap-2">
                                    <select id="document_type" name="document_type" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300">
                                        <option disabled selected value>Select id document type</option>
                                        {{-- @foreach ($countries as $country )
                                            <option value="{{ $country->id }}" @if ($student->country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                                        @endforeach --}}
                                    </select>
                                    <input type="text" name="id_number" id="id_number" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block sm:text-sm border-gray-300" placeholder="type id number">
                                    @if($errors->has('id_number'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('id_number')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center pb-1">
                                <div class="md:w-56 font-bold h-6 md:ml-4 text-gray-800">Social Security No: </div>
                                <div class="p-1 bg-white flex w-full md:w-1/2">
                                    <input type="text" name="security_number" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type social security">
                                    @if($errors->has('security_number'))
                                        <small class="font-bold text-red-500">
                                            {{$errors->first('security_number')}}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="border-2 border-gray-500">
                        Heyy
                    </div>
                </div>


                <!-- Modal footer -->
                <div class="flex flex-col md:flex-row justify-between p-6 space-x-2 rounded-b border-t-2 border-gray-300 dark:border-gray-600">
                    <div class="flex items-center">
                        <div class="mx-3 md:mx-0">
                            <input type="checkbox" id="auto" name="auto" class="cursor-pointer"><label for="auto" class="mx-2 font-medium text-gray-900">Auto</label>
                            <button data-modal-toggle="large-modal" type="button" class="bg-green-500 hover:bg-green-600 text-white font-medium md:text-lg py-1 px-3 rounded">Reset</button>
                            <label for="auto" class="ml-2 font-medium text-gray-900">after save</label>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-center mt-4 md:mt-0">
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-red-700 hover:bg-red-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto" x-on:click="isModalOpen = false">Close without save</button>
                        <button data-modal-toggle="large-modal" type="button" class="mx-2 text-white bg-indigo-700 hover:bg-indigo-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto my-2 md:my-0">Save and Close</button>
                        <button data-modal-toggle="large-modal" type="button" class="text-white bg-blue-700 hover:bg-blue-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto">Save All</button>
                    </div>
                </div>
        </div>
    </div>

@endsection
