<x-card title="Documents">
<div>
    <div class="flex flex-col">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5">
            <table class="min-w-full divide-y divide-gray-300">
              <thead class="bg-yellow-50">
                <tr class="divide-x divide-gray-200">
                  <th scope="col" class="py-2 pl-4 pr-4 text-left text-sm font-semibold text-gray-900 sm:pl-6">Document name</th>
                  <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Is required?</th>
                  <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Is available?</th>
                  <th scope="col" class="py-2 pl-4 pr-4 text-left text-sm font-semibold text-gray-900">Valid until</th>
                </tr>
              </thead>
              @foreach ($documentTypes as $document)
                <tbody class="divide-y divide-gray-200 bg-white">
                    <tr class="divide-x divide-gray-200">
                        <td class="whitespace-nowrap py-2 pl-4 pr-4 text-sm font-medium text-gray-900 sm:pl-6">{{ $document->name }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-sm text-gray-500">
                            <input name="is_required[{{ $document->id }}]" 
                                @if ($student->documents()->where('document_type_id', $document->id)->first())
                                    {{ $student->documents()
                                        ->where('document_type_id', $document->id)
                                        ->first()
                                        ->getAttribute('is_required') ? 'checked' : '' }}
                                @endif
                                class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"
                                type="checkbox" value=""
                            >
                        </td>
                        <td class="whitespace-nowrap px-4 py-2 text-sm text-gray-500">
                            <input name="is_available[{{ $document->id }}]"
                                @if ($student->documents()->where('document_type_id', $document->id)->first())
                                    {{ $student->documents()
                                    ->where('document_type_id', $document->id)
                                    ->first()
                                    ->getAttribute('is_available') ? 'checked' : '' }}
                                @endif 
                                class="form-check-input appearance-none h-4 w-4 border border-gray-300 rounded-sm bg-white checked:bg-blue-600 checked:border-blue-600 focus:outline-none transition duration-200 mt-1 align-top bg-no-repeat bg-center bg-contain float-left mr-2 cursor-pointer"       
                                type="checkbox" value=""
                            >
                        </td>
                        <td class="whitespace-nowrap pl-4 py-1 text-sm text-gray-500">
                            @php
                               $doc = $student->documents()->where('document_type_id', $document->id)->first();
                            @endphp
                            @if ($document->name === 'Residence Permit')
                            <div class="relative w-2/3">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    @svg('icons/calendar-icon', 'w-4 h-4 text-gray-500 dark:text-gray-400')
                                </div>
                                <input datepicker datepicker-format="yyyy-mm-dd" type="text" @if($doc) value="{{ $doc->valid_until }}" @endif name="valid_until[{{ $document->id }}]" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-1 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Select date">
                            </div>
                            @endif
                        </td>
                    </tr>
                </tbody>
              @endforeach
            </table>
          </div>
        </div>
      </div>
    </div>
</div>
</x-card>
