<x-card title="Outline (Albanian)">
    <div class="flex p-4 m-4 w-full lg:w-4/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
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
        <x-syllabus-inputs::textarea-input 
            key="outlinesAlb[{{$index}}][text]"
            label="{{ $index+1 }}."
            :value="$outlines ? $outlines[$index] : null">
        </x-syllabus-inputs::textarea-input>
        <input type="hidden" value="{{ $index+1 }}" name="outlinesAlb[{{$index}}][order]">
    @endfor

    <input type="hidden" value="" name="outlinesAlb[15][id]">
    <input type="hidden" value="Provim Final" name="outlinesAlb[15][text]">
    <input type="hidden" value="16" name="outlinesAlb[{{$index}}][order]">
        
    <div class="flex flex-col md:flex-row border-b border-gray-200 py-1 my-1 px-2">
        <div class="w-1/5 text-sm font-semibold mx-2 mt-3 text-gray-500">16</div>
        <div class="flex-1 flex flex-col md:flex-row w-4/5">
            <div class="flex-1 mx-2">
                <div class="p-1 bg-white">
                    <div class="flex">
                        <span class="text-red-500 font-bold mr-2">&nbsp;&nbsp;</span>
                        <textarea rows="5" cols="50" disabled class="cursor-not-allowed flex-1 block w-full rounded-md text-sm p-1.5 border-gray-300 bg-gray-200">Provim Final</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
</x-card>