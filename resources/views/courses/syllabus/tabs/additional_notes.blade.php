<x-card title="Additional Notes">
    <div class="flex p-4 m-4 w-full lg:w-4/5 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
        <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <span class="sr-only">Info</span>
        <div>
            <span class="font-medium">
                Hapësira ku pedagogu parashtron mendime, rekomandime, 
                vërejtje, kufizime, rezerva që lidhen me zhvillimin e lëndës në fjalë gjatë vitit akademik, 
                nëse ka, si edhe elementët e Kodit të Etikës
            </span>
        </div>
    </div>

    <div class="flex p-4 m-4 w-full lg:w-4/5 text-xs sm:text-sm text-gray-600 bg-yellow-50 rounded-lg" role="alert">
        <div class="font-medium">
                Studenti ështe i detyruar të respektojë rregullat e etikës të përfshira në rregulloret e brendshme
                si Rregullorja e Disiplinës së Studentëve, Rregullat mbi Organizimin e Provimeve etj.
                Studenti mban përgjegjësi të plotë në cdo rast shkeljeje të rregullave lidhur me organizimin e provimeve,
                plagjiaturën, falsifikimin. Gjithashtu, mban përgjegjësi në rast të shkeljeve të të gjitha normave të tjera
                që rregullojnë marrëdhëniet mes studentëve me njëri-tjetrin dhe me personelin akademik dhe atë mbështetës.
                <span class="italic font-bold">← Ky tekst do të shtohet automatikisht.</span>
            </span>
        </div>
    </div>
    <x-syllabus-inputs::textarea-input 
        key="additionalNotesAlb[lecturer_notes]"
        label="Albanian note *(opsional)"
        :value="$course->syllabusAlb ? $course->syllabusAlb->lecturer_notes: ''">
    </x-syllabus-inputs::textarea-input>
    <x-syllabus-inputs::textarea-input 
        key="additionalNotesEn[lecturer_notes]"
        label="English note *(opsional)"
        :value="$course->syllabusEn ? $course->syllabusEn->lecturer_notes: ''">
    </x-syllabus-inputs::textarea-input>
</x-card>
