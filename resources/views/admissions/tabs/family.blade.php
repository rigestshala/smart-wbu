<x-card title="Family">
    <x-students-inputs::text-input 
        key="father_profession"
        label="Father's Profession"
        :value="$applicant->father_profession">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="father_current_occupation"
        label="Father's Occupation"
        :value="$applicant->father_current_occupation">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="father_phone"
        label="Father's Phone"
        :value="$applicant->father_phone">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="mother_profession"
        label="Mother's Profession"
        :value="$applicant->mother_profession">
    </x-students-inputs::text-input>
    
    <x-students-inputs::text-input 
        key="mother_current_occupation"
        label="Mother's Occupation"
        :value="$applicant->mother_current_occupation">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="mother_phone"
        label="Mother's Phone"
        :value="$applicant->mother_phone">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="home_phone"
        label="Home Phone"
        :value="$applicant->home_phone">
    </x-students-inputs::text-input>
</x-card>
