<x-card title="Contact Information">
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Personal E-Mail</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                 <x-input type="text" placeholder="personnal email" name="contact[personal_email]"  :value="$personnel->contact ? $personnel->contact->personal_email: '' "></x-input>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Address</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                <x-textarea type="text" placeholder="address" name="contact[address]" :value="$personnel->contact ? $personnel->contact->address: '' "></x-textarea>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Postal Code</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                <x-input type="number" placeholder="Postal Code" name="contact[post_code]" :value="$personnel->contact ? $personnel->contact->post_code: '' "></x-input>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">District</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                 <x-input type="text" placeholder="district" name="contact[address_district]" :value="$personnel->contact ? $personnel->contact->address_district: '' "></x-input>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">City</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                 <x-input type="text" placeholder="city" name="contact[address_city]" :value="$personnel->contact ? $personnel->contact->address_city: '' "></x-input>
            </div>
        </div>
    </div>


    @php $countryOptions = $countries
        ->map(fn( $c ) => ['key' => $c->country_id, 'label' => $c->country_name])
    @endphp
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Country</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                <x-select  :options="$countryOptions" placeholder="Select country" name="contact[address_country_id]" :value="$personnel->contact ? $personnel->contact->address_country_id: '' "></x-select>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="md:w-1/4 font-bold h-6 mx-2 mt-3 text-gray-600">Contact Number</div>
        <div class="flex-1 flex flex-col md:flex-row md:w-3/4">
            <div class="flex-1 mx-2 mb-1">
                 <x-input type="tel" placeholder="contact number" name="contact[contact_number]" :value="$personnel->contact ? $personnel->contact->contact_number: '' "></x-input>
            </div>
        </div>
    </div>
</x-card>
