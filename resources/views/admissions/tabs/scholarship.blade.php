<x-card title="Scholarship">
    <x-students-inputs::text-input 
        type="number" min="0" step="any" 
        label="Discount Percent" 
        placeholder="0.00"
        key="discount_percent"
        :value="$applicant->discount">
    </x-students-inputs::text-input>
    @php
        $scholarshipOptions = $admissionScholarships->map( fn($s) => ['key' => $s->id, 'label' => $s->name ]);
    @endphp
    <x-students-inputs::select-input 
        label="Scholarship Type" 
        key="scholarship_id"
        :value="$applicant->family_address_country_id"
        :options="$scholarshipOptions"
        placeholder="Select scholarship type">
    </x-students-inputs::select-input>

    <x-students-inputs::text-input 
        type="number" min="0" step="any" 
        label="Scholarship Percent" 
        placeholder="0.00"
        key="scholarship_percent"
        :value="$applicant->discount">
    </x-students-inputs::text-input>
   
</x-card>
