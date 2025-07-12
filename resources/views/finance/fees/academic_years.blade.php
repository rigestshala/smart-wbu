<x-layout>
    {{-- <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-left text-gray-50">
            <thead class="text-xs text-gray-100 uppercase bg-gray-500">
            <tr>
                <th scope="col" class="px-10 py-3">ID</th>
                <th scope="col" class="px-10 py-3">Year</th>
                <th scope="col" class="px-10 py-3">Start Date</th>
                <th scope="col" class="px-10 py-3">End Date</th>
                <th scope="col" class="px-10 py-3">total students</th>
                <th scope="col" class="px-10 py-3 float-right">Action</th>
            </tr>
            </thead>
            <tbody x-data="{}">
                @foreach($academicYears as $academicYear)
                    <tr class="border-b text-neutral-500 even:bg-neutral-50 odd:bg-neutral-200">
                        <td class="px-10 py-1">
                            {{ $academicYear->id }}
                        </td>
                        <td class="px-10 py-1">
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded _dark:bg-yellow-200 _dark:text-yellow-900">{{ $academicYear->name }}</span>
                        </td>
                        <td class="px-10 py-1">
                            {{ $academicYear->start_date }}
                        </td>
                        <td class="px-10 py-1">
                            {{ $academicYear->end_date }}
                        </td>
                        <td class="px-10 py-1">
                            <span class="bg-green-100 text-green-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded _dark:bg-green-200 _dark:text-green-900">{{ $academicYear->students->count() }}</span>
                        </td>
                        <td class="px-10 py-1 float-right">
                            @if ( ! ($academicYear->fees())->exists() && ! isset($students[$academicYear->id]))
                            <div class="flex items-center text-red-500">
                                @svg('icons/alert', 'w-5 h-5') <span class="font-semibold px-1"> this year has no fees.</span> 
                                <a href="{{ route('fees.create', $academicYear->id) }}" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">Add fees</a>
                            </div>
                            @else
                                <a href="{{ route('fees.show', $academicYear->id) }}" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">See all fees for this year</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-5">
            {{ $academicYears->links() }}
        </div>
    </div> --}}

    {{-- <div class="flex flex-col lg:flex-row">
        <div x-data="{ tab: window.location.hash ? window.location.hash.substring(1) : '2021-2022' }" 
            class="flex flex-col-reverse lg:flex-row w-full gap-5">
            <div class="table-container w-full lg:w-4/5">
                @foreach($academicYears as $academicYear)
                    @php
                         $fees = \DB::table('university_fees as f')
                            ->join('study_programs as p', 'p.id', '=', 'f.study_program_id')
                            ->where('f.year_id', $academicYear->id)
                            ->where('f.is_beder', false)
                            ->where('f.country_group', 2)
                            ->orderBy('f.id','desc')
                            ->get();
                    @endphp
                    <div class="mx-auto" x-show="tab == '{{ $academicYear->name }}'">
                        <div class="rounded-lg overflow-hidden shadow bg-white border">
                            <div class="mt-2 pb-10">
                                <div class="flex justify-between items-center px-4">
                                    <h4 class="font-bold py-3 mb-1 text-gray-800 text-xl">{{ $academicYear->name }}</h4>
                                    <a href="#" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">Add fees for upcoming year</a>
                                </div>
                                @foreach ($fees as $fee)
                                    <ul class="flex justify-between items-center px-4 py-1 border-b border-gray-150">
                                        <li>{{ $fee->name }}</li>
                                        <li><span class="border-b border-gray-500 bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded _dark:bg-yellow-200 _dark:text-yellow-900">{{ $fee->fee }} €</span></li>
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
                            @foreach( $academicYears as $academicYear )
                                <div @click.prevent="tab = '{{ $academicYear->name }}'; window.location.hash = '{{ $academicYear->name }}'"
                                    :class="{'bg-zinc-50 text-red-800': tab === '{{ $academicYear->name }}' }" 
                                    class="_border-b _border-gray-200 p-2 rounded-lg cursor-pointer select-none flex justify-between items-center">
                                    <div class="pl-3">{{ $academicYear->name }}</div>
                                </div>
                            @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div> --}}




<!-- This example requires Tailwind CSS v2.0+ -->
<div class="px-4 sm:px-0">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Academic years</h1>
        <p class="text-sm text-gray-700">A list of all the users in your account including their name, title, email and role.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Add user</button>
      </div>
    </div>
    <div class="-mx-4 mt-1 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:-mx-6 md:mx-0 md:rounded-lg">
      <table class="min-w-full divide-y divide-gray-300">
        <thead class="bg-gray-50">
          <tr>
            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">Start date</th>
            <th scope="col" class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:table-cell">End date</th>
            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Students</th>
            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
              <span class="sr-only">Edit</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach($academicYears as $academicYear)
                <tr>
                    <td class="w-full max-w-0 py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:w-auto sm:max-w-none sm:pl-6">
                    {{ $academicYear->name }}
                    <dl class="font-normal lg:hidden">
                        <dt class="sr-only">Start Date</dt>
                        <dd class="mt-1 truncate text-gray-700">{{ $academicYear->start_date->format('d-m-Y') }}</dd>
                        <dt class="sr-only sm:hidden">End date</dt>
                        <dd class="mt-1 truncate text-gray-500 sm:hidden">{{ $academicYear->end_date->format('d-m-Y') }}</dd>
                    </dl>
                    </td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 lg:table-cell">{{ $academicYear->start_date->format('d-m-Y') }}</td>
                    <td class="hidden px-3 py-4 text-sm text-gray-500 sm:table-cell">{{ $academicYear->end_date->format('d-m-Y') }}</td>
                    <td class="px-3 py-4 text-sm text-gray-500"><span class="inline-flex items-center rounded-md bg-green-100 px-2 py-1 text-xs font-medium text-green-700">{{ $academicYear->students->count() }}</span></td>
                    <td class="py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        @if ( !($academicYear->fees())->exists() && $academicYear->students->count() == 0)
                            <a href="{{ route('fees.create', $academicYear->id) }}" type="button" class="bg-blue-500 text-gray-50 rounded-lg py-1 px-3">Add fees</a>
                        @else
                            <a href="{{ route('fees.index', $academicYear->id) }}" class="text-indigo-600 hover:text-indigo-900">Fees<span class="sr-only">, Lindsay Walton</span></a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
      </table>
      <div class="p-5">
          {{ $academicYears->links() }}
      </div>
    </div>
</div>
</x-layout>