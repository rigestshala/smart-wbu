<x-card title="Documents">
    <div class="relative overflow-x-auto sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 _dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 _dark:bg-gray-700 _dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Document name
                </th>
                <th scope="col" class="px-6 py-3">
                    Is required?
                </th>
                <th scope="col" class="px-6 py-3">
                    Is available?
                </th>
                <th scope="col" class="px-6 py-3">
                    Valid until
                </th>
                <th scope="col" class="px-6 py-3">
                    <span class="sr-only">Edit</span>
                </th>
            </tr>
            </thead>
            <tbody>
            @foreach ($documentTypes as $documentType)
                <tr class="bg-white border-b _dark:bg-gray-800 _dark:border-gray-700">
                    <th scope="row" class="px-6 py-2 font-medium text-gray-900 _dark:text-white whitespace-nowrap">
                        {{ $documentType->doc_name }}
                    </th>
                    <td class="px-6 py-2">
                        <div class="form-check">
                            <input name="is_required[{{ $documentType->doc_type_id }}]" 
                                @if ($student->documents()->where('document_type_id', $documentType->doc_type_id)->first())
                                    {{ $student->documents()
                                        ->where('document_type_id', $documentType->doc_type_id)
                                        ->first()
                                        ->getAttribute('is_required') ? 'checked' : '' }}
                                @endif
                                class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"
                                type="checkbox" value="" id="flexCheckDefault">
                        </div>
                    </td>
                    <td class="px-6 py-2">
                        <div class="form-check">
                            <input name="is_available[{{ $documentType->doc_type_id }}]"
                                @if ($student->documents()->where('document_type_id', $documentType->doc_type_id)->first())
                                    {{ $student->documents()
                                    ->where('document_type_id', $documentType->doc_type_id)
                                    ->first()
                                    ->getAttribute('is_available') ? 'checked' : '' }}
                                @endif 
                                class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"       
                                type="checkbox" value="" id="flexCheckDefault">
                        </div>
                    </td>
                    <td class="px-6 py-2">

                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-card>
