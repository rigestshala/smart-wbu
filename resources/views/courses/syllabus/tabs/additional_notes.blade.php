<x-card title="Additional Notes">
    <div class="p-2">
        <div class="flex items-center p-4 m-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">Hapësira ku pedagogu parashtron mendime, rekomandime, 
                vërejtje, kufizime, rezerva që lidhen me zhvillimin e lëndës në fjalë gjatë vitit akademik, 
                nëse ka, si edhe elementët e Kodit të Etikës</span>
            </div>
        </div>

        <div class="flex p-4 m-4 text-xs sm:text-sm text-gray-600 bg-yellow-50 rounded-lg" role="alert">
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

        <div class="col-span-full px-4">
            <label for="additionalNotesAlb" class="block text-sm font-medium leading-6 text-gray-900">Albanian note *(opsional)</label>
            <div class="mt-1">
                <textarea id="additionalNotesAlb" name="additionalNotesAlb[lecturer_notes]" rows="5" class="block w-full bg-gradient-to-t from-cyan-50 to-blue-50 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('additionalNotesAlb.lecturer_notes', $course->syllabusAlb ? $course->syllabusAlb->lecturer_notes: '') }}</textarea>
                @error('additionalNotesAlb.lecturer_notes')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-span-full px-4 mt-6">
            <label for="additionalNotesEn" class="block text-sm font-medium leading-6 text-gray-900">English note *(opsional)</label>
            <div class="mt-1">
                <textarea id="additionalNotesEn" name="additionalNotesEn[lecturer_notes]" rows="5" class="block w-full bg-gradient-to-t from-cyan-50 to-blue-50 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('additionalNotesEn.lecturer_notes', $course->syllabusEn ? $course->syllabusEn->lecturer_notes: '' ) }}</textarea>
                @error('additionalNotesEn.lecturer_notes')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
</x-card>
