<x-card title="Family Address">
    <x-students-inputs::textarea-input 
        key="address"
        label="Address"
        :value="$applicant->address">
    </x-students-inputs::textarea-input>

    <x-students-inputs::text-input 
        key="address_district"
        label="District"
        :value="$applicant->address_district">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="address_municipality"
        label="Municipality"
        :value="$applicant->address_municipality">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="address_city"
        label="City"
        :value="$applicant->address_city">
    </x-students-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Country" key="address_country_id"
        :value="$applicant->address_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-students-inputs::select-input>
</x-card>
