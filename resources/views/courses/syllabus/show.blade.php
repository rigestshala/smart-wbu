<x-layout title="Syllabus">
    <div class="font-medium text-gray-400 text-lg mb-3 pb-1 border-b border-gray-300">{{ $course->code }} / {{ $course->name }}</div>
    <div class="rounded overflow-hidden shadow-md bg-gray-50">
        <div class="px-6 py-4">
            <div class="font-medium text-gray-400 text-base mb-3">Main Course Information</div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Lecture Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $course->lecture_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Seminar Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $course->seminar_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Lab. Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $course->lab_hour_per_week }} hours(s)/week</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Credit <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $course->credit }}</p>
            </div>
            <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">ECTS <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $course->ects }}</p>
            </div>
        </div>
    </div>  
    <div class="flex justify-end mt-5">
        <a href="{{ route('syllabus.edit', $course->id) }}" type="button" class="bg-blue-500 hover:bg-blue-600 text-gray-50 rounded-md px-3 py-1">Update</a>
    </div>  
</x-layout>