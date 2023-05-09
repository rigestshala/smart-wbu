<x-card>
    <div class="p-2">
        <div class="flex p-4 m-4 text-xs sm:text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800" role="alert">
            <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="sr-only">Info</span>
            <div>
            <span class="font-medium">
                Përshkrimi është një abstrakt që jep idenë e përgjithshme të kursi lëndës.
                </span>
            </div>
        </div>

        <div class="col-span-full px-4">
            <label for="coreConceptsAlb" class="block text-sm font-medium leading-6 text-gray-900">Core Concepts (Albanian) <span class="text-red-600 font-bold">*</span></label>
            <div class="mt-1">
                <textarea id="coreConceptsAlb" name="coreConceptsAlb[basic_concepts]" rows="5" class="block w-full bg-gradient-to-t from-cyan-50 to-blue-50 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('coreConceptsAlb.basic_concepts', $course->syllabusAlb ? $course->syllabusAlb->basic_concepts : '') }}</textarea>
                @error('coreConceptsAlb.basic_concepts')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-span-full px-4 mt-6">
            <label for="coreConceptsEn" class="block text-sm font-medium leading-6 text-gray-900">Core Concepts (English) <span class="text-red-600 font-bold">*</span></label>
            <div class="mt-1">
                <textarea id="coreConceptsEn" name="coreConceptsEn[basic_concepts]" rows="5" class="block w-full bg-gradient-to-t from-cyan-50 to-blue-50 rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('coreConceptsEn.basic_concepts', $course->syllabusEn ? $course->syllabusEn->basic_concepts : '') }}</textarea>
                @error('coreConceptsEn.basic_concepts')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
</x-card>

