<x-card>
   <div class="px-5 sm:pt-5">
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 my-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Department <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 text-xs sm:text-sm w-full sm:w-2/3">{{ $course->department->name }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Course Code <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 font-semibold text-xs sm:text-sm w-full sm:w-2/3">{{ $course->code }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Course Type <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 text-xs sm:text-sm w-full sm:w-2/3">{{ $course->type }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Course Name (Albanian) <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 font-semibold text-xs sm:text-sm w-full sm:w-2/3">{{ $course->name }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Course Name (English) <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 font-semibold text-xs sm:text-sm w-full sm:w-2/3">{{ $course->name_en }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Weekly Lecture Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 text-xs sm:text-sm w-full sm:w-2/3">{{ $course->lecture_hour_per_week }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Weekly Seminar Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 text-xs sm:text-sm w-full sm:w-2/3">{{ $course->seminar_hour_per_week }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Weekly Lab. Hours <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-gray-600 text-xs sm:text-sm w-full sm:w-2/3">{{ $course->lab_hour_per_week}}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">Credit <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-red-700 text-sm w-full font-semibold sm:w-2/3">{{ $course->credit }}</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-4">
            <p class="text-gray-700 font-medium text-xs sm:text-sm w-full sm:w-1/3 pb-1 sm-pb-0">ECTS <span class="float-right pr-1 hidden sm:block">: </span></p>
            <p class="text-red-700 text-sm w-full font-semibold sm:w-2/3">{{ $course->ects }}</p>
        </div>
   </div>
</x-card>
