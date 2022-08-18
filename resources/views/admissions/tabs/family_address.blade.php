<x-card title="Family Address">
    <x-admissions-inputs::textarea-input 
        key="family_address"
        label="Address"
        :value="$application->family_address">
    </x-admissions-inputs::textarea-input>

    <x-admissions-inputs::text-input 
        key="family_address_district"
        label="District"
        :value="$application->family_address_district">
    </x-admissions-inputs::text-input>
    <x-admissions-inputs::text-input 
        key="family_address_municipality"
        label="Municipality"
        :value="$application->family_address_municipality">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="family_address_city"
        label="City"
        :value="$application->family_address_city">
    </x-admissions-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-admissions-inputs::select-input 
        label="Country" key="family_address_country_id"
        :value="$application->family_address_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-admissions-inputs::select-input>
</x-card>
