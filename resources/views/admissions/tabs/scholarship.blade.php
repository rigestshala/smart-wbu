<x-card title="Scholarship">
    {{-- <x-admissions-inputs::text-input 
        type="number" min="0" step="any" 
        label="Discount Percent" 
        placeholder="0.00"
        key="discount_percent"
        :value="$application->discount">
    </x-admissions-inputs::text-input> --}}

    @php
        $scholarships = App\Models\AdmissionScholarshipType::query()
            ->where('active', true)
            ->get();
    @endphp
    <div  x-data="{
                scholarships: {{  Js::from($scholarships) }},
                selectedScholarship: {{  old('scholarship_id') ?? 'null' }},
                scholarshipPercentage: null,
             }" 
             x-init="$watch('selectedScholarship', (scholarshipId) => {
                scholarshipPercentage = scholarships.filter( s => s.id == scholarshipId )[0].percentage
             })">
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Scholarship Type</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white flex flex-col">
                        <select x-model="selectedScholarship" id="scholarship_id" name="scholarship_id" class="bg-gray-50 w-full focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 rounded-md text-sm border-gray-300">
                            <option selected disabled>Select scholarship type</option>
                            <template x-for="scholarship in scholarships">
                                <option :value="scholarship.id" x-text="scholarship.name" ></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div class="w-1/4 font-semibold text-sm h-6 mx-2 mt-3 text-gray-600">Scholarship Percent</div>
            <div class="flex-1 flex flex-col md:flex-row w-3/4">
                <div class="flex-1 mx-2">
                    <div class="p-1 bg-white">
                        <div class="flex flex-col flex-grow">
                            <input type="number" name="scholarship_percent" id="scholarship_percent" 
                                class ="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block p-1.5 w-full rounded-md text-sm border-gray-300" 
                                placeholder="0.00"
                                x-model = "scholarshipPercentage">

                            {{-- <input type="text" name="scholarship_percent" id="scholarship_percent" class ="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md text-sm border-gray-300" placeholder="0.00" value = {{ old( 'scholarship_percent' ) ?: ($application->percent ?? null) }}> --}}
                            {{-- <template x-if="split() == '9.5-10'">
                                <input type="number" name="scholarship_percent" id="scholarship_percent" class ="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md text-sm border-gray-300" placeholder="0.00" value = "100" >
                            </template>
                            <template x-if="split() == '9.0-9.49'">
                                <input type="number" name="scholarship_percent" id="scholarship_percent" class ="focus:ring-indigo-500 focus:border-indigo-500 flex-1 block w-full rounded-md text-sm border-gray-300" placeholder="0.00" value = "80" >
                            </template> --}}
                                @if($errors->has( 'scholarship_percent' ))
                                <small class="font-bold text-xs text-red-500">
                                    {{$errors->first( 'scholarship_percent'  )}}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-card>
