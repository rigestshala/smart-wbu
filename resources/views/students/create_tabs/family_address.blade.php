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
                        <textarea type="text" name="family_address" id="family_address" rows="4" cols="50" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300"> </textarea>
                        @if($errors->has('family_address'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('family_address')}}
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
                        <input type="text" name="family_district" id="family_district" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="District">
                        @if($errors->has('family_district'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('family_district')}}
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
                        <input type="text" name="family_municipality" id="family_municipality" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="Municipality">
                        @if($errors->has('family_municipality'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('family_municipality')}}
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
                        <input type="text" name="family_city" id="family_city" class="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md sm:text-sm border-gray-300" placeholder="City">
                        @if($errors->has('family_city'))
                            <small class="font-bold text-red-500">
                                {{$errors->first('family_city')}}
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
                        <select id="family_country" name="family_country" class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                            <option disabled selected value>Select family birth country</option>
                            @foreach ($countries as $country )
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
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
    </div>
</div>