<x-card title="Family Address">
    <x-admissions-inputs::textarea-input 
        key="address"
        label="Address"
        :value="$application->address">
    </x-admissions-inputs::textarea-input>

    <x-admissions-inputs::text-input 
        key="address_district"
        label="District"
        :value="$application->address_district">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="address_municipality"
        label="Municipality"
        :value="$application->address_municipality">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="address_city"
        label="City"
        :value="$application->address_city">
    </x-admissions-inputs::text-input>

    @php
        $countryOptions = $countries->map( fn($c) => ['key' => $c->id, 'label' => $c->country_name ]);
    @endphp
    <x-admissions-inputs::select-input 
        label="Country" key="address_country_id"
        :value="$application->address_country_id"
        :options="$countryOptions"
        placeholder="Select country">
    </x-admissions-inputs::select-input>
</x-card>
