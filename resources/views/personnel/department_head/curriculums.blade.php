<x-layout>
   <!-- This example requires Tailwind CSS v2.0+ -->
<div x-data="main()" x-cloak>
    <div class="px-4 sm:px-0">
        <div class="-mx-4 sm:-mx-0 sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">Curriculums</h1>
                <p class="text-sm text-gray-700">Program: <span class="font-medium">{{ $program->truncated_name }}</span></p>
            </div>
            <div class="sm:mt-0 sm:ml-16 sm:flex-none">
                <div class="flex items-center gap-2">
                    <select x-model="program" x-on:change="handleProgramChange" name="program" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }}</option>
                        @endforeach
                    </select>
                    <select x-model="startYear" x-on:change="handleStartYearChange" name="start_year" class="mt-2 block w-1/5 rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        @foreach ($startYears as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="mt-3 flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full">
                        @foreach($semesters as $semesterId)
                            <thead class="bg-slate-200">
                                <tr>
                                    <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                        @if ($semesterId == 0) 
                                            @if ($locale == 'sq')
                                                Me zgjedhje
                                            @else
                                                Elective
                                            @endif 
                                        @else 
                                            Semester {{ $semesterId }} 
                                        @endif 
                                    </th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Name</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Year</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Lang.</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Type</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Lect. Hours</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Sem. Hours</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Lab. Hours</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">Credit</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">ECTS</th>
                                </tr>
                            </thead>
                            @php
                                $courses = $semesterCourses->get($semesterId);
                                $count = 1;
                                $locale = app()->getLocale();
                            @endphp
                            <tbody class="bg-white">
                                @if ($courses)
                                    @php 
                                        $totalLectureHours = 0; 
                                        $totalSeminarHours = 0; 
                                        $totalLabHours = 0; 
                                        $totalCredits = 0; 
                                        $totalEcts = 0; 
                                    @endphp
                                    @foreach($courses as $index => $course)
                                        @php
                                            $totalLectureHours += 15 * $course->lecture_hour_per_week;
                                            $totalSeminarHours += 15 * $course->seminar_hour_per_week;
                                            $totalLabHours += 15 * $course->lab_hour_per_week;
                                            $totalCredits += $course->credit;
                                            $totalEcts += $course->ects;
                                        @endphp
                                        <tr class="border-t border-gray-300">
                                            <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{ $count++ }}. {{ $course->code }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $course->name }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $course->start_year }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $program->languages->first()?->name_sh ?? '-' }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $course->pivot->type }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ 15 * $course->lecture_hour_per_week }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ 15 * $course->seminar_hour_per_week }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ 15 * $course->lab_hour_per_week }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $course->credit }}</td>
                                            <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $course->ects }}</td>
                                        </tr>
                                    @endforeach
                                    @foreach(($electives[$semesterId] ?? []) as $index => $elective)
                                    <tr>
                                        <td scope="col" class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">{{  count($courses) + $index + 1 }}. &mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">
                                            @if ($locale == 'sq')
                                                Lëndë me zgjedhje
                                            @else
                                                Elective Course
                                            @endif
                                        </td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">&mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">Shqip</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ $elective->type }}</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">&mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">&mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">&mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">&mdash;</td>
                                        <td scope="col" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">{{ number_format((30 - $totalEcts) / count($electives[$semesterId]),2) }}</td>
                                    </tr>
                                    @endforeach
                                    @if ($semesterId != 0) 
                                        <tr class="border-t border-gray-200 bg-lime-200">
                                            <th colspan="5" scope="colgroup" class="bg-gray-50 px-4 py-2 text-right text-sm font-semibold text-gray-900 sm:px-6">Total:</th>
                                            <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">{{ $totalLectureHours }}</th>
                                            <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">{{ $totalSeminarHours }}</th>
                                            <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">{{ $totalLabHours }}</th>
                                            <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">{{ $totalCredits }}</th>
                                            <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-gray-900">{{ count($electives) > 0 ? 30 : $totalEcts }}</th>
                                        </tr>
                                    @endif
                                @endif
                            </tbody>
                        @endforeach
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function main() {
      return {
        program: {{ $programId }},
        startYears: {{ Js::from($startYears) }},
        startYear: {{ Js::from($startYear) }},
        handleProgramChange() {
            this.startYear = '';
            let newUrl = `/department/program/${this.program}/curriculum`;
            window.location.href = newUrl;
        },
        handleStartYearChange() {
            let newUrl = `/department/program/${this.program}/curriculum/${this.startYear}`;
            window.location.href = newUrl;
        }
      };
    }
</script>
@endpush
</x-layout>