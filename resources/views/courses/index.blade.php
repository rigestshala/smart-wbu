<x-layout title="Courses">
  <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
      @foreach ($courses as $course)
      <li class="col-span-1 flex flex-col text-center bg-white rounded-lg shadow divide-y divide-gray-200">
          <div class="flex-1 flex flex-col p-8">
              <div class="bg-gradient-to-r from-red-500 to-red-900 text-2xl text-gray-50 font-bold py-10 w-full flex-shrink-0 mx-auto rounded-lg">
                  <span class="border-b border-white">{{ $course->code }}</span>
              </div>
            <h3 class="mt-6 text-gray-900 text-sm font-medium">{{ $course->name }}</h3>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 px-3">
              <div class="w-0 flex-1 flex">
                <a href="{{ route('course.students', $course->id) }}" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/users', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')         
                  <span class="pl-3">Students</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="{{ route('course.syllabus.show', $course->id) }}" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/pencil-square', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')       
                  <span class="ml-3">Syllabus</span>
                </a>
              </div>
            </div>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 mx-3">
              <div class="w-0 flex-1 flex">
                <a href="{{ route('course.evaluation.show', $course->id) }}" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/calculator', 'w-5 h-5 text-gray-500 group-hover:text-gray-600') 
                  <span class="ml-3">Evaluation</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="{{ route('course.attendance.index', $course->id) }}" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/users', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Attendance</span>
                </a>
              </div>
            </div>
          </div>
          <div>
            <div class="flex divide-x divide-gray-200 mx-3">
              <div class="w-0 flex-1 flex">
                <a href="mailto:janecooper@example.com" class="relative -mr-px w-0 flex-1 inline-flex group items-start justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-bl-lg hover:text-gray-500">
                  @svg('icons/document', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Exams</span>
                </a>
              </div>
              <div class="w-0 flex-1 flex pl-3">
                <a href="tel:+1-202-555-0170" class="relative w-0 flex-1 inline-flex items-start group justify-start py-4 text-sm text-gray-500 hover:font-semibold border border-transparent rounded-br-lg hover:text-gray-500">
                  @svg('icons/scale', 'w-5 h-5 text-gray-500 group-hover:text-gray-600')
                  <span class="ml-3">Grades</span>
                </a>
              </div>
            </div>
          </div>
        </li>
      @endforeach
    
      <!-- More people... -->
  </ul>
</x-layout>