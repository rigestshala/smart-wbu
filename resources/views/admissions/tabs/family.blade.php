<x-card title="Family">
    <x-admissions-inputs::text-input 
        key="father_profession"
        label="Father's Profession"
        :value="$application->father_profession">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="father_current_occupation"
        label="Father's Occupation"
        :value="$application->father_current_occupation">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="father_phone"
        label="Father's Phone"
        :value="$application->father_phone">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="mother_profession"
        label="Mother's Profession"
        :value="$application->mother_profession">
    </x-admissions-inputs::text-input>
    
    <x-admissions-inputs::text-input 
        key="mother_current_occupation"
        label="Mother's Occupation"
        :value="$application->mother_current_occupation">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="mother_phone"
        label="Mother's Phone"
        :value="$application->mother_phone">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input  
        key="legal_guardian_phone"
        label="Legal Guardian's Phone"
        :value="$application->legal_guardian_phone">
    </x-admissions-inputs::text-input>

    <x-admissions-inputs::text-input 
        key="home_phone"
        label="Home Phone"
        :value="$application->home_phone">
    </x-admissions-inputs::text-input>
</x-card>
