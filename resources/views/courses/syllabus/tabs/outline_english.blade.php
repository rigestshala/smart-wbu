<x-card title="Outline (English)">
    <div class="px-6 py-5">
        <div class="flex items-center p-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Ju lutemi të jepni shpjegim rreth një paragraf të çdo teme të leksionit sipas javëve, shoqëruar me literaturën përkatëse të detajuar me faqe.</span>
            </div>
        </div>
        @php
            $outlines = [];
            if ($course->syllabusEn){
                if ($course->syllabusEn->outlines) {
                    foreach ($course->syllabusEn->outlines()->orderBy('id')->get() as $key => $outline){
                        $outlines[] = $outline->text;
                    }
                }
            }
        @endphp

        @for ($index = 0; $index < 15; $index++)
            <input type="hidden" value="" name="outlinesEn[{{$index}}][id]">
            <div class="col-span-full flex mt-3">
                <label class="block text-sm font-medium leading-6 text-gray-900 mt-1 mr-1">{{ $index + 1 }}.</label>
                <div class="mt-2 w-full flex space-x-2">
                    <span class="text-red-500 font-bold">*</span>
                    <div class="w-full">
                        <textarea name="outlinesEn[{{$index}}][text]" rows="5" class="block bg-gradient-to-t from-cyan-50 to-blue-50 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('outlinesEn.'.$index.'.text', $outlines ? $outlines[$index] : null) }}</textarea>
                        @error('outlinesEn.'.$index.'.text')
                            <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <input type="hidden" value="{{ $index+1 }}" name="outlinesEn[{{$index}}][order]">
        @endfor

        <input type="hidden" value="" name="outlinesEn[15][id]">
        <input type="hidden" value="Final Exam" name="outlinesEn[15][text]">
        <input type="hidden" value="16" name="outlinesEn[{{$index}}][order]">

        <div class="col-span-full flex mt-3">
            <label class="block text-sm font-medium leading-6 text-gray-900 mt-1 mr-1">{{ $index + 1 }}.</label>
            <div class="mt-2 w-full flex space-x-2">
                <span class="text-red-500 font-bold">*</span>
                <textarea rows="5" disabled class="block cursor-not-allowed border-gray-300 bg-gray-200 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">Final Exam</textarea>
            </div>
        </div>
    </div>
</x-card>