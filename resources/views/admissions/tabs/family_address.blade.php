<x-card title="Family Address">
    <x-students-inputs::textarea-input 
        key="family_address"
        label="Address"
        :value="$applicant->family_address">
    </x-students-inputs::textarea-input>

    <x-students-inputs::text-input 
        key="family_address_district"
        label="District"
        :value="$applicant->family_address_district">
    </x-students-inputs::text-input>
    <x-students-inputs::text-input 
        key="family_address_municipality"
        label="Municipality"
        :value="$applicant->family_address_municipality">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="family_address_city"
        label="City"
        :value="$applicant->family_address_city">
    </x-students-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Country" key="family_address_country_id"
        :value="$applicant->family_address_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-students-inputs::select-input>
</x-card>
