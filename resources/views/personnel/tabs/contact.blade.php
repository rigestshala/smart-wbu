<x-card>
    {{-- <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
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
        ->map(fn( $c ) => ['key' => $c->id, 'label' => $c->name])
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
    </div> --}}





    <div class="space-y-12 sm:space-y-16">
        <div>
            <h2 class="text-base font-semibold leading-7 text-gray-900 px-4 pt-2">Contact</h2>
            {{-- <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-600">This information will be displayed publicly so be careful what you share.</p> --}}
    
            <div class="mt-4 space-y-4 border-b border-gray-900/10 pb-12 sm:space-y-0 sm:divide-y sm:divide-gray-900/10 sm:border-t sm:pb-0">
                
                
                <!--personal email-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="personal-email" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Personal email</label>
                    <div class="sm:col-span-2">
                        <input type="text" name="contact[personal_email]" value="{{ old('contact.personal_email',  $personnel->contact ? $personnel->contact->personal_email : '') }}" id="personal-email" autocomplete="off" placeholder="personal email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        @error('contact.personal_email')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
        
                <!--address-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="address" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Address</label>
                    <div class="sm:col-span-2">
                        <textarea id="address" name="contact[address]" rows="3" class="block w-full max-w-2xl rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('contact.address',  $personnel->contact ? $personnel->contact->address : '') }}</textarea>
                        @error('contact.address')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <!--postal code-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="postal-code" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Postal code</label>
                    <div class="sm:col-span-2">
                        <input type="text" name="contact[post_code]" value="{{ old('contact.post_code',  $personnel->contact ? $personnel->contact->post_code : '') }}" id="postal-code" autocomplete="off" placeholder="post code" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        @error('contact.post_code')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!--district-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="address-district" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">District</label>
                    <div class="sm:col-span-2">
                        <input type="text" name="contact[address_district]" value="{{ old('contact.address_district',  $personnel->contact ? $personnel->contact->address_district : '') }}" id="address-district" autocomplete="off" placeholder="district" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        @error('contact.address_district')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <!--district-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="address-city" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">City</label>
                    <div class="sm:col-span-2">
                        <input type="text" name="contact[address_city]" value="{{ old('contact.address_city',  $personnel->contact ? $personnel->contact->address_city : '') }}" id="address-city" autocomplete="off" placeholder="city address" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        @error('contact.address_city')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!--country-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="address-country" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Country</label>
                    <div class="sm:col-span-2">
                        <select id="address-country" name="contact[address_country_id]" autocomplete="off" placeholder="" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                            <option disabled selected>select country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" {{ $personnel->birthplace_country_id === $country->id ? 'selected' : '' }} {{ old('birthplace_country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        @error('contact.address_country_id')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <!--contact number-->
                <div class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-3 px-4">
                    <label for="contact-number" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Contact number</label>
                    <div class="sm:col-span-2">
                        <input type="text" name="contact[contact_number]" value="{{ old('contact.contact_number',  $personnel->contact ? $personnel->contact->contact_number : '') }}" id="contact-number" autocomplete="off" placeholder="contact number" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                        @error('contact.contact_number')
                            <span class="text-xs text-red-500 font-bold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
        
            </div>
        </div>
    </div>
</x-card>
