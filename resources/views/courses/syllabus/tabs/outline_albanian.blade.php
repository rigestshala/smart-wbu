<x-card title="Outline (Albanian)">
    <div class="flex p-4 m-4 w-full lg:w-4/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div class="font-semibold">
            Ju lutemi të jepni shpjegim rreth një paragraf të çdo teme të leksionit sipas javëve, shoqëruar me literaturën përkatëse të detajuar me faqe.
        </div>
    </div>
    @foreach ($course->syllabusAlb->outlines()->orderBy('id')->get() as $key => $outline)
    <input type="hidden" value="" name="outlinesAlb[{{$key}}][id]">
    <x-syllabus-inputs::textarea-input 
        key="outlinesAlb[{{$key}}][text]"
        label="{{ $key+1 }}."
        :value="$outline->text">
    </x-syllabus-inputs::textarea-input>
    @endforeach
</x-card>