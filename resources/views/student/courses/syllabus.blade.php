<x-layout>
{{-- <div x-data="{ selected: 'personalInfo' }" x-cloak> --}}
    {{-- <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-xl font-semibold text-gray-900">Details for {{ $course->name }}</h1>
          <p class="mt-2 text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:flex-none flex items-center gap-1">
          @svg('icons/arrow-left', 'h-4, w-4')
          <a href="{{ route('student.courses') }}" class="text-blue-500 hover:underline hover:text-blue-600">Go Back</a>
        </div>
    </div> --}}

    {{-- Tabs --}}
    {{-- <div class="sm:hidden">
      <label for="tabs" class="sr-only">Select a tab</label>
      <!-- Use an "onChange" listener to redirect the user to the selected tab URL. -->
      <select id="tabs" name="tabs" class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        <option x-bind:class="selected === 'personalInfo'">Personal Information</option>
        <option x-bind:class="selected === 'mainInfo'">Main Information</option>
        <option>Course Outline</option>
        <option>Course Materials</option>
        <option>Course Outcome</option>
        <option>Course Evaluation</option>
      </select>
    </div>
    <div class="hidden sm:block">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex" aria-label="Tabs">
          <!-- Current: "border-indigo-500 text-indigo-600", Default: "border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700" -->
            <a href="#" x-on:click="selected = 'personalInfo'"
                x-bind:class="selected === 'personalInfo' ? 'border-indigo-500 text-indigo-600 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium' :
                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium'" aria-current="page">
                Personal Information
            </a>
            <a href="#" x-on:click="selected = 'mainInfo'"
                x-bind:class="selected === 'mainInfo' ? 'border-indigo-500 text-indigo-600 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium' :
                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium'" aria-current="page">
                Main Information
            </a>
            <a href="#" x-on:click="selected = 'outline'"
                x-bind:class="selected === 'outline' ? 'border-indigo-500 text-indigo-600 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium' :
                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium'" aria-current="page">
                Course Outline
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium">
                Course Materials
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium">
                Course Outcome
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 w-1/4 border-b-2 py-4 px-1 text-center text-sm font-medium">
                Course Evaluation
            </a>
        </nav>
      </div>
    </div>

    
</div> --}}


<!--
  This example requires some changes to your config:
  
  ```
  // tailwind.config.js
  module.exports = {
    // ...
    plugins: [
      // ...
      require('@tailwindcss/forms'),
    ],
  }
  ```
-->
{{-- <div x-data="{ selected: 'personalInfo' }" x-cloak>
    <div class="sm:hidden">
      <label for="tabs" class="sr-only">Select a tab</label>
      <!-- Use an "onChange" listener to redirect the user to the selected tab URL. -->
      <select id="tabs" name="tabs" class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        <option selected>My Account</option>
        <option>Company</option>
        <option>Team Members</option>
        <option>Billing</option>
      </select>
    </div>
    <div class="hidden sm:block">
      <nav class="isolate flex divide-x divide-gray-200 rounded-lg shadow" aria-label="Tabs">
        <!-- Current: "text-gray-900", Default: "text-gray-500 hover:text-gray-700" -->
        <a href="#" x-on:click="selected = 'personalInfo'" 
            x-bind:class=" selected === 'personalInfo' ?'text-gray-900 rounded-l-lg group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10' : 
                    'text-gray-500 hover:text-gray-700 group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10'" aria-current="page">
            <span>Personal Information</span>
            <span aria-hidden="true" class="bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
        <a href="#" x-on:click="selected = 'mainInfo'" 
            x-bind:class=" selected === 'mainInfo' ?'text-gray-900 rounded-l-lg group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10' : 
            'text-gray-500 hover:text-gray-700 group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10'" aria-current="page">
            <span>Main Information</span>
            <span aria-hidden="true" x-bind:class="selected === 'mainInfo' ? 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5' : bg-transparent absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
        <a href="#" class="text-gray-500 hover:text-gray-700 group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outline</span>
          <span aria-hidden="true" class="bg-transparent absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
        <a href="#" class="text-gray-500 hover:text-gray-700 rounded-r-lg group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Materials</span>
          <span aria-hidden="true" class="bg-transparent absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
        <a href="#" class="text-gray-500 hover:text-gray-700 rounded-r-lg group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outcome</span>
          <span aria-hidden="true" class="bg-transparent absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
        <a href="#" class="text-gray-500 hover:text-gray-700 rounded-r-lg group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Evaluation Methods</span>
          <span aria-hidden="true" class="bg-transparent absolute inset-x-0 bottom-0 h-0.5"></span>
        </a>
      </nav>
    </div>
  </div> --}}

<div x-data="{ selected: 'personalInfo' }" x-cloak>
    <div class="sm:hidden mb-5">
      <label for="tabs" class="sr-only">Select a tab</label>
      <select id="tabs" name="tabs" x-model="selected" class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        <option value="personalInfo">Personal Information</option>
        <option value="mainInfo">Main Information</option>
        <option value="courseOutline">Course Outline</option>
        <option value="courseMaterials">Course Materials</option>
        <option value="courseOutcome">Course Outcome</option>
        <option value="evaluationMethods">Evaluation Methods</option>
      </select>
    </div>
    <div class="hidden sm:block mb-5">
      <nav class="isolate flex divide-x divide-gray-200 rounded-lg shadow" aria-label="Tabs">
        <a href="#" x-on:click.prevent="selected = 'personalInfo'" :class="{ 'text-gray-900 rounded-l-lg': selected === 'personalInfo', 'rounded-l-lg text-gray-500 hover:text-gray-700': selected !== 'personalInfo' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10" aria-current="page">
          <span>Personal Information</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'personalInfo', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'personalInfo' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'mainInfo'" :class="{ 'text-gray-900': selected === 'mainInfo', 'text-gray-500 hover:text-gray-700': selected !== 'mainInfo' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10" aria-current="page">
          <span>Main Information</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'mainInfo', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'mainInfo' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseOutline'" :class="{ 'text-gray-900': selected === 'courseOutline', 'text-gray-500 hover:text-gray-700': selected !== 'courseOutline' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outline</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseOutline', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseOutline' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseMaterials'" :class="{ 'text-gray-900': selected === 'courseMaterials', 'text-gray-500 hover:text-gray-700': selected !== 'courseMaterials' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Materials</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseMaterials', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseMaterials' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'courseOutcome'" :class="{ 'text-gray-900': selected === 'courseOutcome', 'text-gray-500 hover:text-gray-700': selected !== 'courseOutcome' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Course Outcome</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'courseOutcome', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'courseOutcome' }"></span>
        </a>
        <a href="#" x-on:click.prevent="selected = 'evaluationMethods'" :class="{ 'text-gray-900 rounded-r-lg': selected === 'evaluationMethods', 'rounded-r-lg text-gray-500 hover:text-gray-700': selected !== 'evaluationMethods' }" class="group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium hover:bg-gray-50 focus:z-10">
          <span>Evaluation Methods</span>
          <span aria-hidden="true" :class="{ 'bg-indigo-500 absolute inset-x-0 bottom-0 h-0.5': selected === 'evaluationMethods', 'bg-transparent absolute inset-x-0 bottom-0 h-0.5': selected !== 'evaluationMethods' }"></span>
        </a>
      </nav>
    </div>

    <div x-show="selected === 'personalInfo'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Personal Information</h3>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="col-span-2 mt-6 border-t border-gray-100">
                    <dl class="divide-y divide-gray-100">
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Full name</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->fullname }}, {{ $course->lecturer->title }}</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Email</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->email }}</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Office Phone No.</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecturer->office_number }}</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Website</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">LinkedIn</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Facebook</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                            <dt class="text-sm font-medium leading-6 text-gray-900">Short Bio</dt>
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                        </div>
                    </dl>
                    </div>
                    <div class="pl-4 sm:pl-10">
                        @if ($course->lecturer->photo)
                            <img src="https://bis.beder.edu.al/content/photos/personnel/orig/{{ $course->lecturer->photo }}" class="rounded-lg" alt="photo">
                        @else
                            @svg('icons/avatar', 'h-64 text-gray-200 bg-slate-300 rounded-lg')
                        @endif
                    </div>
                </div>
            </div>
        </div>  
    </div>


    <div x-show="selected === 'mainInfo'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100">
        <div class="overflow-hidden bg-white shadow rounded-lg py-5">
            <div class="px-4 sm:px-10">
                <div class="px-4 sm:px-0">
                    <h3 class="text-base font-semibold leading-7 text-gray-900">Main Information</h3>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Personal details and application.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2">
                    <div class="mt-6 border-t border-gray-100">
                        <dl class="divide-y divide-gray-100">
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Level</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ ucfirst($course->version->level) }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Type</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->type }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Lecture Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lecture_hour_per_week }} hour(s) / week</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Seminar Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->seminar_hour_per_week }} hour(s) / week</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Lab. Hours</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->lab_hour_per_week }} hour(s) / week</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="mt-6 border-t border-gray-100">
                        <dl class="divide-y divide-gray-100">
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Credit</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->credit }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">ECTS</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->ects }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Course Languages</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Regular Semester</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $course->semester_order }}</dd>
                            </div>
                            <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                <dt class="text-sm font-medium leading-6 text-gray-900">Prerequisites</dt>
                                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                            </div>
                        </dl>
                    </div>
                </div>
                <div class="border-t border-gray-300">
                    <div class="px-4 py-6 sm:px-0">
                        <dt class="text-sm font-medium leading-6 text-gray-900">Course Description</dt>
                        <dd class="text-sm leading-6 text-gray-700 sm:mt-0">{{ $course->description_alb }}</dd>
                    </div>
                    <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                        <dt class="text-sm font-medium leading-6 text-gray-900">Course Objectives</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">TODO</dd>
                    </div>
                </div>
            </div>
        </div>  
    </div>
</div>
  
  
  
</x-layout>