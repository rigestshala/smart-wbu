import { default as BaseTextInput } from '@/components/Inputs/TextInput'

export default function TextInput({ key, label, value, required }) {
    return (
        <div className="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
            <div className="w-1/4 font-semibold text-sm mx-2 mt-3 text-gray-600">{label}</div>
            <div className="flex-1 flex flex-col md:flex-row w-3/4">
                <div className="flex-1 mx-2">
                    <div className="p-1 bg-white">
                        <div className="flex">
                            {required
                                ? <span className="text-red-500 font-bold mr-2">*</span>
                                : <span className="text-red-500 font-bold mr-2">&nbsp;&nbsp;</span>
                            }
                            <BaseTextInput />
                            {/* // <x- > */}
                        </div>
                    </div>
                </div>
            </div>
        </div >
    )

}