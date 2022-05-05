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
    <template x-teleport="body">
        <div x-show="isModalOpen" class="fixed top-0 left-0 flex justify-center items-center overflow-y-auto overflow-x-hidden h-full w-full p-20 z-50">
                <div class="w-full md:w-9/12 relative p-4 z-10 w-full bg-gray-50" role="dialog" tabindex="-1"
                     x-cloak
                     x-transition>
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="()=>isModalOpen = false"></div>
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 dark:text-white">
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
                        <div class="w-full bg-gray-400">
                            <div class="flex flex-col md:flex-row items-center">
                                <button type="button" class="ml-2 mt-2 mr-2 p-2 bg-white rounded-t border-t-2 border-x-2 border-white font-bold w-full md:w-auto">General Info</button>
                                <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Academic Info</button>
                                <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Appointments</button>
                                <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Publications & Activities</button>
                                <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Contact Info</button>
                                <button type="button" class="md:mr-2 mt-2 p-2 bg-gray-200 rounded-t border-t-2 border-x-2 border-white font-semibold text-gray-500 hover:bg-white hover:text-black w-full md:w-auto">Documents</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="col-span-2">
                                <form action="#" method="POST">
                                    @csrf
                                    <div class="flex flex-col md:flex-row pb-1 mb-1">
                                        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Title <span class="text-red-600">*</span>:</div>
                                        <div class="flex-1 flex flex-col md:flex-row">
                                            <div class="flex-1 mx-2">
                                                <div class="p-1 bg-white flex w-1/2">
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
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:flex-row py-1 my-1">
                                        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Name <span class="text-red-600">*</span>:</div>
                                        <div class="flex-1 flex flex-col md:flex-row">
                                            <div class="flex-1 mx-2">
                                                <div class="p-1 bg-white">
                                                    <input type="text" name="name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel name">
                                                    @if($errors->has('name'))
                                                        <small class="font-bold text-red-500">
                                                            {{$errors->first('name')}}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:flex-row py-1 my-1">
                                        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Surname <span class="text-red-600">*</span>:</div>
                                        <div class="flex-1 flex flex-col md:flex-row">
                                            <div class="flex-1 mx-2">
                                                <div class="p-1 bg-white">
                                                    <input type="text" name="surname" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel surname">
                                                    @if($errors->has('surname'))
                                                        <small class="font-bold text-red-500">
                                                            {{$errors->first('surname')}}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:flex-row py-1 my-1">
                                        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Father's name <span class="text-red-600">*</span>:</div>
                                        <div class="flex-1 flex flex-col md:flex-row">
                                            <div class="flex-1 mx-2">
                                                <div class="p-1 bg-white">
                                                    <input type="text" name="father_name" id="" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-2/3 sm:text-sm border-gray-300" placeholder="type personnel father's name">
                                                    @if($errors->has('father_name'))
                                                        <small class="font-bold text-red-500">
                                                            {{$errors->first('father_name')}}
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
                                                    <input datepicker type="text" name="birthdate" class="w-2/3 bg-gray-50 focus:ring-indigo-500 pl-10 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300" placeholder="Select date">
                                                </div>
                                                @if($errors->has('birthdate'))
                                                    <small class="font-bold text-red-500">
                                                        {{$errors->first('birthdate')}}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
                                        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Birth Place</div>
                                        <div class="flex-1 flex flex-col md:flex-row">
                                            <div class="flex-1 mx-2">
                                                <div class="p-1 bg-white">
                                                    <input type="text" name="birth_place" id="birth_place" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Birth Place">
                                                    @if($errors->has('birth_place'))
                                                        <small class="font-bold text-red-500">
                                                            {{$errors->first('birth_place')}}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="flex flex-col md:flex-row border-b border-gray-200 pb-1 mb-1">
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
                                                @if($errors->has('country_id'))
                                                    <small class="font-bold text-red-500">
                                                        {{$errors->first('country_id')}}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div> --}}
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
                                    <label for="auto" class="mx-2 font-medium text-gray-900">after save</label>
                                </div>
                            </div>
                            <div class="flex flex-col md:flex-row items-center mt-4 md:mt-0">
                                <button data-modal-toggle="large-modal" type="button" class="text-white bg-red-700 hover:bg-red-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto" x-on:click="isModalOpen = false">Close without save</button>
                                <button data-modal-toggle="large-modal" type="button" class="text-white bg-indigo-700 hover:bg-indigo-800 py-1 px-3 rounded font-medium md:text-lg mx-2 w-full md:w-auto my-2 md:my-0">Save and Close</button>
                                <button data-modal-toggle="large-modal" type="button" class="text-white bg-blue-700 hover:bg-blue-800 py-1 px-3 rounded font-medium md:text-lg w-full md:w-auto">Save All</button>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </template>
</div>

@endsection
