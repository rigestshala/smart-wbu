export default function TextInput({ value, updateValue }) {

    // ? "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-red-500 bg-gradient-to-t from-cyan-50 to-blue-50" 
    // : "focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300 bg-gradient-to-t from-cyan-50 to-blue-50";

    return (
        <div className="flex flex-col flex-grow">
            <input className="border focus:border-indigo-500 flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300 bg-gradient-to-t from-cyan-50 to-blue-50" />
            {/* @if($errors->has( $attributeName ))
        <small className="font-bold text-xs text-red-500">
            {{$errors->first(  $attributeName  )}}
        </small>
    @endif */}
        </div>
    )

}