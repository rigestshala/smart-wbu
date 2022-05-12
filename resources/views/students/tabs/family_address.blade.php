<x-card title="Family Address">
    <x-students-inputs::textarea-input key="family_address"
                                label="Address"
                                :value="$student->family_address"></x-students-inputs::textarea-input>

    <x-students-inputs::text-input key="family_address_district"
                                   label="District"
                                   :value="$student->family_address_district"></x-students-inputs::text-input>
    <x-students-inputs::text-input key="family_address_municipality"
                                   label="Municipality"
                                   :value="$student->family_address_municipality"></x-students-inputs::text-input>
    <x-students-inputs::text-input key="family_address_city"
                                   label="City"
                                   :value="$student->family_address_city"></x-students-inputs::text-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-64 font-bold h-6 mx-2 mt-3 text-gray-800">Country</div>
        <div class="flex-1 flex flex-col md:flex-row">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white flex">
                    <select id="family_address_country_id" name="family_address_country_id"
                            class="bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 flex-1 block rounded-md sm:text-sm border-gray-300">
                        <option disabled selected value>Select country</option>
                        @foreach ($countries as $country )
                            <option value="{{ $country->id }}"
                                    @if ($student->family_address_country_id == $country->id) selected="selected" @endif >{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if($errors->has('family_address_country_id'))
                    <small class="font-bold text-red-500">
                        {{$errors->first('family_address_country_id')}}
                    </small>
                @endif
            </div>
        </div>
    </div>
</x-card>
