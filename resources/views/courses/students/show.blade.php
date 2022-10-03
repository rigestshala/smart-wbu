<x-layout title="{{ $student->first_name }} {{ $student->last_name }}">
    <div class="w-full lg:w-4/6 space-y-5 relative">
        <div class="rounded-lg overflow-hidden shadow-lg bg-white static">
            <div class="px-6 py-4">
              <div class="font-medium text-base text-gray-500 mb-2">Student Information</div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Name - Surname <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->first_name }} {{ $student->last_name }}</p>
              </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Student No. <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->number }}</p>
              </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Registration Date <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ \Carbon\Carbon::parse($student->reg_date)->format('d M Y') }}</p>
              </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Department <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->department->name }}</p>
              </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Program <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->studyProgram->name }}</p>
              </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                  <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Status <span class="float-right pr-1 hidden sm:block">: </span></p>
                  <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->status }}</p>
                </div>
              <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                  <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Email <span class="float-right pr-1 hidden sm:block">: </span></p>
                  <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->email }}</p>
                </div>
                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Gender<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ ($student->gender==1) ? "Male" : 'Female' }}</p>
                </div>
                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                    <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Citizenship<span class="float-right pr-1 hidden sm:block">: </span></p>
                    <p class="text-gray-600 text-sm w-full sm:w-2/3">{{ $student->citizenship }}</p>
                </div>
                <div class="flex flex-col sm:flex-row items-center border-b border-gray-200 mb-2">
                <p class="text-gray-700 font-medium text-sm w-full sm:w-1/3">Academic Advisor <span class="float-right pr-1 hidden sm:block">: </span></p>
                <p class="text-gray-600 text-sm w-full sm:w-2/3"> @if ($student->advisor)  {{ $student->advisor->personnel->first_name }} {{ $student->advisor->personnel->last_name }}, {{ $student->advisor->personnel->title }}@endif</p>
              </div>
            </div>
        </div>
    </div>
</x-layout>