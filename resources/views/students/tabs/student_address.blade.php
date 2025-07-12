<x-card title="Student Address">

    <x-students-inputs::textarea-input 
        key="address"
        label="Address"
        :value="$student->address">
    </x-students-inputs::textarea-input>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-2 my-1.5 pl-1.5 pr-1">
        <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Fshat ose Qytet</div>
        <div class="flex-1 flex flex-col md:flex-row w-3/4 mx-3">
            <span class="text-red-500 font-bold">*</span>
            <div class="w-full pl-2">
                <select id="address_zone" name="address_zone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2 _dark:bg-gray-700 _dark:border-gray-600 _dark:placeholder-gray-400 _dark:text-white _dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option value="true" @selected(old('address_zone') === 'true' || ($student->address_zone === true))>Qytet</option>
                    <option value="false" @selected(old('address_zone') === 'false' || ($student->address_zone === false))>Fshat</option>
                </select>
            </div>
        </div>
    </div>

    <x-students-inputs::text-input 
        key="address_district"
        label="District / Rrethi"
        :value="$student->address_district">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="address_municipality"
        label="Municipality / Bashkia"
        :value="$student->address_municipality">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="address_city"
        label="Emri i fshatit / qytetit"
        :value="$student->address_city">
    </x-students-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Country" key="address_country_id"
        :value="$student->address_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-students-inputs::select-input>
</x-card>
