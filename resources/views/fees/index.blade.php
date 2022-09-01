<x-layout title="Fees">
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-6 py-3">ID</th>
                <th scope="col" class="px-6 py-3">Year</th>
                <th scope="col" class="px-6 py-3">total students</th>
                <th scope="col" class="px-6 py-3 float-right">Action</th>
            </tr>
            </thead>
            <tbody x-data="{}">
                @foreach($academic_years as $academic_year)
                    <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200">
                        <td class="px-6 py-1">
                            {{ $academic_year->id }}
                        </td>
                        <td class="px-6 py-1">
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded dark:bg-yellow-200 dark:text-yellow-900">{{ $academic_year->name }}</span>
                        </td>
                        @php 
                            // $total_students = \DB::table('study_programs as sp')
                            //             ->join('students as s', 's.study_program_id', '=', 'sp.id')
                            //             ->join('university_fees as f', 'f.study_program_id', '=', 'sp.id')
                            //             ->where('f.year_id', $academic_year->id)
                            //             ->count();

                      
                        @endphp
                        <td class="px-6 py-1">
                            {{-- {{ $total_students }} --}}
                        </td>
                        {{-- {{ dd( $total_students) }} --}}
                        <td class="px-6 py-1 float-right">
                            {{-- {{ dd($year_ids) }} --}}
                            @if (!in_array($academic_year->id, $year_ids))
                            <div class="flex items-center text-red-500">
                                @svg('icons/alert', 'w-5 h-5') <span class="font-semibold px-1"> this year has no fees.</span> 
                                <a href="{{ route('fees.create', $academic_year->id) }}" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">Add fees</a>
                            </div>
                            @else
                                <a href="{{ route('fees.show', $academic_year->id) }}" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">See all fees for this year</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-5">
            {{ $academic_years->links() }}
        </div>
    </div>

    {{-- <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : '2021-2022' }" 
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                @foreach($academic_years as $academic_year)
                    @php
                         $fees = \DB::table('university_fees as f')
                            ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                            ->where('f.year_id', $academic_year->id)
                            ->where('f.is_beder', false)
                            ->where('f.country_group', 2)
                            ->orderBy('f.id','desc')
                            ->get();
                    @endphp
                    <div class="mx-auto" x-show="tab == '{{ $academic_year->name }}'">
                        <div class="rounded-lg overflow-hidden shadow bg-white border">
                            <div class="mt-2 pb-10">
                                <div class="flex justify-between items-center px-4">
                                    <h4 class="font-bold py-3 mb-1 text-gray-800 text-xl">{{ $academic_year->name }}</h4>
                                    <a href="#" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">Add fees for upcoming year</a>
                                </div>
                                @foreach ($fees as $fee)
                                    <ul class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                                        <li>{{ $fee->name }}</li>
                                        <li><span class="border-b border-gray-500 bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded dark:bg-yellow-200 dark:text-yellow-900">{{ $fee->fee }} €</span></li>
                                    </ul>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="sidebar w-full lg:w-1/5 lg:ml-4">
                <div class="_rounded-lg overflow-hidden _shadow">
                    <div class="">
                            @foreach( $academic_years as $academic_year )
                                <div @click.prevent="tab = '{{ $academic_year->name }}'; window.location.hash = '{{ $academic_year->name }}'"
                                    :class="{'bg-zinc-50 text-red-800': tab === '{{ $academic_year->name }}' }" 
                                    class="_border-b _border-gray-200 p-2 rounded-lg cursor-pointer select-none flex justify-between items-center">
                                    <div class="pl-3">{{ $academic_year->name }}</div>
                                </div>
                            @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
</x-layout>