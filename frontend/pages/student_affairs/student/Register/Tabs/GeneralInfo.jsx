import Card from "@/components/Card";
import TextInput from "../../Inputs/TextInput";

export default function GeneralInfo() {
    return (
        <Card title="General Info">
            <TextInput label="Name" required={true}/>
            <TextInput label="Surname" required={true}/>
            <TextInput label="Father's Name" required={true}/>
            <TextInput label="Gender" required={true}/>
            <TextInput label="Birthdate" required={true}/>
            <TextInput label="Birthplace" required={true}/>
            <TextInput label="Birthplace Country" required={true}/>
            <TextInput label="ID document type/Number" required={true}/>
            <TextInput label="Marital Status" required={true}/>
            <TextInput label="Blood Type" required={false}/>
            <TextInput label="Citizenship" required={true}/>
            <TextInput label="Secondary Citizenship" required={false}/>
            <TextInput label="Personal E-mail" required={true}/>
            <TextInput label="Phone Number" required={true}/>
        </Card>
    )
}
{/* <x-students-inputs::text-input
label="Name" key="first_name"
:value="$student->first_name">
</x-students-inputs::text-input> */}