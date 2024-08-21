<x-card title="Family">
    <x-students-inputs::text-input 
        key="father_profession"
        label="Father's Profession"
        :value="$student->father_profession">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="father_current_occupation"
        label="Father's Occupation"
        :value="$student->father_current_occupation">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="father_phone"
        label="Father's Phone"
        :value="$student->father_phone">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="mother_profession"
        label="Mother's Profession"
        :value="$student->mother_profession">
    </x-students-inputs::text-input>
    
    <x-students-inputs::text-input 
        key="mother_current_occupation"
        label="Mother's Occupation"
        :value="$student->mother_current_occupation">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="mother_phone"
        label="Mother's Phone"
        :value="$student->mother_phone">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="legal_guardian_phone"
        label="Legal Guardian's Phone"
        :value="$student->legal_guardian_phone">
    </x-students-inputs::text-input>

    <x-students-inputs::text-input 
        key="home_phone"
        label="Home Phone"
        :value="$student->home_phone">
    </x-students-inputs::text-input>
</x-card>
