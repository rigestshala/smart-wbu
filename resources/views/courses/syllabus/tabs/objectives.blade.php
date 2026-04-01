<x-card>
    <div class="pt-8">
        <div class="flex items-center p-4 m-2 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50 _dark:bg-gray-800 _dark:text-blue-400 _dark:border-blue-800" role="alert">
            <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <span class="sr-only">Info</span>
            <div>
              <span class="font-medium">The objectives of the course are the goals that the course aims to achieve at the end of it.</span>
            </div>
        </div>

        <div class="col-span-full px-2">
            <label for="courseObjectivesAlb" class="block text-sm font-medium leading-6 text-gray-900">Objectives (Albanian) <span class="text-red-600 font-bold">*</span></label>
            <div class="mt-1">
                <textarea id="courseObjectivesAlb" name="courseObjectivesAlb[course_objective]" rows="5" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('courseObjectivesAlb.course_objective', $course->syllabusAlb ? $course->syllabusAlb->course_objective: '') }}</textarea>
                @error('courseObjectivesAlb.course_objective')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-span-full px-2 mt-6">
            <label for="courseObjectivesEn" class="block text-sm font-medium leading-6 text-gray-900">Objectives (English) <span class="text-red-600 font-bold">*</span></label>
            <div class="mt-1">
                <textarea id="courseObjectivesEn" name="courseObjectivesEn[course_objective]" rows="5" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">{{ old('courseObjectivesEn.course_objective', $course->syllabusEn ? $course->syllabusEn->course_objective: '') }}</textarea>
                @error('courseObjectivesEn.course_objective')
                    <small class="font-bold text-xs text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
</x-card>
