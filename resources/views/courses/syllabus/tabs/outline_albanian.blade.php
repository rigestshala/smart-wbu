<x-card title="Outline (Albanian)">
    <div class="px-6 py-5">
        <div class="flex p-4 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div class="font-semibold">
                Ju lutemi të jepni shpjegim rreth një paragraf të çdo teme të leksionit sipas javëve, shoqëruar me literaturën përkatëse të detajuar me faqe.
            </div>
        </div>
        @php
            $outlines = [];
            if ($course->syllabusAlb){
                if ($course->syllabusAlb->outlines) {
                    foreach ($course->syllabusAlb->outlines()->orderBy('id')->get() as $key => $outline){
                        $outlines[] = $outline->text;
                    }
                }
            }
        @endphp

        @for ($index = 0; $index < 15; $index++)
            <input type="hidden" value="" name="outlinesAlb[{{$index}}][id]">
            <div class="col-span-full flex mt-3">
                <label class="block text-sm font-medium leading-6 text-gray-900 mt-1 mr-1">{{ $index + 1 }}.</label>
                <div class="mt-2 w-full flex space-x-2">
                    <span class="text-red-500 font-bold">*</span>
                    <div class="w-full">
                        <textarea name="outlinesAlb[{{$index}}][text]" rows="5" class="block bg-gradient-to-t from-cyan-50 to-blue-50 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('outlinesAlb.'.$index.'.text', $outlines ? $outlines[$index] : null) }}</textarea>
                        @error('outlinesAlb.'.$index.'.text')
                            <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <input type="hidden" value="{{ $index+1 }}" name="outlinesAlb[{{$index}}][order]">
        @endfor

        <input type="hidden" value="" name="outlinesAlb[15][id]">
        <input type="hidden" value="Provim Final" name="outlinesAlb[15][text]">
        <input type="hidden" value="16" name="outlinesAlb[{{$index}}][order]">

        <div class="col-span-full flex mt-3">
            <label class="block text-sm font-medium leading-6 text-gray-900 mt-1 mr-1">{{ $index + 1 }}.</label>
            <div class="mt-2 w-full flex space-x-2">
                <span class="text-red-500 font-bold">*</span>
                <textarea rows="5" disabled class="block cursor-not-allowed border-gray-300 bg-gray-200 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">Provim Final</textarea>
            </div>
        </div>
    </div>

   
</x-card>