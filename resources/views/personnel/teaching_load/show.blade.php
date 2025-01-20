<x-layout>
<div class="px-4 sm:px-0 bg-white rounded-lg shadow-lg">
    <div class="sm:flex sm:items-center p-6">
        <div class="sm:flex-auto">
        <h1 class="text-base font-semibold leading-6 text-gray-900">{{ $personnel->full_name }} courses</h1>
        <p class="mt-1 text-sm text-gray-700">All courses for {{ app('currentSemester')->name }} {{ app('currentAcademicYear')->name }}.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button 
                type="button" 
                onclick="window.print()" 
                class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Print
            </button>
        </div>
    </div>
    <div class="-mx-4 flow-root sm:mx-0 px-6 pb-6">
        <table class="min-w-full">
        <colgroup>
            <col class="w-full sm:w-1/2">
            <col class="sm:w-1/6">
            <col class="sm:w-1/6">
            <col class="sm:w-1/6">
        </colgroup>
        <thead class="border-b border-gray-300 text-gray-900">
            <tr>
            <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Project</th>
            <th scope="col" class="hidden px-3 py-2 text-right text-sm font-semibold text-gray-900 sm:table-cell">Lecture</th>
            <th scope="col" class="hidden px-3 py-2 text-right text-sm font-semibold text-gray-900 sm:table-cell">Seminar</th>
            <th scope="col" class="hidden px-3 py-2 text-right text-sm font-semibold text-gray-900 sm:table-cell">Lab</th>
            <th scope="col" class="py-2 pl-3 pr-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($personnel->courses->where('semester_id', app('currentSemester')->id) as $course)
            <tr class="border-b border-gray-200">
                <td class="max-w-0 py-3 pl-4 pr-3 text-sm sm:pl-0">
                    <div class="font-medium text-gray-900">{{ $course->code }} - {{ $course->section_order }}</div>
                    <div class="mt-1 truncate text-gray-500">{{ $course->name }}</div>
                </td>
                <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ $course->lecture_hour_per_week }}</td>
                <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ intval($course->seminar_hour_per_week) }}</td>
                <td class="hidden px-3 py-3 text-right text-sm text-gray-500 sm:table-cell">{{ intval($course->lab_hour_per_week) }}</td>
                <td class="py-3 pl-3 pr-4 text-right text-sm text-gray-500 sm:pr-0">{{ $course->duration_hours }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th scope="row" colspan="4" class="hidden pl-4 pr-3 pt-6 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Lecture</th>
                <th scope="row" class="pl-4 pr-3 pt-6 text-left text-sm font-normal text-gray-500 sm:hidden">Lecture</th>
                <td class="pl-3 pr-4 pt-6 text-right text-sm text-gray-500 sm:pr-0">{{ $personnel->totalLectureHours }} h/w</td>
            </tr>
            <tr>
                <th scope="row" colspan="4" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Seminar</th>
                <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-normal text-gray-500 sm:hidden">Seminar</th>
                <td class="pl-3 pr-4 pt-4 text-right text-sm text-gray-500 sm:pr-0">{{ $personnel->totalSeminarHours }} h/w</td>
            </tr>
            <tr>
            <tr>
                <th scope="row" colspan="4" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Lab</th>
                <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-normal text-gray-500 sm:hidden">Lab</th>
                <td class="pl-3 pr-4 pt-4 text-right text-sm text-gray-500 sm:pr-0">{{ $personnel->totalLabHours }} h/w</td>
            </tr>
            <tr>
                <th scope="row" colspan="4" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>
                <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>
                <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $personnel->totalHours }}h/week</td>
            </tr>
        </tfoot>
        </table>
    </div>
</div>  
</x-layout>