<x-layout>
<!-- This example requires Tailwind CSS v2.0+ -->
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900">Transactions</h1>
        <p class="mt-2 text-sm text-gray-700">A table of placeholder stock market data that does not make any sense.</p>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <button type="button" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">Export</button>
      </div>
    </div>
    @for ($i = 1; $i <= $semester_count; $i++)
    <div class="mt-8 flex flex-col">
        <div>Semester {{ $i }}</div>
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900"></th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Kodi</th>
                        <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Lënda</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Gjuha</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">GL</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">L/S</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">PI</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Kr</th>
                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">ECTS</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($courses as $key => $c)
                            @if ($i == $c->pivot->semester)
                            <tr>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">{{ $key }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">
                                    <a href="#" class="text-blue-700 font-medium hover:underline">{{ $c->code }}</a> 
                                </td>
                                <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">{{ $c->name }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-900">Chase &amp; Co.</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $c->pivot->type }}</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">$3,509.00</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">12.00</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">12.00</td>
                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $c->ects }}</td>
                            </tr>   
                            @endif
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    @endfor
  </div>
  
</x-layout>