<x-card title="Documents">
    <div class="relative overflow-x-auto sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 _dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 __dark:bg-gray-700 _dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Document name
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Exists?
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documentTypes as $documentType)
                <tr class="bg-white border-b __dark:bg-gray-800 _dark:border-gray-700">
                    <th scope="row" class="px-6 py-2 font-medium text-gray-900 __dark:text-white whitespace-nowrap">
                       {{ $documentType->name }}
                    </th>
                    <td class="px-6 py-2">
                        <div class="form-check">
                            <input name="document[{{ $documentType->id }}]"
                                @if ($personnel->documents()->where('document_type_id', $documentType->id)->first())
                                    {{ $personnel->documents()
                                        ->where('document_type_id', $documentType->id)
                                        ->first()
                                        ->getAttribute('exists') ? 'checked' : '' }}
                                @endif
                                class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer" type="checkbox" value="" id="flexCheckDefault">
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>

